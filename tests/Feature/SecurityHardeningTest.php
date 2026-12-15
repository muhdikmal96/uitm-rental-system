<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\RentalApplication;
use App\Models\Room;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SecurityHardeningTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_attacker_cannot_hijack_existing_account_via_change_verification_email(): void
    {
        $admin = User::factory()->create([
            'email' => 'urhpjasin@gmail.com',
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        $response = $this->post(route('otp.change_email.save'), [
            'current_email' => 'urhpjasin@gmail.com',
            'email' => 'attacker@evil.example',
        ]);

        $response->assertRedirect(route('register'));
        $this->assertDatabaseHas('users', [
            'id' => $admin->id,
            'email' => 'urhpjasin@gmail.com',
        ]);
        $this->assertDatabaseMissing('users', [
            'email' => 'attacker@evil.example',
        ]);
    }

    public function test_unauthenticated_attacker_cannot_verify_otp_for_existing_user_by_passing_email(): void
    {
        $admin = User::factory()->create([
            'email' => 'urhpjasin@gmail.com',
            'role' => 'admin',
            'email_verified_at' => now(),
            'verification_code' => '123456',
            'verification_code_expires_at' => now()->addMinutes(10),
        ]);

        $response = $this->post(route('otp.verify'), [
            'email' => $admin->email,
            'code' => '123456',
        ]);

        $response->assertRedirect(route('register'));
        $this->assertGuest();
    }

    public function test_otp_verification_locks_out_after_five_invalid_attempts(): void
    {
        $this->withSession([
            'pending_landlord_registration' => [
                'name' => 'TEST LANDLORD',
                'email' => 'landlord.lockout@example.com',
                'password' => Hash::make('StrongPass1!'),
                'role' => 'landlord',
                'gender' => 'Male',
                'phone_number' => '0123456789',
                'verification_code' => '654321',
                'verification_code_expires_at' => now()->addMinutes(15)->toIso8601String(),
            ],
            'pending_verification_email' => 'landlord.lockout@example.com',
            'pending_otp_attempts' => 5,
        ]);

        $response = $this->post(route('otp.verify'), [
            'code' => '654321',
        ]);

        $response->assertRedirect(route('register'));
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'landlord.lockout@example.com']);
    }

    public function test_suspended_user_cannot_authenticate_with_password(): void
    {
        $landlord = User::factory()->create([
            'email' => 'suspended.landlord@example.com',
            'password' => Hash::make('StrongPass1!'),
            'role' => 'landlord',
            'status' => 'suspended',
        ]);

        $response = $this->post('/login', [
            'email' => $landlord->email,
            'password' => 'StrongPass1!',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_student_cannot_bypass_permanent_gender_lock(): void
    {
        $maleStudent = User::factory()->create([
            'role' => 'student',
            'gender' => 'Male',
        ]);

        $response = $this->actingAs($maleStudent)->post(route('student.gender.save'), [
            'gender' => 'Female',
        ]);

        $response->assertForbidden();
        $this->assertSame('Male', $maleStudent->fresh()->gender);
    }

    public function test_landlord_cannot_inject_another_landlords_duitnow_qr_path(): void
    {
        Storage::fake('public');
        Storage::fake(private_storage_disk());

        $victimLandlord = User::factory()->create([
            'role' => 'landlord',
            'is_identity_verified' => true,
        ]);
        $attackerLandlord = User::factory()->create([
            'role' => 'landlord',
            'is_identity_verified' => true,
        ]);

        Property::create([
            'user_id' => $victimLandlord->id,
            'title' => 'Victim House',
            'address' => '123 Jalan Jasin',
            'monthly_rent' => 1000,
            'distance_km' => 1.5,
            'room_count' => 3,
            'furnishing' => 'Fully Furnished',
            'duitnow_qr' => 'properties/qr/victim_secret_qr.png',
            'status' => 'verified',
        ]);

        $response = $this->actingAs($attackerLandlord)->post(route('landlord.properties.store'), [
            'title' => 'Attacker House',
            'authorized_listing' => 1,
            'address' => '456 Jalan Jasin',
            'allowed_tenancy_durations' => [6],
            'bank_name' => 'Test Bank',
            'bank_account_number' => '123456789',
            'bank_account_holder' => 'Test Owner',
            'monthly_rent' => 900,
            'distance_km' => 2.0,
            'room_count' => 2,
            'furnishing' => 'Fully Furnished',
            'verification_document' => UploadedFile::fake()->create('doc.pdf', 100, 'application/pdf'),
            'property_images' => [UploadedFile::fake()->image('room.jpg')],
            'existing_duitnow_qr' => 'properties/qr/victim_secret_qr.png',
        ]);

        $response->assertRedirect(route('landlord.properties'));
        $created = Property::where('user_id', $attackerLandlord->id)->firstOrFail();
        $this->assertNull($created->duitnow_qr);
    }

    public function test_ekyc_verify_rejects_disallowed_data_uri_extensions(): void
    {
        $landlord = User::factory()->create([
            'role' => 'landlord',
        ]);

        $response = $this->actingAs($landlord)->postJson(route('landlord.ekyc.verify'), [
            'mykad_document' => UploadedFile::fake()->image('mykad.jpg'),
            'webcam_selfie' => 'data:image/php;base64,' . base64_encode('<?php echo "pwned"; ?>'),
        ]);

        $response->assertStatus(422);
    }

    public function test_ekyc_reset_for_testing_is_blocked_in_production(): void
    {
        $landlord = User::factory()->create([
            'role' => 'landlord',
            'is_identity_verified' => true,
            'verification_status' => 'verified',
        ]);

        $originalEnv = app()->environment();
        app()->detectEnvironment(fn () => 'production');

        try {
            $response = $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class)
                ->actingAs($landlord)
                ->post(route('landlord.ekyc.reset_test'));
            $response->assertNotFound();
            $this->assertTrue($landlord->fresh()->is_identity_verified);
        } finally {
            app()->detectEnvironment(fn () => $originalEnv);
        }
    }

    public function test_user_model_hides_sensitive_fields_in_json_serialization(): void
    {
        $user = User::factory()->create([
            'verification_code' => '999888',
            'mykad_number' => '990101-01-1234',
            'identity_selfie_path' => 'kyc_manual/secret_selfie.jpg',
            'identity_mykad_path' => 'kyc_manual/secret_ic.jpg',
            'google_id' => 'google-oauth-sub-12345',
        ]);

        $serialized = $user->toArray();

        $this->assertArrayNotHasKey('password', $serialized);
        $this->assertArrayNotHasKey('remember_token', $serialized);
        $this->assertArrayNotHasKey('verification_code', $serialized);
        $this->assertArrayNotHasKey('mykad_number', $serialized);
        $this->assertArrayNotHasKey('identity_selfie_path', $serialized);
        $this->assertArrayNotHasKey('identity_mykad_path', $serialized);
        $this->assertArrayNotHasKey('google_id', $serialized);
    }

    public function test_security_headers_are_attached_to_responses(): void
    {
        $response = $this->get('/');

        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('X-Permitted-Cross-Domain-Policies', 'none');
        $this->assertStringContainsString('camera=(self)', (string) $response->headers->get('Permissions-Policy'));
    }

    public function test_dashboard_blocks_unknown_role_from_viewing_admin_dashboard(): void
    {
        $user = User::factory()->create([
            'role' => 'guest_unknown',
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));
        $response->assertForbidden();
    }

    public function test_idor_student_cannot_view_another_students_rental_contract(): void
    {
        $landlord = User::factory()->create(['role' => 'landlord']);
        $studentA = User::factory()->create(['role' => 'student', 'gender' => 'Male']);
        $studentB = User::factory()->create(['role' => 'student', 'gender' => 'Male']);

        $property = Property::create([
            'user_id' => $landlord->id,
            'title' => 'Taman Jasin Perdana',
            'address' => 'No 1 Jalan Perdana',
            'monthly_rent' => 1200,
            'distance_km' => 1.0,
            'room_count' => 2,
            'furnishing' => 'Fully Furnished',
            'status' => 'verified',
        ]);

        $room = Room::create([
            'property_id' => $property->id,
            'room_name' => 'Master Bedroom',
            'capacity' => 2,
            'is_private' => false,
        ]);

        $application = RentalApplication::create([
            'room_id' => $room->id,
            'student_id' => $studentA->id,
            'check_in_date' => now()->addDays(5)->toDateString(),
            'check_out_date' => now()->addMonths(6)->toDateString(),
            'term_months' => 6,
            'status' => 'contract_offered',
            'deposit_status' => 'pending',
        ]);

        $this->actingAs($studentB)
            ->get(route('rental.applications.contract', $application->id))
            ->assertForbidden();
    }

    public function test_idor_landlord_cannot_edit_or_archive_another_landlords_property(): void
    {
        $landlordA = User::factory()->create(['role' => 'landlord']);
        $landlordB = User::factory()->create(['role' => 'landlord']);

        $property = Property::create([
            'user_id' => $landlordA->id,
            'title' => 'Landlord A Property',
            'address' => 'No 10 Jalan Melaka',
            'monthly_rent' => 1000,
            'distance_km' => 2.0,
            'room_count' => 3,
            'furnishing' => 'Fully Furnished',
            'status' => 'verified',
        ]);

        $this->actingAs($landlordB)
            ->get(route('landlord.properties.edit', $property->id))
            ->assertForbidden();

        $this->actingAs($landlordB)
            ->post(route('landlord.properties.archive', $property->id))
            ->assertForbidden();
    }

    public function test_guest_can_open_public_directory_without_null_user_error(): void
    {
        $response = $this->get(route('properties.directory'));
        $response->assertOk();
    }

    public function test_sensitive_documents_require_authentication_and_ownership(): void
    {
        Storage::fake('local');
        Storage::fake('public');

        $admin = User::factory()->create(['role' => 'admin']);
        $landlordA = User::factory()->create(['role' => 'landlord']);
        $landlordB = User::factory()->create(['role' => 'landlord']);
        $studentA = User::factory()->create(['role' => 'student', 'gender' => 'Male']);
        $studentB = User::factory()->create(['role' => 'student', 'gender' => 'Male']);

        Storage::disk('local')->put('private/verification_documents/owner_bill.pdf', 'pdf-bytes');
        Storage::disk('local')->put('private/deposits/receipts/dep_slip.pdf', 'dep-bytes');
        Storage::disk('public')->put('rent_receipts/legacy_rent.pdf', 'rent-bytes');

        $property = Property::create([
            'user_id' => $landlordA->id,
            'title' => 'Taman Jasin Jaya',
            'address' => 'No 12 Jalan Jaya',
            'monthly_rent' => 1000,
            'distance_km' => 1.2,
            'room_count' => 2,
            'furnishing' => 'Fully Furnished',
            'verification_document' => 'private/verification_documents/owner_bill.pdf',
            'status' => 'verified',
        ]);

        $room = Room::create([
            'property_id' => $property->id,
            'room_name' => 'Master Room',
            'capacity' => 2,
            'is_private' => false,
        ]);

        $application = RentalApplication::create([
            'room_id' => $room->id,
            'student_id' => $studentA->id,
            'check_in_date' => now()->addDays(3)->toDateString(),
            'check_out_date' => now()->addMonths(6)->toDateString(),
            'term_months' => 6,
            'status' => 'payment_submitted',
            'deposit_status' => 'submitted',
            'deposit_receipt' => 'private/deposits/receipts/dep_slip.pdf',
        ]);

        $roomTenant = \App\Models\RoomTenant::create([
            'property_room_id' => $room->id,
            'user_id' => $studentA->id,
            'share_count' => 1,
            'status' => 'active',
        ]);

        $rentRecord = \App\Models\MonthlyRentRecord::create([
            'room_tenant_id' => $roomTenant->id,
            'billing_month' => '2026-12',
            'amount' => 250.00,
            'status' => 'pending',
            'receipt_slip' => 'rent_receipts/legacy_rent.pdf',
        ]);

        // 1. Unauthenticated requests redirect to login
        $this->get(route('properties.verification_document', $property->id))->assertRedirect(route('login'));
        $this->get(route('rental.applications.deposit_receipt', $application->id))->assertRedirect(route('login'));

        // 2. Unauthorized users get 403
        $this->actingAs($landlordB)->get(route('properties.verification_document', $property->id))->assertForbidden();
        $this->actingAs($studentB)->get(route('properties.verification_document', $property->id))->assertForbidden();
        $this->actingAs($studentB)->get(route('rental.applications.deposit_receipt', $application->id))->assertForbidden();
        $this->actingAs($landlordB)->get(route('rental.applications.deposit_receipt', $application->id))->assertForbidden();

        // 3. Authorized owners (student owner, landlord owner, admin) and active tenant can access with no-store headers
        foreach ([$landlordA, $studentA, $admin] as $authorizedUser) {
            $docResp = $this->actingAs($authorizedUser)->get(route('properties.verification_document', $property->id));
            $docResp->assertOk();
            $docResp->assertHeader('X-Content-Type-Options', 'nosniff');
            $this->assertStringContainsString('no-store', (string) $docResp->headers->get('Cache-Control'));
        }

        foreach ([$studentA, $landlordA, $admin] as $authorizedUser) {
            $depResp = $this->actingAs($authorizedUser)->get(route('rental.applications.deposit_receipt', $application->id));
            $depResp->assertOk();
            $depResp->assertHeader('X-Content-Type-Options', 'nosniff');
            $this->assertStringContainsString('no-store', (string) $depResp->headers->get('Cache-Control'));
        }
    }

    public function test_confirm_password_enforces_rate_limiting(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('CorrectPass1!'),
        ]);

        for ($i = 0; $i < 6; $i++) {
            $this->actingAs($user)->post('/confirm-password', [
                'password' => 'WrongPass1!',
            ])->assertSessionHasErrors('password');
        }

        $this->actingAs($user)->post('/confirm-password', [
            'password' => 'WrongPass1!',
        ])->assertStatus(429);
    }

    public function test_csp_report_only_header_is_attached(): void
    {
        $response = $this->get('/');
        $csp = (string) $response->headers->get('Content-Security-Policy-Report-Only');
        $this->assertStringContainsString("default-src 'self'", $csp);
        $this->assertStringContainsString("frame-ancestors 'self'", $csp);
    }

    public function test_admin_csv_export_enforces_role_and_neutralizes_formulas(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $student = User::factory()->create(['role' => 'student', 'gender' => 'Male']);
        $landlord = User::factory()->create(['role' => 'landlord', 'name' => 'Test Landlord']);

        Property::create([
            'user_id' => $landlord->id,
            'title' => '=CMD("calc")',
            'address' => '+123 Jalan Test',
            'monthly_rent' => 800,
            'distance_km' => 1.0,
            'room_count' => 2,
            'furnishing' => 'Fully Furnished',
            'status' => 'verified',
        ]);

        $this->get(route('admin.export.csv'))->assertRedirect(route('login'));
        $this->actingAs($student)->get(route('admin.export.csv'))->assertForbidden();
        $this->actingAs($landlord)->get(route('admin.export.csv'))->assertForbidden();

        $response = $this->actingAs($admin)->get(route('admin.export.csv'));
        $response->assertOk();
        $this->assertStringContainsString('text/csv', (string) $response->headers->get('Content-Type'));
        $content = $response->streamedContent();
        $this->assertStringContainsString("'=CMD(", $content);
        $this->assertStringContainsString("'+123 Jalan Test", $content);
    }

    public function test_admin_governance_report_enforces_role_and_supports_month_filter(): void
    {
        $admin = User::factory()->create(['role' => 'admin', 'name' => 'URHP Admin']);
        $student = User::factory()->create(['role' => 'student', 'gender' => 'Male']);
        $landlord = User::factory()->create(['role' => 'landlord']);

        Property::create([
            'user_id' => $landlord->id,
            'title' => 'Taman Jasin Report Unit',
            'address' => 'No 1 Jalan Jasin',
            'monthly_rent' => 950,
            'distance_km' => 1.5,
            'room_count' => 3,
            'furnishing' => 'Fully Furnished',
            'status' => 'verified',
        ]);

        $this->get(route('admin.reports'))->assertRedirect(route('login'));
        $this->actingAs($student)->get(route('admin.reports'))->assertForbidden();
        $this->actingAs($landlord)->get(route('admin.reports'))->assertForbidden();

        $currentMonth = now('Asia/Kuala_Lumpur')->format('Y-m');
        $response = $this->actingAs($admin)->get(route('admin.reports', ['month' => $currentMonth]));
        $response->assertOk();
        $response->assertSee('URHP Monthly Governance Report');
        $response->assertSee('Taman Jasin Report Unit');
        $response->assertSee('no physical signature is required');

        $allTimeResponse = $this->actingAs($admin)->get(route('admin.reports', ['scope' => 'all']));
        $allTimeResponse->assertOk();
        $allTimeResponse->assertSee('All Time (Cumulative)');
        $allTimeResponse->assertSee(route('admin.export.excel', ['month' => 'all']));
        $older = Property::where('title', 'Taman Jasin Report Unit')->firstOrFail()->replicate();
        $older->title = 'Prior period property';
        $older->created_at = now('Asia/Kuala_Lumpur')->subMonthNoOverflow();
        $older->save();
        $defaultCsv = $this->get(route('admin.export.csv'))->assertOk()->streamedContent();
        $this->assertStringContainsString('Taman Jasin Report Unit', $defaultCsv);
        $this->assertStringNotContainsString('Prior period property', $defaultCsv);
        $this->assertStringContainsString('Prior period property',
            $this->get(route('admin.export.csv', ['scope' => 'all']))->assertOk()->streamedContent());
        $previous = now('Asia/Kuala_Lumpur')->subMonthNoOverflow()->format('Y-m');
        $this->assertStringNotContainsString('Taman Jasin Report Unit',
            $this->get(route('admin.export.csv', ['month' => $previous]))->streamedContent());
        $this->assertStringContainsString('Taman Jasin Report Unit',
            $this->get(route('admin.export.csv', ['month' => $currentMonth]))->streamedContent());
        $this->get(route('admin.export.excel', ['month' => 'all']))->assertDownload('urhp-governance-report-all.xlsx');

        // Styled XLSX export enforces admin role and returns valid spreadsheet
        $this->actingAs($student)->get(route('admin.export.excel'))->assertForbidden();
        $xlsxResp = $this->actingAs($admin)->get(route('admin.export.excel', ['month' => $currentMonth]));
        $xlsxResp->assertOk();
        $this->assertStringContainsString('spreadsheetml.sheet', (string) $xlsxResp->headers->get('Content-Type'));
    }
    public function test_failed_resend_keeps_previous_code_and_attempt_count(): void
    {
        \Illuminate\Support\Facades\Notification::shouldReceive('send')->once()->andThrow(new \RuntimeException());
        $pending = ['email' => 'pending@example.com', 'name' => 'Pending', 'verification_code' => '123456'];
        $this->withSession(['pending_landlord_registration' => $pending, 'pending_otp_attempts' => 3])
            ->post(route('otp.resend'))->assertSessionHasErrors('email')->assertSessionMissing('status')
            ->assertSessionHas('pending_landlord_registration', $pending)->assertSessionHas('pending_otp_attempts', 3);
    }

    public function test_admin_cannot_overwrite_completed_identity_review(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $owner = User::factory()->create(['role' => 'landlord', 'is_identity_verified' => true, 'verification_status' => 'verified']);
        $this->actingAs($admin)->post(route('admin.landlords.kyc_reject', $owner))->assertStatus(409);
        $this->assertTrue($owner->fresh()->isIdentityVerified());
    }

    public function test_profile_and_onboarding_preserve_verified_and_pending_names(): void
    {
        foreach (['verified', 'pending_manual_review'] as $state) {
            $owner = User::factory()->create([
                'name' => 'Original Owner', 'role' => 'landlord', 'verification_status' => $state,
                'is_identity_verified' => $state === 'verified',
            ]);
            $payload = ['email' => $owner->email, 'name' => 'Another Owner', 'phone_number' => '0123456789'];
            $this->actingAs($owner)->patch(route('profile.update'), $payload)->assertSessionHasErrors('name');
            $this->post(route('landlord.onboarding.save'), $payload)->assertSessionHasErrors('name');
            $this->assertSame('Original Owner', $owner->fresh()->name);
        }
    }
}
