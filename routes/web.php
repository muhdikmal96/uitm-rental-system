<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\LifestyleProfileController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RoomManagementController;
use App\Http\Controllers\RentalApplicationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\StudentAccommodationController;
use App\Http\Controllers\IdentityVerificationController;

/*
|--------------------------------------------------------------------------
| Web Routes — Rental Accommodation and Housemate Matching System for UiTM Jasin
|--------------------------------------------------------------------------
*/

// 1. Public Routes
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route('dashboard');
    }

    $verifiedQuery = \App\Models\Property::query()
        ->where('status', 'verified')
        ->whereNull('archived_at')
        ->whereHas('landlord', fn ($q) => $q->where('status', 'active'));

    $verifiedPropertiesCount = (clone $verifiedQuery)->count();
    $verifiedLandlordsCount = \App\Models\User::where('role', 'landlord')
        ->where('status', 'active')
        ->count();
    $studentCount = \App\Models\User::where('role', 'student')->count();

    $featuredProperties = (clone $verifiedQuery)
        ->with(['rooms.tenants'])
        ->latest()
        ->take(3)
        ->get();

    return view('welcome', compact(
        'verifiedPropertiesCount',
        'verifiedLandlordsCount',
        'studentCount',
        'featuredProperties'
    ));
})->name('home');

Route::get('/directory', [PropertyController::class, 'directory'])->name('properties.directory');
Route::get('/directory/live-check', [PropertyController::class, 'liveCheck'])->name('properties.liveCheck');
Route::get('/student/directory', [PropertyController::class, 'directory'])->name('student.directory');

// 2. Authenticated Common Routes (All Logged-In Roles)
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar.update');

    // In-App Notification System & Preferences
    Route::get('/notifications/feed', [NotificationController::class, 'feed'])->name('notifications.feed');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllRead'])->name('notifications.markAllRead');
    Route::post('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.markAsRead');
    Route::get('/profile/notifications', [NotificationController::class, 'preferences'])->name('notifications.preferences');
    Route::post('/profile/notifications', [NotificationController::class, 'updatePreferences'])->name('notifications.updatePreferences');

    // In-App Chat Routes
    Route::get('/chat', [ChatController::class, 'index'])->name('chat.index');
    Route::get('/chat/start/{receiverId}', [ChatController::class, 'startOrOpen'])->name('chat.start');
    Route::get('/chat/sidebar-feed', [ChatController::class, 'sidebarFeed'])->name('chat.sidebarFeed');
    Route::get('/chat/{conversationId}/poll', [ChatController::class, 'poll'])->name('chat.poll');
    Route::get('/chat/{conversationId}/attachment/{messageId}', [ChatController::class, 'viewAttachment'])->name('chat.attachment');
    Route::get('/applications/live-check', [RentalApplicationController::class, 'liveCheck'])->name('rental.applications.liveCheck');
    Route::get('/chat/{conversationId}', [ChatController::class, 'index'])->name('chat.show');
    Route::post('/chat/{conversationId}/send', [ChatController::class, 'sendMessage'])
        ->middleware('throttle:30,1')
        ->name('chat.send');
});

// 3. Student Dedicated Routes
Route::middleware(['auth', 'role:student,admin'])->group(function () {
    Route::get('/my-accommodation', [StudentAccommodationController::class, 'index'])->name('student.accommodation');
    Route::get('/housemates', [LifestyleProfileController::class, 'index'])->name('housemates.index');
    Route::post('/housemates/preference', [LifestyleProfileController::class, 'storeOrUpdate'])->name('housemates.store');
    Route::post('/rental-applications', [RentalApplicationController::class, 'store'])->name('rental.applications.store');
    Route::post('/rental-applications/{id}/sign-agreement', [RentalApplicationController::class, 'signAgreement'])->name('rental.applications.sign');
    Route::post('/rental-applications/{id}/submit-deposit', [RentalApplicationController::class, 'submitDeposit'])->name('rental.applications.submit_deposit');
    Route::post('/rental-applications/{id}/withdraw', [RentalApplicationController::class, 'withdraw'])->name('rental.applications.withdraw');

    // Monthly Rent Ledger Slip Submission (Option B)
    Route::post('/rent-ledger/submit-slip', [\App\Http\Controllers\RentLedgerController::class, 'submitSlip'])->name('rent.ledger.submit_slip');

    // Landlord Incident Reports (UC027)
    Route::get('/reports/landlords/create', [\App\Http\Controllers\LandlordReportController::class, 'create'])->name('landlord-reports.create');
    Route::post('/reports/landlords', [\App\Http\Controllers\LandlordReportController::class, 'store'])->name('landlord-reports.store');
    Route::get('/reports/landlords', [\App\Http\Controllers\LandlordReportController::class, 'index'])->name('landlord-reports.index');
    Route::get('/reports/landlords/{report}', [\App\Http\Controllers\LandlordReportController::class, 'show'])->name('landlord-reports.show');
    Route::get('/reports/evidence/{evidence}', [\App\Http\Controllers\LandlordReportController::class, 'downloadEvidence'])->name('landlord-reports.evidence.download');
});

// 4. Landlord Management Routes (Landlord & Admin)
Route::middleware(['auth', 'role:landlord,admin'])->group(function () {
    // Biometric e-KYC Identity Verification
    Route::get('/landlord/verification', [IdentityVerificationController::class, 'show'])->name('landlord.ekyc');
    Route::post('/landlord/verification/verify', [IdentityVerificationController::class, 'verify'])
        ->middleware('throttle:5,1')
        ->name('landlord.ekyc.verify');
    Route::post('/landlord/verification/manual-review', [IdentityVerificationController::class, 'requestManualReview'])
        ->middleware('throttle:3,5')
        ->name('landlord.ekyc.manual');
    Route::post('/landlord/verification/reset-test', [IdentityVerificationController::class, 'resetForTesting'])->name('landlord.ekyc.reset_test');

    Route::get('/landlord/properties', [PropertyController::class, 'index'])->name('landlord.properties');
    Route::get('/landlord/applications', [PropertyController::class, 'applications'])->name('landlord.applications');
    Route::get('/landlord/dashboard', [PropertyController::class, 'index'])->name('landlord.dashboard');
    Route::get('/landlord/properties/create', [PropertyController::class, 'create'])->name('landlord.properties.create');
    Route::post('/landlord/properties', [PropertyController::class, 'store'])->name('landlord.properties.store');

    // UC007 Update Rental Listing & UC008 Delete Rental Listing
    Route::get('/landlord/properties/{id}/edit', [PropertyController::class, 'edit'])->name('landlord.properties.edit');
    Route::put('/landlord/properties/{id}', [PropertyController::class, 'update'])->name('landlord.properties.update');
    Route::delete('/landlord/properties/{id}', [PropertyController::class, 'destroy'])->name('landlord.properties.destroy');
    Route::post('/landlord/properties/{id}/archive', [PropertyController::class, 'archive'])->name('landlord.properties.archive');
    Route::post('/landlord/properties/{id}/restore', [PropertyController::class, 'restore'])->name('landlord.properties.restore');

    // UC009 Resubmit Rejected Listing
    Route::post('/landlord/properties/{id}/resubmit', [PropertyController::class, 'resubmit'])->name('landlord.properties.resubmit');

    // Room & Tenant Management (Protected against IDOR)
    Route::post('/properties/{property}/rooms/auto-generate', [RoomManagementController::class, 'autoGenerateRooms'])->name('rooms.auto_generate');
    Route::post('/properties/{property}/rooms', [RoomManagementController::class, 'storeRoom'])->name('rooms.store');
    Route::patch('/properties/{property}/rooms/capacities', [RoomManagementController::class, 'updateRoomCapacities'])->name('rooms.update_capacities');
    Route::patch('/rooms/{room}', [RoomManagementController::class, 'updateRoom'])->name('rooms.update');
    Route::delete('/rooms/{room}', [RoomManagementController::class, 'destroyRoom'])->name('rooms.destroy');
    Route::post('/rooms/{room}/assign', [RoomManagementController::class, 'assignTenant'])->name('rooms.assign_tenant');
    Route::delete('/tenants/{tenant}', [RoomManagementController::class, 'removeTenant'])->name('rooms.remove_tenant');

    // Rental Applications Review (Contract Offer, Verification & Decline)
    Route::post('/rental-applications/{id}/offer-contract', [RentalApplicationController::class, 'offerContract'])->name('rental.applications.offer');
    Route::post('/rental-applications/{id}/verify-deposit', [RentalApplicationController::class, 'verifyDeposit'])->name('rental.applications.verify_deposit');
    Route::post('/rental-applications/{id}/reject-deposit', [RentalApplicationController::class, 'rejectDeposit'])->name('rental.applications.reject_deposit');
    Route::post('/rental-applications/{id}/approve', [RentalApplicationController::class, 'approve'])->name('rental.applications.approve');
    Route::post('/rental-applications/{id}/reject', [RentalApplicationController::class, 'reject'])->name('rental.applications.reject');

    // Monthly Rent Payment Tracker (Internal Reference Ledger)
    Route::post('/rent-ledger/{id}/verify', [\App\Http\Controllers\RentLedgerController::class, 'markAsPaid'])->name('rent.ledger.verify');
    Route::post('/rent-ledger/manual-paid', [\App\Http\Controllers\RentLedgerController::class, 'manualMarkAsPaid'])->name('rent.ledger.manual_paid');
    Route::post('/rent-ledger/{id}/revert', [\App\Http\Controllers\RentLedgerController::class, 'markAsUnpaid'])->name('rent.ledger.revert');
    Route::post('/rent-ledger/{id}/reject', [\App\Http\Controllers\RentLedgerController::class, 'rejectSlip'])->name('rent.ledger.reject');
});

// Shared Authenticated Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/rental-applications/{id}/contract', [RentalApplicationController::class, 'viewContract'])->name('rental.applications.contract');
    Route::get('/rental-applications/{id}/deposit-receipt', [RentalApplicationController::class, 'viewDepositReceipt'])->name('rental.applications.deposit_receipt');
    Route::get('/rent-ledger/{id}/receipt', [\App\Http\Controllers\RentLedgerController::class, 'viewReceipt'])->name('rent.ledger.receipt');
    Route::get('/properties/{id}/verification-document', [PropertyController::class, 'viewVerificationDocument'])->name('properties.verification_document');
});

// 5. Admin / URHP Governance Routes
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/urhp/verification', [PropertyController::class, 'adminIndex'])->name('admin.properties');
    Route::get('/urhp/verification/live-check', [PropertyController::class, 'adminLiveCheck'])->name('admin.properties.liveCheck');
    Route::post('/urhp/properties/{id}/approve', [PropertyController::class, 'approve'])->name('admin.properties.approve');
    Route::post('/urhp/properties/{id}/reject', [PropertyController::class, 'reject'])->name('admin.properties.reject');
    Route::get('/urhp/all-properties', [PropertyController::class, 'adminAllProperties'])->name('admin.properties.all');
    Route::get('/urhp/landlords', [PropertyController::class, 'adminLandlords'])->name('admin.landlords');
    Route::post('/urhp/landlords/{id}/suspend', [PropertyController::class, 'adminSuspendLandlord'])->name('admin.landlords.suspend');
    Route::post('/urhp/landlords/{id}/reinstate', [PropertyController::class, 'adminReinstateLandlord'])->name('admin.landlords.reinstate');

    // Manual e-KYC Verification Review (Protected Evidence Stream & Auto-Purge)
    Route::get('/urhp/landlords/{landlord}/kyc-evidence/{type}', [IdentityVerificationController::class, 'adminEvidence'])->name('admin.landlords.kyc_evidence');
    Route::post('/urhp/landlords/{landlord}/kyc-approve', [IdentityVerificationController::class, 'adminApproveManual'])->name('admin.landlords.kyc_approve');
    Route::post('/urhp/landlords/{landlord}/kyc-reject', [IdentityVerificationController::class, 'adminRejectManual'])->name('admin.landlords.kyc_reject');

    // Landlord Incident Reports Moderation (UC012.1 / UC027)
    Route::get('/urhp/landlord-reports', [\App\Http\Controllers\LandlordReportController::class, 'adminIndex'])->name('admin.landlord-reports.index');
    Route::get('/urhp/landlord-reports/{report}', [\App\Http\Controllers\LandlordReportController::class, 'adminShow'])->name('admin.landlord-reports.show');
    Route::patch('/urhp/landlord-reports/{report}/status', [\App\Http\Controllers\LandlordReportController::class, 'updateStatus'])->name('admin.landlord-reports.status');

    // URHP Governance Reports (Printable A4, Styled Excel & CSV)
    Route::get('/urhp/reports', [PropertyController::class, 'adminGovernanceReport'])->name('admin.reports');
    Route::get('/urhp/export-excel', [PropertyController::class, 'adminExportExcel'])->name('admin.export.excel');
    Route::get('/urhp/export-report', [PropertyController::class, 'adminExportCsv'])->name('admin.export.csv');
});

// Secret-Protected Cron Webhook for Render / External Schedulers
Route::post('/cron/rent-reminders', function (\Illuminate\Http\Request $request) {
    $secret = (string) config('services.cron.secret', '');
    $provided = (string) $request->header('X-Cron-Secret', '');

    if ($secret === '' || $provided === '' || !hash_equals($secret, $provided)) {
        abort(403, 'Unauthorized cron trigger.');
    }

    \Illuminate\Support\Facades\Artisan::call('rent:send-reminders');

    return response()->json([
        'success' => true,
        'message' => trim(\Illuminate\Support\Facades\Artisan::output()),
    ]);
})->middleware('throttle:5,1')
    ->withoutMiddleware([\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class])
    ->name('cron.rent_reminders');

require __DIR__ . '/auth.php';
