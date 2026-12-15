<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\Property;
use App\Models\RentalApplication;
use App\Models\Room;
use App\Models\RoomTenant;
use App\Models\User;
use App\Notifications\RoomApplicationNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class RentalApplicationController extends Controller
{
    private function transition($id, bool $studentAction, bool $requiresVacancy, callable $action)
    {
        $target = RentalApplication::with('room.property')->findOrFail($id);
        $propertyId = $target->room->property_id;
        $actor = Auth::user();
        abort_unless($studentAction
            ? $target->student_id === $actor->id
            : ($target->room->property->user_id === $actor->id || $actor->role === 'admin'), 403);

        RentalApplication::expireStale(studentId: $target->student_id);
        return DB::transaction(function () use ($target, $propertyId, $requiresVacancy, $action) {
            // All competing properties serialize final decisions on the same student row.
            $property = Property::lockForUpdate()->findOrFail($propertyId);
            $student = User::lockForUpdate()->findOrFail($target->student_id);
            $room = Room::lockForUpdate()->where('property_id', $propertyId)->findOrFail($target->room_id);
            $application = RentalApplication::lockForUpdate()->findOrFail($target->id);
            abort_if($application->room_id !== $room->id || $application->student_id !== $student->id
                || $target->room->property->user_id !== $property->user_id, 409);

            if ($application->isCancellableByStudent() && $application->expires_at?->isPast()) {
                return back()->with('error', 'This application has expired.');
            }
            if ($requiresVacancy) {
                if (RoomTenant::active()->where('user_id', $student->id)->exists()) {
                    return back()->with('error', 'This student is already actively assigned to an accommodation.');
                }
                $gender = $student->gender ?: \App\Models\LifestyleProfile::where('user_id', $student->id)->value('gender')
                    ?: \App\Http\Controllers\Auth\AuthController::detectGenderFromName($student->name);
                if (!Property::discoverable()->forStudentGender($gender)->whereKey($propertyId)->exists()
                    || $room->vacancies_count < 1 || ($application->is_private && $room->activeTenants()->exists())
                    || $student->status !== 'active' || $student->role !== 'student') {
                    return back()->with('error', 'The listing, room or student is no longer eligible.');
                }
                if ($application->is_private && $application->offered_shares !== null
                    && $application->offered_shares !== $room->capacity
                    && in_array($application->status, ['contract_offered', 'awaiting_deposit', 'payment_submitted'], true)
                    && !request()->routeIs('rental.applications.offer')) {
                    return back()->with('error', 'The private occupancy changed. Request an updated offer.');
                }
                if (!$application->check_in_date || !$application->check_out_date
                    || $application->check_out_date->lt($application->check_in_date)
                    || $application->check_out_date->lt(today())) {
                    return back()->with('error', 'The tenancy period is invalid or has ended.');
                }
            }

            return $action($application);
        });
    }

    /**
     * Lightweight endpoint for live application status updates (Student / Landlord).
     */
    public function liveCheck(Request $request)
    {
        $user = Auth::user();
        $sinceTs = (int) $request->query('since_ts', time());
        $since = \Carbon\Carbon::createFromTimestamp($sinceTs);
        $scope = (string) $request->query('scope', 'student');

        $query = RentalApplication::where('updated_at', '>', $since);
        if ($scope === 'landlord') {
            $query->whereHas('room.property', fn ($q) => $q->where('user_id', $user->id));
        } else {
            $query->where('student_id', $user->id);
        }

        return response()->json([
            'changed_count' => $query->count(),
        ]);
    }

    /**
     * Submit room tenancy application from student.
     */
    public function store(Request $request)
    {
        $user = Auth::user();
        if (strtolower($user->role ?? '') !== 'student') {
            abort(403, 'Only registered students can apply for rental rooms.');
        }

        // Active Tenancy Restriction: Students with an active room tenancy cannot apply for another accommodation
        $activeTenancy = RoomTenant::with('property')->where('user_id', $user->id)->active()->first();
        if ($activeTenancy) {
            $propName = $activeTenancy->property->title ?? 'another accommodation';
            return back()->with('error', 'Active Tenancy Restricted: You are currently an active resident at ' . $propName . '. You cannot submit new applications while your current tenancy contract is active.');
        }

        $request->validate([
            'room_id' => ['required', Rule::exists(Room::class, 'id')],
            'check_in_date' => 'required|date|after_or_equal:today',
            'term_months' => 'nullable|integer|in:3,4,6,12',
            'is_private' => 'nullable|boolean',
            'message' => 'nullable|string|max:500',
        ]);

        $propertyId = Room::whereKey($request->room_id)->value('property_id');
        if (!$propertyId) {
            abort(404);
        }

        try {
            $outcome = DB::transaction(function () use ($request, $user, $propertyId) {
                Property::lockForUpdate()->findOrFail($propertyId);
                User::lockForUpdate()->findOrFail($user->id);
                $room = Room::with('property')->lockForUpdate()->findOrFail($request->room_id);

                // Active Tenancy Restriction: Students with an active room tenancy cannot apply for another accommodation
                $activeTenancy = RoomTenant::with('property')->where('user_id', $user->id)->active()->first();
                if ($activeTenancy) {
                    $propName = $activeTenancy->property->title ?? 'another accommodation';
                    return ['error' => 'Active Tenancy Restricted: You are currently an active resident at ' . $propName . '. You cannot submit new applications while your current tenancy contract is active.'];
                }

                $allowedDurations = $room->property->allowed_tenancy_durations_list;
                $requestedTerm = (int) ($request->input('term_months') ?: $allowedDurations[0]);
                if (!in_array($requestedTerm, $allowedDurations, true)) {
                    $msg = 'Selected tenancy duration is not offered by this landlord. Allowed durations: ' . implode(', ', $allowedDurations) . ' months.';
                    return ['error' => $msg, 'withInput' => true, 'errors' => ['term_months' => $msg]];
                }

                $studentId = Auth::id();
                $landlordId = $room->property->user_id;

                if ($room->property->isArchived()) {
                    return ['error' => 'Cannot apply: This property listing is currently archived and not accepting new tenancy applications.'];
                }

                if (!Property::discoverable()->whereKey($propertyId)->exists()) {
                    return ['error' => 'This listing is unavailable.'];
                }

                if ($room->isArchived()) {
                    return ['error' => 'Cannot apply: This room is currently archived and not accepting new tenancy applications.'];
                }

                // Enforce private-room exclusivity and room occupancy before creating application (UC013)
                $activeCount = $room->activeTenants()->count();
                if ($room->is_private && $activeCount > 0) {
                    return ['error' => 'Selected private room is already occupied.'];
                }
                if ($request->boolean('is_private') && $activeCount > 0) {
                    return ['error' => 'Cannot apply for a private room because this room already has active occupants.'];
                }
                if (!$request->boolean('is_private') && $activeCount >= $room->capacity) {
                    return ['error' => 'Selected room is fully occupied.'];
                }

                // Strict Gender Restriction Verification with Dynamic Resident Locking
                $studentGender = $user->gender;
                if (empty($studentGender)) {
                    $studentGender = \App\Models\LifestyleProfile::where('user_id', $user->id)->value('gender');
                }
                if (empty($studentGender)) {
                    $studentGender = \App\Http\Controllers\Auth\AuthController::detectGenderFromName($user->name);
                }

                if ($studentGender) {
                    $normalizedGender = strtolower($studentGender);
                    $effectivePref = $room->property->effective_gender_preference;

                    if ($effectivePref === 'Female Only' && $normalizedGender === 'male') {
                        $reason = $room->property->isLockedByTenants()
                            ? 'Unauthorized: This accommodation is currently locked to Female students due to existing female residents.'
                            : 'Unauthorized: This accommodation is restricted to Female students only.';
                        return ['error' => $reason];
                    }
                    if ($effectivePref === 'Male Only' && $normalizedGender === 'female') {
                        $reason = $room->property->isLockedByTenants()
                            ? 'Unauthorized: This accommodation is currently locked to Male students due to existing male residents.'
                            : 'Unauthorized: This accommodation is restricted to Male students only.';
                        return ['error' => $reason];
                    }
                }

                // Expire any stale applications for this student before checking duplicates
                RentalApplication::expireStale(studentId: $studentId);

                // Check if student already has an active in-progress application for this room
                $existing = RentalApplication::where('room_id', $room->id)
                    ->where('student_id', $studentId)
                    ->whereIn('status', ['pending', 'contract_offered', 'awaiting_deposit', 'payment_submitted'])
                    ->first();

                if ($existing) {
                    return ['error' => 'You already have an active application in progress for this room.'];
                }

                $termMonths = $requestedTerm;
                $startDate = \Carbon\Carbon::parse($request->check_in_date);
                $endDate = $startDate->copy()->addMonthsNoOverflow($termMonths)->subDay();

                $application = RentalApplication::create([
                    'room_id' => $room->id,
                    'student_id' => $studentId,
                    'check_in_date' => $startDate->toDateString(),
                    'check_out_date' => $endDate->toDateString(),
                    'term_months' => $termMonths,
                    'is_private' => $request->boolean('is_private'),
                    'message' => $request->message,
                    'status' => 'pending',
                    'expires_at' => RentalApplication::deadlineForStatus('pending'),
                    'deposit_status' => 'pending',
                ]);

                // Unwind only this managed transaction if a same-connection hook archived the room or listing mid-insert
                if ($room->fresh()->isArchived() || $room->property->fresh()->isArchived()) {
                    throw new \DomainException('Cannot apply: This room is currently archived and not accepting new tenancy applications.');
                }

                return ['application' => $application, 'landlordId' => $landlordId];
            });
        } catch (\DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        if (isset($outcome['error'])) {
            $resp = back();
            if (!empty($outcome['withInput'])) {
                $resp = $resp->withInput();
            }
            if (!empty($outcome['errors'])) {
                $resp = $resp->withErrors($outcome['errors']);
            }
            return $resp->with('error', $outcome['error']);
        }

        $application = $outcome['application'];
        $landlordId = $outcome['landlordId'];

        // Dispatch in-app & email notification to landlord
        $landlord = User::find($landlordId);
        if ($landlord) {
            try {
                $landlord->notify(new RoomApplicationNotification($application, 'new_application'));
            } catch (\Throwable $e) {
                Log::warning('Rental application notify error: ' . $e->getMessage());
            }
        }

        return back()->with('success', 'Your tenancy application has been submitted to the landlord successfully!');
    }

    /**
     * Landlord action: Offer Tenancy Contract with customized rules, deposit, and bank info.
     */
    public function offerContract(Request $request, $id)
    {
        return $this->transition($id, false, true, function (RentalApplication $application) use ($request) {
            return $this->offerContractLocked($request, $application);
        });
    }

    private function offerContractLocked(Request $request, RentalApplication $application)
    {
        if (!in_array($application->status, ['pending', 'contract_offered', 'awaiting_deposit'], true)) {
            return back()->with('error', 'Contract terms cannot be issued for an application with status: ' . $application->status . '.');
        }

        // Verify room vacancy before issuing contract offer (UC014 E3.1)
        $room = $application->room;
        if (!$room || $room->isArchived() || $room->vacancies_count <= 0 || ($application->is_private && $room->activeTenants()->count() > 0)) {
            return back()->with('error', $room && $room->isArchived() ? 'Cannot issue contract: This room is archived.' : 'Room has reached maximum capacity.');
        }

        $request->validate([
            'deposit_amount' => 'required|numeric|decimal:0,2|min:0|max:99999999.99',
            'house_rules' => 'nullable|string|max:3000',
            'contract_terms' => 'nullable|string|max:10000',
            'bank_name' => 'nullable|string|max:100',
            'bank_account_number' => 'nullable|string|max:50',
            'bank_account_holder' => 'nullable|string|max:150',
            'duitnow_qr' => 'nullable|image|max:3072',
        ]);

        // Save landlord bank details to property if provided
        $property = $application->room?->property;
        if ($property) {
            $propUpdates = [];
            if ($request->filled('bank_name')) $propUpdates['bank_name'] = $request->bank_name;
            if ($request->filled('bank_account_number')) $propUpdates['bank_account_number'] = $request->bank_account_number;
            if ($request->filled('bank_account_holder')) $propUpdates['bank_account_holder'] = $request->bank_account_holder;
            if ($request->filled('house_rules')) $propUpdates['house_rules'] = $request->house_rules;
            if ($request->hasFile('duitnow_qr')) {
                $qrFile = $request->file('duitnow_qr');
                \App\Services\ImageService::autoCropQrCode($qrFile->getRealPath());
                $propUpdates['duitnow_qr'] = $qrFile->store('properties/qr', 'public');
            }
            if (!empty($propUpdates)) {
                $property->update($propUpdates);
            }
        }

        $depositAmount = (float) $request->deposit_amount;
        $houseRules = $request->house_rules ?: ($property?->house_rules ?? null);

        $history = $application->prior_offers ?? [];
        if ($application->contract_terms) {
            $history[] = $application->only([
                'offer_version', 'agreed_rent', 'offered_shares', 'contract_terms', 'deposit_amount',
                'student_signature_name', 'student_agreed_at', 'student_agreed_ip',
                'deposit_receipt', 'deposit_paid_at', 'deposit_status',
            ]);
        }
        $application->fill([
            'prior_offers' => $history,
            'offer_version' => $application->offer_version + 1,
            'agreed_rent' => $application->quotedRent(),
            'offered_shares' => $application->is_private ? $room->capacity : 1,
            'additional_clauses' => $request->input('contract_terms'),
            'student_signature_name' => null,
            'student_agreed_at' => null,
            'student_agreed_ip' => null,
            'deposit_paid_at' => null,
            'deposit_receipt' => null,
            'deposit_verified_at' => null,
            'deposit_amount' => $depositAmount,
            'house_rules' => $houseRules,
            'deposit_status' => 'pending',
            'status' => 'contract_offered',
            'expires_at' => RentalApplication::deadlineForStatus('contract_offered'),
        ]);

        $application->contract_terms = $application->generateDefaultContract();
        $application->save();

        // Dispatch in-app & email notification to student
        if ($application->student) {
            try {
                $application->student->notify(new RoomApplicationNotification($application, 'contract_offered'));
            } catch (\Throwable $e) {
                Log::warning('Rental application contract_offered notify error: ' . $e->getMessage());
            }
        }

        return back()->with('success', 'Tenancy contract and deposit terms have been issued to the student successfully!');
    }

    /**
     * Student action: Electronically sign & accept Tenancy Agreement.
     */
    public function signAgreement(Request $request, $id)
    {
        return $this->transition($id, true, true, function (RentalApplication $application) use ($request) {
            return $this->signAgreementLocked($request, $application);
        });
    }

    private function signAgreementLocked(Request $request, RentalApplication $application)
    {
        if ($application->status === 'expired') {
            return redirect()->route('student.accommodation')->with('error', 'This contract offer has expired and can no longer be signed.');
        }

        if ($application->status !== 'contract_offered') {
            return back()->with('error', 'This agreement cannot be signed at this stage.');
        }

        $request->validate([
            'offer_version' => 'required|integer|min:0',
            'consent_agreed' => 'required|accepted',
            'signature_name' => 'nullable|string|max:150',
        ], [
            'consent_agreed.accepted' => 'You must accept the terms of the tenancy agreement to proceed.',
        ]);

        $signatureName = $request->filled('signature_name')
            ? trim($request->signature_name)
            : (Auth::user()->name ?? 'Enrolled Student');

        if (!$application->contract_terms || (string) $application->offer_version !== (string) $request->input('offer_version', '')) {
            return back()->with('error', 'Please reopen the latest agreement before signing.');
        }

        $application->fill([
            'student_signature_name' => $signatureName,
            'student_agreed_at' => now(),
            'student_agreed_ip' => $request->ip(),
            'status' => 'awaiting_deposit',
            'expires_at' => RentalApplication::deadlineForStatus('awaiting_deposit'),
            'deposit_status' => 'pending',
        ]);

        if ((float) $application->deposit_amount === 0.0) {
            return $this->place($application, true);
        }
        $application->save();

        // Dispatch in-app & email notification to landlord
        $landlord = $application->room?->property?->landlord;
        if ($landlord) {
            try {
                $landlord->notify(new RoomApplicationNotification($application, 'agreement_signed'));
            } catch (\Throwable $e) {
                Log::warning('Rental application agreement_signed notify error: ' . $e->getMessage());
            }
        }

        return redirect()->route('student.accommodation')->with('success', 'Tenancy Agreement signed successfully! Please transfer the security deposit within 48 hours to complete room reservation.');
    }

    /**
     * Student action: Upload bank transfer receipt for deposit.
     */
    public function submitDeposit(Request $request, $id)
    {
        return $this->transition($id, true, true, function (RentalApplication $application) use ($request) {
            return $this->submitDepositLocked($request, $application);
        });
    }

    private function submitDepositLocked(Request $request, RentalApplication $application)
    {
        if ($application->status === 'expired') {
            return redirect()->route('student.accommodation')->with('error', 'This application has expired because the deposit deadline has passed.');
        }

        if ($application->status !== 'awaiting_deposit' || !$application->student_agreed_at || !$application->student_signature_name || !$application->contract_terms || $application->deposit_amount <= 0) {
            return back()->with('error', 'Deposit payment cannot be submitted for this application at this time.');
        }

        $request->validate([
            'deposit_receipt' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ], [
            'deposit_receipt.required' => 'Please upload your official bank transfer receipt slip.',
            'deposit_receipt.mimes' => 'The transfer receipt must be a PDF, JPG, or PNG document.',
            'deposit_receipt.max' => 'The receipt file size must not exceed 5MB.',
        ]);

        $receiptPath = $request->file('deposit_receipt')->store('private/deposits/receipts', private_storage_disk());

        if (!$receiptPath) {
            return back()->with('error', 'The receipt could not be stored. Please try again.');
        }

        $application->update([
            'deposit_receipt' => $receiptPath,
            'deposit_paid_at' => now(),
            'deposit_status' => 'submitted',
            'status' => 'payment_submitted',
            'expires_at' => null, // Never auto-expire after deposit proof has been submitted
        ]);

        // Dispatch in-app & email notification to landlord
        $landlord = $application->room?->property?->landlord;
        if ($landlord) {
            try {
                $landlord->notify(new RoomApplicationNotification($application, 'deposit_submitted'));
            } catch (\Throwable $e) {
                Log::warning('Rental application deposit_submitted notify error: ' . $e->getMessage());
            }
        }

        return redirect()->route('student.accommodation')->with('success', 'Deposit payment proof submitted! The landlord will verify and activate your room tenancy.');
    }

    /**
     * Landlord action: Verify deposit receipt and finalize room assignment.
     */
    public function verifyDeposit(Request $request, $id)
    {
        return $this->transition($id, false, true, function (RentalApplication $application) use ($request) {
            return $this->verifyDepositLocked($request, $application);
        });
    }

    private function verifyDepositLocked(Request $request, RentalApplication $application)
    {
        if (in_array($application->status, ['expired', 'withdrawn', 'rejected'], true)) {
            return back()->with('error', 'Cannot verify deposit: this application is already ' . $application->status . '.');
        }

        if (!$this->hasSubmittedProof($application)) {
            return back()->with('error', 'A signed agreement and submitted deposit receipt are required.');
        }

        $disk = Storage::disk(private_storage_disk());
        if (!$disk->exists($application->deposit_receipt) || $disk->size($application->deposit_receipt) < 1) {
            return back()->with('error', 'The receipt file is unavailable. Request a new upload before verification.');
        }

        return $this->place($application);
    }

    private function hasSubmittedProof(RentalApplication $application): bool
    {
        return $application->status === 'payment_submitted'
            && $application->deposit_status === 'submitted'
            && $application->deposit_amount > 0
            && $application->deposit_paid_at && $application->deposit_receipt
            && $application->contract_terms && $application->student_agreed_at
            && $application->student_signature_name;
    }

    private function place(RentalApplication $application, bool $zeroDeposit = false)
    {
        $room = $application->room;
        $property = $room->property;
        // Assign student to room_tenants (Strict 3NF: property_room_id and user_id only)
        $termMonths = (int) ($application->term_months ?: 6);
        RoomTenant::create([
            'property_room_id' => $application->room_id,
            'user_id' => $application->student_id,
            'share_count' => $application->offered_shares ?? ($application->is_private ? $room->capacity : 1),
            'term_months' => $termMonths,
            'start_date' => $application->check_in_date,
            'end_date' => $application->check_out_date,
            'joined_at' => now(),
        ]);

        // Synchronize active tenancy onto student's lifestyle profile if present (strict 3NF: property_room_id only)
        \App\Models\LifestyleProfile::where('user_id', $application->student_id)->update([
            'property_room_id' => $application->room_id,
        ]);

        if ($application->is_private && $room) {
            $room->update(['is_private' => true]);
        }

        $application->update([
            'deposit_status' => $zeroDeposit ? 'not_required' : 'verified',
            'deposit_verified_at' => $zeroDeposit ? null : now(),
            'status' => 'approved',
            'expires_at' => null,
        ]);

        // Auto-reject conflicting pending applications
        if ($room && ($application->is_private || $room->fresh()->activeTenants()->count() >= $room->capacity)) {
            RentalApplication::where('room_id', $room->id)
                ->where('id', '!=', $application->id)
                ->whereIn('status', ['pending', 'contract_offered', 'awaiting_deposit'])
                ->update([
                    'status' => 'rejected',
                    'expires_at' => null,
                    'landlord_notes' => 'Room has reached maximum capacity.',
                ]);
        }

        // Notify student
        if ($application->student) {
            try {
                $application->student->notify(new RoomApplicationNotification($application, 'approved'));
            } catch (\Throwable $e) {
                Log::warning('Rental application approved notify error: ' . $e->getMessage());
            }
        }

        if ($zeroDeposit) {
            try {
                $property->landlord?->notify(new RoomApplicationNotification($application, 'agreement_signed'));
            } catch (\Throwable $e) {
                Log::warning('Zero deposit placement alert failed.');
            }
            return redirect()->route('student.accommodation')->with('success', 'Tenancy activated. No deposit is required.');
        }

        return back()->with('success', 'Deposit verified successfully! Student is now actively assigned to the room.');

    }

    /**
     * Landlord action: Reject deposit receipt.
     */
    public function rejectDeposit(Request $request, $id)
    {
        return $this->transition($id, false, false, function (RentalApplication $application) use ($request) {
            return $this->rejectDepositLocked($request, $application);
        });
    }

    private function rejectDepositLocked(Request $request, RentalApplication $application)
    {
        if (in_array($application->status, ['expired', 'withdrawn', 'rejected'], true)) {
            return back()->with('error', 'Cannot reject deposit: this application is already ' . $application->status . '.');
        }

        if (!$this->hasSubmittedProof($application)) {
            return back()->with('error', 'Only a submitted receipt can be returned for correction.');
        }

        $reason = $request->validate(['notes' => 'required|string|max:500'])['notes'];

        $application->update([
            'deposit_status' => 'rejected',
            'status' => 'awaiting_deposit',
            'expires_at' => RentalApplication::deadlineForStatus('awaiting_deposit'),
            'landlord_notes' => $reason,
        ]);

        if ($application->student) {
            try {
                $application->student->notify(new RoomApplicationNotification($application, 'deposit_rejected', $reason));
            } catch (\Throwable $e) {
                Log::warning('Rental application deposit_rejected notify error: ' . $e->getMessage());
            }
        }

        return back()->with('success', 'Deposit slip rejected. The student has been notified to re-upload valid payment proof within 48 hours.');
    }

    /**
     * Student action: Withdraw an in-progress application before deposit submission.
     */
    public function withdraw(Request $request, $id)
    {
        return $this->transition($id, true, false, function (RentalApplication $application) use ($request) {
            return $this->withdrawLocked($request, $application);
        });
    }

    private function withdrawLocked(Request $request, RentalApplication $application)
    {
        if ($application->status === 'expired') {
            return redirect()->route('student.accommodation')->with('error', 'This application has already expired.');
        }

        if ($application->status === 'payment_submitted') {
            return back()->with('error', 'You cannot withdraw after submitting a deposit receipt. Please contact the landlord via chat.');
        }

        if (!$application->isCancellableByStudent()) {
            return back()->with('error', 'This application can no longer be withdrawn.');
        }

        $reason = $request->filled('reason')
            ? trim((string) $request->input('reason'))
            : 'Application withdrawn by student.';

        $application->update([
            'status' => 'withdrawn',
            'expires_at' => null,
            'landlord_notes' => $reason,
        ]);

        $landlord = $application->room?->property?->landlord;
        if ($landlord) {
            try {
                $landlord->notify(new RoomApplicationNotification($application, 'withdrawn', $reason));
            } catch (\Throwable $e) {
                Log::warning('Rental application withdrawn notify error: ' . $e->getMessage());
            }
        }

        return redirect()->route('student.accommodation')->with('success', 'Your tenancy application has been withdrawn.');
    }

    /**
     * View official signed/draft digital tenancy contract.
     */
    public function viewContract($id)
    {
        $application = RentalApplication::with(['room.property.landlord', 'student'])->findOrFail($id);
        $user = Auth::user();

        $landlordUserId = (int)($application->room?->property?->user_id ?? 0);
        if ($application->student_id !== $user->id && $landlordUserId !== (int)$user->id && strtolower($user->role ?? '') !== 'admin') {
            abort(403, 'Unauthorized access to tenancy agreement.');
        }

        $issued = filled($application->contract_terms);
        $openOffer = $issued && $application->isContractOffered()
            && (!$application->expires_at || $application->expires_at->isFuture());
        $terms = $application->contract_terms ?: $application->generateDefaultContract();

        return view('rental.contract', compact('application', 'terms', 'issued', 'openOffer'));
    }

    /**
     * Authenticated, ownership-verified streaming of a rental deposit receipt.
     */
    public function viewDepositReceipt($id): \Symfony\Component\HttpFoundation\Response
    {
        $application = RentalApplication::with('room.property')->findOrFail($id);
        $user = Auth::user();

        $isAdmin = strtolower($user->role ?? '') === 'admin';
        $isStudentOwner = (int) $application->student_id === (int) $user->id;
        $isPropertyLandlord = (int) ($application->room?->property?->user_id ?? 0) === (int) $user->id;

        if (!$isAdmin && !$isStudentOwner && !$isPropertyLandlord) {
            abort(403, 'Unauthorized access to deposit receipt.');
        }

        return stream_private_or_legacy_file($application->deposit_receipt);
    }

    /**
     * Landlord action: Direct approve and assign tenant.
     */
    public function approve($id)
    {
        return $this->verifyDeposit(request(), $id);
    }

    /**
     * Landlord action: Reject application.
     */
    public function reject(Request $request, $id)
    {
        return $this->transition($id, false, false, function (RentalApplication $application) use ($request) {
            return $this->rejectLocked($request, $application);
        });
    }

    private function rejectLocked(Request $request, RentalApplication $application)
    {
        if (in_array($application->status, ['expired', 'withdrawn', 'rejected'], true)) {
            return back()->with('error', 'Cannot decline application: it is already ' . $application->status . '.');
        }

        if (!$application->isCancellableByStudent()) {
            return back()->with('error', 'This application cannot be declined at this stage.');
        }

        $reason = $request->input('landlord_notes', 'Room slot is no longer available.');

        $application->update([
            'status' => 'rejected',
            'expires_at' => null,
            'landlord_notes' => $reason,
        ]);

        // Dispatch in-app & email notification to student
        if ($application->student) {
            try {
                $application->student->notify(new RoomApplicationNotification($application, 'rejected', $reason));
            } catch (\Throwable $e) {
                Log::warning('Rental application rejection notify error: ' . $e->getMessage());
            }
        }

        return back()->with('success', 'Application rejected.');
    }
}
