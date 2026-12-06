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
            'address' => '456 Jalan Jasin',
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
}
