<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\MonthlyRentRecord;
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

        $room = Room::with('property')->findOrFail($request->room_id);
        $allowedDurations = $room->property->allowed_tenancy_durations_list;
        $requestedTerm = (int) ($request->input('term_months') ?: $allowedDurations[0]);
        if (!in_array($requestedTerm, $allowedDurations, true)) {
            $msg = 'Selected tenancy duration is not offered by this landlord. Allowed durations: ' . implode(', ', $allowedDurations) . ' months.';
            return back()->withInput()->withErrors(['term_months' => $msg])->with('error', $msg);
        }
        $studentId = Auth::id();
        $landlordId = $room->property->user_id;

        if ($room->property->isArchived()) {
            return back()->with('error', 'Cannot apply: This property listing is currently archived and not accepting new tenancy applications.');
        }

        // Enforce private-room exclusivity and room occupancy before creating application (UC013)
        $activeCount = $room->activeTenants()->count();
        if ($room->is_private && $activeCount > 0) {
            return back()->with('error', 'Selected private room is already occupied.');
        }
        if ($request->boolean('is_private') && $activeCount > 0) {
            return back()->with('error', 'Cannot apply for a private room because this room already has active occupants.');
        }
        if (!$request->boolean('is_private') && $activeCount >= $room->capacity) {
            return back()->with('error', 'Selected room is fully occupied.');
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
                return back()->with('error', $reason);
            }
            if ($effectivePref === 'Male Only' && $normalizedGender === 'female') {
                $reason = $room->property->isLockedByTenants()
                    ? 'Unauthorized: This accommodation is currently locked to Male students due to existing male residents.'
                    : 'Unauthorized: This accommodation is restricted to Male students only.';
                return back()->with('error', $reason);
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
            return back()->with('error', 'You already have an active application in progress for this room.');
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
        $application = RentalApplication::with(['room.property', 'student'])->findOrFail($id);

        if ((int)($application->room?->property?->user_id ?? 0) !== (int)Auth::id() && strtolower(Auth::user()->role ?? '') !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        RentalApplication::expireStale(landlordId: (int)($application->room?->property?->user_id ?? 0));
        $application->refresh();

        if (!in_array($application->status, ['pending', 'contract_offered', 'awaiting_deposit'], true)) {
            return back()->with('error', 'Contract terms cannot be issued for an application with status: ' . $application->status . '.');
        }

        // Verify room vacancy before issuing contract offer (UC014 E3.1)
        $room = $application->room;
        if (!$room || $room->vacancies_count <= 0 || ($application->is_private && $room->activeTenants()->count() > 0)) {
            return back()->with('error', 'Room has reached maximum capacity.');
        }

        $request->validate([
            'deposit_amount' => 'required|numeric|min:0',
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

        // Set temporarily so generateDefaultContract reflects the latest offered terms
        $application->deposit_amount = $depositAmount;
        $application->house_rules = $houseRules;

        // Generate contract terms
        $terms = $request->filled('contract_terms') ? $request->contract_terms : $application->generateDefaultContract();

        $application->update([
            'deposit_amount' => $depositAmount,
            'house_rules' => $houseRules,
            'contract_terms' => $terms,
            'deposit_status' => 'pending',
            'status' => 'contract_offered',
            'expires_at' => RentalApplication::deadlineForStatus('contract_offered'),
        ]);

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
        $application = RentalApplication::with(['room.property.landlord', 'student'])->findOrFail($id);

        if ($application->student_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        RentalApplication::expireStale(studentId: Auth::id());
        $application->refresh();

        if ($application->status === 'expired') {
            return redirect()->route('student.accommodation')->with('error', 'This contract offer has expired and can no longer be signed.');
        }

        if ($application->status !== 'contract_offered') {
            return back()->with('error', 'This agreement cannot be signed at this stage.');
        }

        $request->validate([
            'consent_agreed' => 'required|accepted',
            'signature_name' => 'nullable|string|max:150',
        ], [
            'consent_agreed.accepted' => 'You must accept the terms of the tenancy agreement to proceed.',
        ]);

        $signatureName = $request->filled('signature_name')
            ? trim($request->signature_name)
            : (Auth::user()->name ?? 'Enrolled Student');

        $application->update([
            'student_signature_name' => $signatureName,
            'student_agreed_at' => now(),
            'student_agreed_ip' => $request->ip(),
            'status' => 'awaiting_deposit',
            'expires_at' => RentalApplication::deadlineForStatus('awaiting_deposit'),
            'deposit_status' => 'pending',
        ]);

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
        $application = RentalApplication::with(['room.property.landlord', 'student'])->findOrFail($id);

        if ($application->student_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        RentalApplication::expireStale(studentId: Auth::id());
        $application->refresh();

        if ($application->status === 'expired') {
            return redirect()->route('student.accommodation')->with('error', 'This application has expired because the deposit deadline has passed.');
        }

        if (!in_array($application->status, ['awaiting_deposit', 'contract_offered'])) {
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
        $application = RentalApplication::with(['room.property', 'student'])->findOrFail($id);

        if ((int)($application->room?->property?->user_id ?? 0) !== (int)Auth::id() && strtolower(Auth::user()->role ?? '') !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        RentalApplication::expireStale(landlordId: (int)($application->room?->property?->user_id ?? 0));
        $application->refresh();

        if (in_array($application->status, ['expired', 'withdrawn', 'rejected'], true)) {
            return back()->with('error', 'Cannot verify deposit: this application is already ' . $application->status . '.');
        }

        return DB::transaction(function () use ($application) {
            // Pessimistic lock on parent property to serialize room assignments
            $propertyId = $application->room?->property_id;
            $property = $propertyId ? Property::lockForUpdate()->find($propertyId) : null;
            if (!$property) {
                return back()->with('error', 'Associated property not found.');
            }

            $applicant = \App\Models\User::where('role', 'student')->find($application->student_id);
            if (!$applicant) {
                return back()->with('error', 'Only student accounts can be assigned to a room tenancy.');
            }

            // Check if student already has active tenancy anywhere
            $alreadyAssigned = RoomTenant::where('user_id', $application->student_id)->active()->exists();
            if ($alreadyAssigned) {
                return back()->with('error', 'This student is already actively assigned to an accommodation.');
            }

            // Invariant check: student cannot be assigned to another room in the same property
            $alreadyInProperty = RoomTenant::whereHas('room', fn($q) => $q->where('property_id', $property->id))
                ->where('user_id', $application->student_id)
                ->active()
                ->exists();
            if ($alreadyInProperty) {
                return back()->with('error', 'This student is already assigned to a room in this property.');
            }

            $room = Room::lockForUpdate()->find($application->room_id);
            if ($room) {
                $currentTenantsCount = $room->activeTenants()->count();
                if ($room->is_private && $currentTenantsCount > 0) {
                    return back()->with('error', 'Cannot assign: this private room is already occupied.');
                }
                if ($application->is_private && $currentTenantsCount > 0) {
                    return back()->with('error', 'Cannot assign as private room: this room already has active occupants.');
                }
                if (!$application->is_private && $currentTenantsCount >= $room->capacity) {
                    return back()->with('error', 'Cannot assign: this room has reached full capacity.');
                }
            }

            // Assign student to room_tenants (Strict 3NF: property_room_id and user_id only)
            $termMonths = (int) ($application->term_months ?: 6);
            $roomTenant = RoomTenant::create([
                'property_room_id' => $application->room_id,
                'user_id' => $application->student_id,
                'share_count' => $application->is_private ? ($room?->capacity ?? 2) : 1,
                'term_months' => $termMonths,
                'start_date' => $application->check_in_date,
                'end_date' => $application->check_out_date,
                'joined_at' => now(),
            ]);

            // Pre-generate exactly 6 or 12 billing cycles in monthly_rent_records for the active lease
            $leaseStart = $application->check_in_date ? \Carbon\Carbon::parse($application->check_in_date) : now();

            // Calculate monthly rent share accurately matching agreed contract terms
            $capacitySum = $property?->rooms?->sum('capacity') ?? 0;
            $roomSharePrice = $capacitySum > 0 
                ? round(($property->monthly_rent ?? 0) / $capacitySum, 2)
                : round(($property->monthly_rent ?? 0) / max(1, ($property->room_count ?? 1) * 2), 2);
            $roomRent = $application->is_private ? ($roomSharePrice * ($room?->capacity ?? 2)) : $roomSharePrice;

            for ($i = 0; $i < $termMonths; $i++) {
                $cycleMonth = $leaseStart->copy()->addMonthsNoOverflow($i)->format('Y-m');
                MonthlyRentRecord::firstOrCreate(
                    [
                        'room_tenant_id' => $roomTenant->id,
                        'billing_month' => $cycleMonth,
                    ],
                    [
                        'amount' => $roomRent,
                        'status' => 'unpaid',
                    ]
                );
            }

            // Synchronize active tenancy onto student's lifestyle profile if present (strict 3NF: property_room_id only)
            \App\Models\LifestyleProfile::where('user_id', $application->student_id)->update([
                'property_room_id' => $application->room_id,
            ]);

            if ($application->is_private && $room) {
                $room->update(['is_private' => true]);
            }

            $application->update([
                'deposit_status' => 'verified',
                'deposit_verified_at' => now(),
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

            return back()->with('success', 'Deposit verified successfully! Student is now actively assigned to the room.');
        });
    }

    /**
     * Landlord action: Reject deposit receipt.
     */
    public function rejectDeposit(Request $request, $id)
    {
        $application = RentalApplication::with(['room.property', 'student'])->findOrFail($id);

        if ((int)($application->room?->property?->user_id ?? 0) !== (int)Auth::id() && strtolower(Auth::user()->role ?? '') !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        RentalApplication::expireStale(landlordId: (int)($application->room?->property?->user_id ?? 0));
        $application->refresh();

        if (in_array($application->status, ['expired', 'withdrawn', 'rejected'], true)) {
            return back()->with('error', 'Cannot reject deposit: this application is already ' . $application->status . '.');
        }

        $reason = $request->input('notes', 'The uploaded receipt was unreadable or funds were not received.');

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
        $application = RentalApplication::with(['room.property.landlord', 'student'])->findOrFail($id);

        if ($application->student_id !== Auth::id()) {
            abort(403, 'Unauthorized action.');
        }

        RentalApplication::expireStale(studentId: Auth::id());
        $application->refresh();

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

        $terms = $application->contract_terms ?: $application->generateDefaultContract();

        return view('rental.contract', compact('application', 'terms'));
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
        $application = RentalApplication::with(['room.property', 'student'])->findOrFail($id);

        if ((int)($application->room?->property?->user_id ?? 0) !== (int)Auth::id() && strtolower(Auth::user()->role ?? '') !== 'admin') {
            abort(403, 'Unauthorized action.');
        }

        RentalApplication::expireStale(landlordId: (int)($application->room?->property?->user_id ?? 0));
        $application->refresh();

        if (in_array($application->status, ['expired', 'withdrawn', 'rejected'], true)) {
            return back()->with('error', 'Cannot decline application: it is already ' . $application->status . '.');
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
