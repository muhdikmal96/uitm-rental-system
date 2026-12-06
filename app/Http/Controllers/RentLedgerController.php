<?php

namespace App\Http\Controllers;

use App\Models\MonthlyRentRecord;
use App\Models\RoomTenant;
use App\Notifications\RentPaymentNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class RentLedgerController extends Controller
{
    /**
     * Student action: Submit bank transfer receipt slip for a specific month.
     */
    public function submitSlip(Request $request): RedirectResponse
    {
        $request->validate([
            'room_tenant_id' => ['required', 'exists:room_tenants,id'],
            'billing_month' => ['required', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'],
            'amount' => ['required', 'numeric', 'min:1'],
            'payment_method' => ['nullable', 'string', 'max:50'],
            'receipt_slip' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
            'student_notes' => ['nullable', 'string', 'max:500'],
        ], [
            'receipt_slip.required' => 'Please upload your official bank transfer receipt slip.',
            'receipt_slip.mimes' => 'Receipt slip must be an image (JPG, PNG, WebP) or PDF file.',
            'receipt_slip.max' => 'Receipt slip file size must not exceed 5MB.',
        ]);

        $tenant = RoomTenant::with('property.landlord')->findOrFail($request->room_tenant_id);

        if ((int) $tenant->user_id !== (int) Auth::id()) {
            abort(403, 'Unauthorized: You can only submit payment slips for your own tenancy.');
        }

        if ($tenant->isConcluded()) {
            return back()->with('error', 'Your tenancy has concluded. Concluded leases cannot accept new payment submissions.');
        }

        // Strictly bind submissions to pre-generated lease cycles
        $record = MonthlyRentRecord::where('room_tenant_id', $tenant->id)
            ->where('billing_month', $request->billing_month)
            ->first();

        if (!$record) {
            return back()->with('error', "Invalid billing cycle: Month {$request->billing_month} does not belong to your pre-scheduled lease agreement.");
        }

        // Invariant: Paid records must never be overwritten by a second receipt
        if ($record->isPaid()) {
            return back()->with('error', "Billing cycle {$record->formatted_month} is already verified and marked as PAID. Verified payments cannot be overwritten.");
        }

        $receiptPath = $request->file('receipt_slip')->store('private/rent_receipts', private_storage_disk());

        $record->update([
            'status' => 'pending',
            'payment_method' => $request->payment_method ?: 'Online Transfer',
            'receipt_slip' => $receiptPath,
            'student_notes' => $request->student_notes,
            'submitted_at' => now(),
        ]);

        // Notify landlord
        $landlord = $tenant->property->landlord;
        if ($landlord) {
            try {
                $landlord->notify(new RentPaymentNotification($record, 'slip_submitted'));
            } catch (\Throwable $e) {
                Log::warning('RentPaymentNotification slip_submitted error: ' . $e->getMessage());
            }
        }

        return back()->with('success', "Payment receipt slip for {$record->formatted_month} submitted successfully! Your landlord has been notified for verification.");
    }

    /**
     * Landlord action: Confirm payment by verifying slip and mark as PAID.
     */
    public function markAsPaid(Request $request, int $id): RedirectResponse
    {
        $record = MonthlyRentRecord::with(['roomTenant.room.property', 'student'])->findOrFail($id);
        $property = $record->roomTenant?->room?->property;

        if (!$property || ((int) $property->user_id !== (int) Auth::id() && strtolower(Auth::user()->role ?? '') !== 'admin')) {
            abort(403, 'Unauthorized action: You do not own this property.');
        }

        $record->update([
            'status' => 'paid',
            'verified_at' => now(),
            'landlord_notes' => $request->input('landlord_notes', $record->landlord_notes),
        ]);

        // Notify student
        if ($record->student) {
            try {
                $record->student->notify(new RentPaymentNotification($record, 'payment_verified'));
            } catch (\Throwable $e) {
                Log::warning('RentPaymentNotification payment_verified error: ' . $e->getMessage());
            }
        }

        return back()->with('success', "Rent payment for {$record->formatted_month} has been verified and marked as PAID.");
    }

    /**
     * Landlord action: Manually mark tenant as PAID without requiring slip upload (Direct check).
     */
    public function manualMarkAsPaid(Request $request): RedirectResponse
    {
        $request->validate([
            'room_tenant_id' => ['required', 'exists:room_tenants,id'],
            'billing_month' => ['required', 'regex:/^\d{4}-(0[1-9]|1[0-2])$/'],
            'amount' => ['nullable', 'numeric', 'min:1'],
            'landlord_notes' => ['nullable', 'string', 'max:500'],
        ]);

        $tenant = RoomTenant::with(['room.property', 'student'])->findOrFail($request->room_tenant_id);
        $property = $tenant->room?->property;

        if (!$property || ((int) $property->user_id !== (int) Auth::id() && strtolower(Auth::user()->role ?? '') !== 'admin')) {
            abort(403, 'Unauthorized action: You do not own this property.');
        }

        if ($tenant->status !== 'active') {
            return back()->with('error', 'Tenancy record is no longer active.');
        }

        // Require an existing pre-generated cycle row for this lease
        $record = MonthlyRentRecord::where('room_tenant_id', $tenant->id)
            ->where('billing_month', $request->billing_month)
            ->first();

        if (!$record) {
            return back()->with('error', 'No active billing cycle found for the specified month.');
        }

        if ($record->status === 'paid') {
            return back()->with('info', "Rent for {$record->formatted_month} has already been recorded as paid.");
        }

        if ($record->status === 'pending') {
            return back()->with('error', 'A payment slip is awaiting verification for this month. Please verify or reject the uploaded slip instead.');
        }

        $record->update([
            'status' => 'paid',
            'payment_method' => 'Direct Bank Transfer / Cash',
            'verified_at' => now(),
            'rejection_reason' => null,
            'landlord_notes' => $request->filled('landlord_notes') ? $request->landlord_notes : $record->landlord_notes,
        ]);

        // Notify student
        if ($record->student) {
            try {
                $record->student->notify(new RentPaymentNotification($record, 'payment_verified'));
            } catch (\Throwable $e) {
                Log::warning('RentPaymentNotification manualMarkAsPaid error: ' . $e->getMessage());
            }
        }

        return back()->with('success', "Tenant marked as PAID for {$record->formatted_month} successfully.");
    }

    /**
     * Landlord action: Revert status to UNPAID.
     */
    public function markAsUnpaid(Request $request, int $id): RedirectResponse
    {
        $record = MonthlyRentRecord::with('roomTenant.room.property')->findOrFail($id);
        $property = $record->roomTenant?->room?->property;

        if (!$property || ((int) $property->user_id !== (int) Auth::id() && strtolower(Auth::user()->role ?? '') !== 'admin')) {
            abort(403, 'Unauthorized action: You do not own this property.');
        }

        $record->update([
            'status' => 'unpaid',
            'verified_at' => null,
        ]);

        return back()->with('info', "Rent status for {$record->formatted_month} has been reset to UNPAID.");
    }

    /**
     * Landlord action: Reject invalid payment slip.
     */
    public function rejectSlip(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'rejection_reason' => ['required', 'string', 'max:500'],
        ]);

        $record = MonthlyRentRecord::with(['roomTenant.room.property', 'student'])->findOrFail($id);
        $property = $record->roomTenant?->room?->property;

        if (!$property || ((int) $property->user_id !== (int) Auth::id() && strtolower(Auth::user()->role ?? '') !== 'admin')) {
            abort(403, 'Unauthorized action: You do not own this property.');
        }

        $record->update([
            'status' => 'unpaid',
            'verified_at' => null,
            'landlord_notes' => $request->rejection_reason,
        ]);

        // Notify student
        if ($record->student) {
            try {
                $record->student->notify(new RentPaymentNotification($record, 'payment_rejected', $request->rejection_reason));
            } catch (\Throwable $e) {
                Log::warning('RentPaymentNotification payment_rejected error: ' . $e->getMessage());
            }
        }

        return back()->with('info', "Payment slip rejected and student has been notified.");
    }

    /**
     * Authenticated, ownership-verified streaming of a monthly rent receipt slip.
     */
    public function viewReceipt(int $id): \Symfony\Component\HttpFoundation\Response
    {
        $record = MonthlyRentRecord::with('roomTenant.room.property')->findOrFail($id);
        $user = Auth::user();

        $isAdmin = strtolower($user->role ?? '') === 'admin';
        $isStudentOwner = (int) ($record->roomTenant?->user_id ?? 0) === (int) $user->id;
        $isPropertyLandlord = (int) ($record->roomTenant?->room?->property?->user_id ?? 0) === (int) $user->id;

        if (!$isAdmin && !$isStudentOwner && !$isPropertyLandlord) {
            abort(403, 'Unauthorized access to rent receipt slip.');
        }

        return stream_private_or_legacy_file($record->receipt_slip);
    }
}
