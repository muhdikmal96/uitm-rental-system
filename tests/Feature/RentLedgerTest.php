<?php

namespace Tests\Feature;

use App\Http\Controllers\RoomManagementController;
use App\Models\Conversation;
use App\Models\LandlordReport;
use App\Models\MonthlyRentRecord;
use App\Models\Property;
use App\Models\PropertyRoom;
use App\Models\RentalApplication;
use App\Models\RoomTenant;
use App\Models\User;
use App\Notifications\LandlordReportSubmittedNotification;
use App\Notifications\NewMessageReceivedNotification;
use App\Notifications\PropertyVerificationNotification;
use App\Notifications\RoomApplicationNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RentLedgerTest extends TestCase
{
    use RefreshDatabase;

    private User $landlord;
    private User $student;
    private User $admin;
    private Property $property;
    private PropertyRoom $room;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        Storage::fake(private_storage_disk());
        Notification::fake();

        $this->landlord = User::factory()->create([
            'role' => 'landlord',
            'name' => 'Owner Landlord',
            'email' => 'landlord@test.com',
            'status' => 'active',
            'is_identity_verified' => true,
            'verification_status' => 'verified',
            'identity_verified_at' => now(),
        ]);

        $this->student = User::factory()->create([
            'role' => 'student',
            'name' => 'Muhammad Ikmal',
            'email' => 'ikmal@student.uitm.edu.my',
            'gender' => 'Male',
            'status' => 'active',
        ]);

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'name' => 'URHP Admin',
            'email' => 'admin@uitm.edu.my',
            'status' => 'active',
        ]);

        $this->property = Property::create([
            'user_id' => $this->landlord->id,
            'title' => 'Taman Seri Jasin House',
            'address' => 'No 12, Jalan Seri Jasin 2',
            'monthly_rent' => 600.00,
            'deposit_amount' => 300.00,
            'distance_km' => 2.5,
            'room_count' => 2,
            'status' => 'verified',
            'gender_preference' => 'Male Only',
            'furnishing' => 'Fully Furnished',
            'verification_document' => 'docs/utility.pdf',
            'bank_name' => 'Maybank / Maybank Islamic',
            'bank_account_number' => '154012345678',
            'bank_account_holder' => 'OWNER LANDLORD',
        ]);

        $this->room = PropertyRoom::create([
            'property_id' => $this->property->id,
            'room_name' => 'Master Bedroom',
            'capacity' => 2,
            'is_private' => false,
        ]);
    }

    private function checkPage(string $name, string $url): void
    {
        $page = $this->get($url)->assertOk();
        if ($directory = getenv('WEB_R9A_FIXTURES')) {
            file_put_contents($directory.'/'.$name.'.html', $page->getContent());
        }
    }

    public function test_guest_browsing_and_role_preferences(): void
    {
        $this->checkPage('guest', '/directory');
        foreach ([$this->student, $this->landlord, $this->admin] as $user) {
            $this->actingAs($user);
            $this->checkPage($user->role, route('notifications.preferences'));
            foreach ([true, false] as $enabled) {
                $this->post(route('notifications.updatePreferences'), [
                    'pref_keys' => ['email_chat_message' => 1],
                    'preferences' => $enabled ? ['email_chat_message' => 1] : [],
                ])->assertRedirect();
                $this->assertSame($enabled, $user->refresh()->notification_preferences['email_chat_message']);
            }
        }
        $this->actingAs($this->landlord);
        $this->checkPage('profile', '/profile');
    }

    public function test_retired_manual_assignment_and_monthly_ledger_routes_and_actions_are_absent(): void
    {
        $retiredRoutes = [
            'rooms.assign_tenant',
            'rent.ledger.submit_slip',
            'rent.ledger.verify',
            'rent.ledger.manual_paid',
            'rent.ledger.revert',
            'rent.ledger.reject',
            'rent.ledger.receipt',
            'cron.rent_reminders',
        ];

        foreach ($retiredRoutes as $routeName) {
            $this->assertFalse(Route::has($routeName), "Retired route {$routeName} should not exist.");
        }

        $this->assertFileDoesNotExist(app_path('Http/Controllers/RentLedgerController.php'));
        $this->assertFileDoesNotExist(app_path('Console/Commands/SendRentDueReminders.php'));
        $this->assertFalse(method_exists(RoomManagementController::class, 'assignTenant'));

        $this->actingAs($this->landlord)->post("/rooms/{$this->room->id}/assign", ['user_id' => $this->student->id])->assertNotFound();
        $this->actingAs($this->student)->post('/rent-ledger/submit-slip', [])->assertNotFound();
        $this->actingAs($this->landlord)->post('/rent-ledger/1/verify')->assertNotFound();
        $this->actingAs($this->landlord)->post('/rent-ledger/manual-paid', [])->assertNotFound();
        $this->actingAs($this->landlord)->post('/rent-ledger/1/revert')->assertNotFound();
        $this->actingAs($this->landlord)->post('/rent-ledger/1/reject', [])->assertNotFound();
        $this->actingAs($this->student)->get('/rent-ledger/1/receipt')->assertNotFound();
    }

    public function test_deposit_only_workflow_with_rejection_resubmission_and_zero_monthly_records(): void
    {
        $checkInDate = now()->addDays(5)->startOfDay();
        $expectedEndDate = $checkInDate->copy()->addMonthsNoOverflow(6)->subDay()->toDateString();

        // 1. Student applies for room
        $this->actingAs($this->student)->post(route('rental.applications.store'), [
            'room_id' => $this->room->id,
            'check_in_date' => $checkInDate->toDateString(),
            'term_months' => 6,
            'is_private' => false,
            'message' => 'Looking for a room near campus.',
        ])->assertSessionHas('success');

        $application = RentalApplication::where('student_id', $this->student->id)->firstOrFail();
        $this->assertSame('pending', $application->status);

        $url = route('rental.applications.contract', $application);
        $this->get($url)->assertOk()->assertSee('Preview only')->assertDontSee('Accept &amp; Execute', false);
        $this->actingAs($this->landlord)->get($url)->assertSee('Preview only');

        // 2. Landlord issues contract offer with deposit terms
        $this->actingAs($this->landlord)->post(route('rental.applications.offer', $application->id), [
            'deposit_amount' => 300.00,
            'house_rules' => 'Keep common areas clean.',
        ])->assertSessionHas('success');

        $application->refresh();
        $this->assertSame('contract_offered', $application->status);

        $this->actingAs($this->student)->get($url)->assertOk()->assertSee('Issued · Unsigned')
            ->assertSee('Keep common areas clean.')->assertSee('Print / Save as PDF');

        $this->checkPage('issued', $url);
        // 3. Student accepts agreement
        $this->actingAs($this->student)->post(route('rental.applications.sign', $application->id), [
            'offer_version' => $application->offer_version,
            'consent_agreed' => '1',
            'signature_name' => 'Muhammad Ikmal',
        ])->assertRedirect(route('student.accommodation'));

        $application->refresh();
        $this->assertSame('awaiting_deposit', $application->status);

        // 4. Student submits initial deposit receipt -> landlord rejects -> student resubmits
        $firstSlip = UploadedFile::fake()->create('blurry_deposit.pdf', 100, 'application/pdf');
        $this->actingAs($this->student)->post(route('rental.applications.submit_deposit', $application->id), [
            'deposit_receipt' => $firstSlip,
        ])->assertRedirect(route('student.accommodation'));

        $application->refresh();
        $this->assertSame('payment_submitted', $application->status);

        $this->actingAs($this->landlord);
        $this->checkPage('applications', route('landlord.applications'));
        $this->checkPage('properties', route('landlord.properties'));
        $this->post(route('rental.applications.reject_deposit', $application), ['notes' => '   '])
            ->assertSessionHasErrors('notes');
        $this->actingAs($this->landlord)->post(route('rental.applications.reject_deposit', $application->id), [
            'notes' => 'Receipt reference is unreadable.',
        ])->assertSessionHas('success');

        $application->refresh();
        $this->assertSame('awaiting_deposit', $application->status);
        $this->assertSame('rejected', $application->deposit_status);

        $this->assertSame('Receipt reference is unreadable.', $application->landlord_notes);
        $this->assertTrue($application->expires_at->between(now()->addHours(48)->subSeconds(30), now()->addHours(48)));
        Notification::assertSentTo($this->student, RoomApplicationNotification::class,
            fn ($notice) => $notice->type === 'deposit_rejected'
                && str_contains(json_encode($notice->toArray($this->student)), 'Receipt reference is unreadable.'));
        $secondSlip = UploadedFile::fake()->createWithContent('clear_deposit.pdf', "%PDF-1.4\nDeposit proof bytes");
        $this->actingAs($this->student)->post(route('rental.applications.submit_deposit', $application->id), [
            'deposit_receipt' => $secondSlip,
        ])->assertRedirect(route('student.accommodation'));

        $application->refresh();
        $this->assertSame('payment_submitted', $application->status);
        $this->assertSame('submitted', $application->deposit_status);

        $disk = Storage::disk(private_storage_disk());
        $proof = $disk->get($application->deposit_receipt);
        $disk->delete($application->deposit_receipt);
        $this->actingAs($this->landlord)->post(route('rental.applications.verify_deposit', $application))
            ->assertSessionHas('error');
        $this->assertSame('payment_submitted', $application->fresh()->status);
        $this->assertDatabaseCount('room_tenants', 0);
        $disk->put($application->deposit_receipt, $proof);

        // 5. Landlord verifies deposit -> creates exactly one active tenancy, updates occupancy, zero monthly records
        $this->actingAs($this->landlord)->post(route('rental.applications.verify_deposit', $application->id))
            ->assertSessionHas('success');

        $application->refresh();
        $this->assertSame('approved', $application->status);
        $this->assertSame('verified', $application->deposit_status);
        $this->assertNotNull($application->deposit_receipt);

        $activeTenancies = RoomTenant::where('user_id', $this->student->id)->active()->get();
        $this->assertCount(1, $activeTenancies);
        $tenancy = $activeTenancies->first();
        $this->assertSame($this->room->id, $tenancy->property_room_id);
        $this->assertSame(6, $tenancy->term_months);
        $this->assertSame($checkInDate->toDateString(), $tenancy->start_date->format('Y-m-d'));
        $this->assertSame($expectedEndDate, $tenancy->end_date->format('Y-m-d'));
        $this->assertSame(1, $this->room->fresh()->vacancies_count);
        $this->assertSame(0, MonthlyRentRecord::where('room_tenant_id', $tenancy->id)->count());

        // Deposit receipt remains accessible to student and landlord
        $this->actingAs($this->student)->get(route('rental.applications.deposit_receipt', $application->id))->assertOk();
        $this->actingAs($this->landlord)->get(route('rental.applications.deposit_receipt', $application->id))->assertOk();

        Notification::assertSentTo($this->student, RoomApplicationNotification::class);
        Notification::assertSentTo($this->landlord, RoomApplicationNotification::class);

        $this->actingAs($this->admin);
        $this->checkPage('all', route('admin.properties.all'));
        $this->actingAs($this->student);
        $this->checkPage('signed', $url);
        $this->checkPage('accommodation', route('student.accommodation'));
        $bytes = Storage::disk(private_storage_disk())->get($application->deposit_receipt);
        $terms = $application->contract_terms;
        $roomId = $this->room->id;
        $this->actingAs($this->landlord)->delete(route('rooms.remove_tenant', $tenancy), [
            'reason' => 'Student moved to campus', 'confirm_end_tenancy' => '1',
        ])->assertSessionHas('success');
        $this->assertSame(2, $this->room->fresh()->vacancies_count);
        $this->post(route('rooms.archive', $roomId))->assertSessionHas('success');
        $this->assertTrue($this->room->fresh()->isArchived());
        $this->post(route('rooms.restore', $roomId))->assertSessionHas('success');
        $this->assertFalse($this->room->fresh()->isArchived());
        $this->actingAs($this->student)->post(route('rental.applications.store'), [
            'room_id' => $roomId, 'term_months' => 6,
            'check_in_date' => today()->addDays(20)->toDateString(),
        ])->assertSessionHas('success');
        $this->assertSame(2, RentalApplication::where('room_id', $roomId)->count());
        $this->assertSame($terms, $application->refresh()->contract_terms);
        foreach ([$this->student, $this->landlord] as $reader) {
            $this->actingAs($reader)->get($url)->assertOk()->assertSee('Signed')->assertViewHas('terms', $terms);
        }
        $this->assertSame($bytes, Storage::disk(private_storage_disk())->get($application->deposit_receipt));
        $this->assertSame('verified', $application->deposit_status);
        $this->assertSame(0, MonthlyRentRecord::count());

    }

    public function test_pages_render_without_picker_or_ledger_controls_and_preserve_historical_data(): void
    {
        // Seed a historical concluded tenancy + rent record + receipt alongside an active tenant
        $historicalStudent = User::factory()->create([
            'role' => 'student',
            'name' => 'Historical Resident',
            'email' => 'hist@student.uitm.edu.my',
            'gender' => 'Male',
        ]);

        $historicalTenancy = RoomTenant::create([
            'property_room_id' => $this->room->id,
            'user_id' => $historicalStudent->id,
            'share_count' => 1,
            'status' => 'concluded',
            'term_months' => 6,
            'start_date' => '2026-01-01',
            'end_date' => '2026-06-30',
            'concluded_at' => now()->subMonth(),
        ]);

        $historicalBytes = "%PDF-1.4\n% Historical rent receipt fixture bytes\n";
        $historicalReceiptPath = 'private/rent_receipts/historical_feb.pdf';
        Storage::disk(private_storage_disk())->put($historicalReceiptPath, $historicalBytes);

        $historicalRecord = MonthlyRentRecord::create([
            'room_tenant_id' => $historicalTenancy->id,
            'billing_month' => '2026-02',
            'amount' => 300.00,
            'status' => 'paid',
            'receipt_slip' => $historicalReceiptPath,
            'verified_at' => now()->subMonths(2),
        ]);

        $activeTenancy = RoomTenant::create([
            'property_room_id' => $this->room->id,
            'user_id' => $this->student->id,
            'share_count' => 1,
            'status' => 'active',
            'term_months' => 6,
            'start_date' => '2026-11-01',
            'end_date' => '2027-04-30',
        ]);

        // Landlord portal renders cleanly without picker payload or monthly rent controls while keeping active tenant visible
        $landlordResp = $this->actingAs($this->landlord)->get(route('landlord.properties'));
        $landlordResp->assertOk();
        $landlordResp->assertSee('Owner Landlord');
        $landlordResp->assertSee($this->student->name);
        $landlordResp->assertSee('End Tenancy');
        $landlordResp->assertDontSee('__registeredStudents', false);
        $landlordResp->assertDontSee('studentPicker', false);
        $landlordResp->assertDontSee('Rent Tracker');
        $landlordResp->assertDontSee('Rent Checklist');
        $landlordResp->assertDontSee('/rent-ledger/', false);
        $landlordResp->assertDontSee('/assign', false);

        // Landlord create & edit property pages render cleanly with deposit-only wording
        $createResp = $this->actingAs($this->landlord)->get(route('landlord.properties.create'));
        $createResp->assertOk();
        $createResp->assertSee('Receiving Bank Account for Security Deposit Transfers');
        $createResp->assertDontSee('Monthly Rent Transfers');

        $editResp = $this->actingAs($this->landlord)->get(route('landlord.properties.edit', $this->property->id));
        $editResp->assertOk();
        $editResp->assertSee('Receiving Bank Account for Security Deposit Transfers');
        $editResp->assertDontSee('upcoming rent payments');

        // Student accommodation page renders cleanly without monthly slip submission controls
        $studentResp = $this->actingAs($this->student)->get(route('student.accommodation'));
        $studentResp->assertOk();
        $studentResp->assertSee($this->property->title);
        $studentResp->assertSee('Deposit-Only Portal Workflow');
        $studentResp->assertDontSee('Submit Rent Slip');
        $studentResp->assertDontSee('Scheduled Monthly Rent Cycles');
        $studentResp->assertDontSee('/rent-ledger/', false);

        // Admin pages & guest landing page render cleanly
        $this->actingAs($this->admin)->get(route('admin.properties'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.properties.all'))->assertOk();
        $this->actingAs($this->admin)->get(route('admin.landlords'))->assertOk();

        Auth::logout();
        $guestResp = $this->get('/');
        $guestResp->assertOk();
        $guestResp->assertDontSee('Rent Ledger');
        $guestResp->assertDontSee('rent ledger');

        // Historical tenancy, payment record, and receipt slip remain intact after retained checkout of active tenant
        $this->actingAs($this->landlord)->delete(route('rooms.remove_tenant', $activeTenancy->id), [
            'reason' => 'Student completed semester early',
            'confirm_end_tenancy' => '1',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('room_tenants', [
            'id' => $historicalTenancy->id,
            'status' => 'concluded',
        ]);
        $this->assertDatabaseHas('monthly_rent_records', [
            'id' => $historicalRecord->id,
            'status' => 'paid',
            'receipt_slip' => $historicalReceiptPath,
        ]);
        $this->assertSame($historicalBytes, Storage::disk(private_storage_disk())->get($historicalReceiptPath));
    }

    public function test_unrelated_chat_complaint_and_property_notifications_remain_available(): void
    {
        // Chat notification
        $conv = Conversation::create([
            'sender_id' => $this->student->id,
            'receiver_id' => $this->landlord->id,
        ]);

        $this->actingAs($this->student)->post(route('chat.send', $conv->id), [
            'body' => 'Hello, checking deposit transfer details.',
        ])->assertRedirect();

        Notification::assertSentTo($this->landlord, NewMessageReceivedNotification::class);

        // Property verification notification
        $this->property->update(['status' => 'pending', 'authorized_at' => now(), 'verification_document' => 'bill.pdf']);
        Storage::disk(private_storage_disk())->put('bill.pdf', '');
        $this->actingAs($this->admin)->post(route('admin.properties.approve', $this->property), [
            'review_token' => $this->property->fresh()->reviewToken(),
        ])->assertSessionHas('error');
        $this->assertSame('pending', $this->property->fresh()->status);
        Storage::disk(private_storage_disk())->put('bill.pdf', '%PDF-1.4');
        $this->actingAs($this->admin)->post(route('admin.properties.approve', $this->property->id), ['review_token' => $this->property->fresh()->reviewToken()])
            ->assertSessionHas('success');

        Notification::assertSentTo($this->landlord, PropertyVerificationNotification::class);

        // Complaint submission & admin notification remain functional
        $this->actingAs($this->student)->post(route('landlord-reports.store'), [
            'landlord_id' => $this->landlord->id,
            'property_id' => $this->property->id,
            'category' => 'safety_concern',
            'incident_description' => 'Reported a leaking pipe and broken latch in the shared bathroom for inspection.',
        ])->assertRedirect();

        $this->assertSame(1, LandlordReport::where('reporter_id', $this->student->id)->count());
        Notification::assertSentTo($this->admin, LandlordReportSubmittedNotification::class);
    }
    public function test_private_tenancy_displays_actual_shares_instead_of_shared_badge(): void
    {
        $this->room->update(['capacity' => 3]);
        $this->actingAs($this->student)->post(route('rental.applications.store'), [
            'room_id' => $this->room->id,
            'check_in_date' => today()->addDays(3)->toDateString(),
            'term_months' => 6,
            'is_private' => true,
        ])->assertSessionHas('success');
        $app = RentalApplication::sole();
        $this->actingAs($this->landlord)->post(route('rental.applications.offer', $app), [
            'deposit_amount' => 0,
        ])->assertSessionHas('success');
        $this->actingAs($this->student)->post(route('rental.applications.sign', $app), [
            'offer_version' => $app->refresh()->offer_version,
            'consent_agreed' => 1,
        ])->assertSessionHas('success');

        $response = $this->get(route('student.accommodation'))->assertOk();
        $this->assertTrue($response->viewData('financials')['is_private_room']);
        $response->assertSeeText('Private Single Occupancy')->assertSeeText('(3 Shares)')
            ->assertDontSeeText('Double Share')->assertDontSeeText('Shared Room (Capacity');
    }

    public function test_revised_zero_deposit_offer_requires_fresh_consent_and_preserves_rent(): void
    {
        $this->property->update(['monthly_rent' => 1001]);
        $this->room->update(['capacity' => 4]);
        $this->actingAs($this->student)->post(route('rental.applications.store'), [
            'room_id' => $this->room->id,
            'check_in_date' => today()->addDays(3)->toDateString(),
            'term_months' => 6,
        ])->assertSessionHas('success');
        $app = RentalApplication::sole();
        $post = fn ($actor, $action, $data = []) => $this->actingAs($actor)
            ->post(route('rental.applications.'.$action, $app), $data);

        $post($this->landlord, 'verify_deposit')->assertSessionHas('error');
        $post($this->landlord, 'offer', ['deposit_amount' => 300])->assertSessionHas('success');
        $post($this->student, 'submit_deposit', ['deposit_receipt' => UploadedFile::fake()->create('x.pdf')])
            ->assertSessionHas('error');
        $consent = ['consent_agreed' => 1, 'offer_version' => 1];
        $post($this->student, 'sign', $consent)->assertSessionHas('success');
        $post($this->landlord, 'offer', ['deposit_amount' => 0])->assertSessionHas('success');
        $app->refresh();
        $this->assertNull($app->student_agreed_at);
        $this->assertNotNull($app->prior_offers[0]['student_agreed_at']);
        $this->assertStringContainsString('RM 0.00', $app->contract_terms);
        $this->assertStringContainsString('RM 250.25', $app->contract_terms);
        $post($this->student, 'sign', $consent)->assertSessionHas('error');
        $this->assertDatabaseCount('room_tenants', 0);
        $this->property->update(['monthly_rent' => 1500]);
        $consent['offer_version'] = 2;
        $post($this->student, 'sign', $consent)->assertSessionHas('success');
        $this->assertSame('not_required', $app->refresh()->deposit_status);
        $this->assertSame('250.25', $app->agreed_rent);
        $this->assertNull($app->deposit_verified_at);
        $post($this->landlord, 'reject_deposit')->assertSessionHas('error');
        $post($this->landlord, 'verify_deposit')->assertSessionHas('error');
        $this->assertSame('approved', $app->fresh()->status);
        $this->assertDatabaseCount('room_tenants', 1);
        $this->actingAs($this->student)->get(route('student.accommodation'))->assertOk()->assertSee('250.25');
    }
}
