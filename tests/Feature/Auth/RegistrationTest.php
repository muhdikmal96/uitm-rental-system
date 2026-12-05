<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Notifications\LandlordVerificationOtpNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_landlord_registration_does_not_insert_to_db_until_verified(): void
    {
        Notification::fake();

        $response = $this->post('/register', [
            'name' => 'En Ali bin Abu',
            'email' => 'landlord@example.com',
            'phone_number' => '0123456789',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        // CRUCIAL: Database must NOT contain the unverified user!
        $this->assertDatabaseMissing('users', [
            'email' => 'landlord@example.com',
        ]);

        $pending = session('pending_landlord_registration');
        $this->assertNotNull($pending);
        $this->assertEquals('landlord@example.com', $pending['email']);
        $this->assertEquals('EN ALI BIN ABU', $pending['name']);
        $this->assertEquals(6, strlen($pending['verification_code']));

        Notification::assertSentOnDemand(LandlordVerificationOtpNotification::class, function ($notification, $channels, $notifiable) {
            return $notifiable->routes['mail'] === 'landlord@example.com'
                && strlen($notification->code) === 6;
        });

        $response->assertRedirect(route('otp.verify.form'));
    }

    public function test_landlord_can_verify_6_digit_otp_and_then_user_is_created_in_db(): void
    {
        $pendingData = [
            'name' => 'En Ali bin Abu',
            'email' => 'verified_owner@example.com',
            'password' => Hash::make('Password123!'),
            'role' => 'landlord',
            'gender' => 'male',
            'phone_number' => '0123456789',
            'verification_code' => '543210',
            'verification_code_expires_at' => now()->addMinutes(15)->toIso8601String(),
        ];

        // Ensure database does NOT have user yet
        $this->assertDatabaseMissing('users', ['email' => 'verified_owner@example.com']);

        $response = $this->withSession(['pending_landlord_registration' => $pendingData])
            ->post(route('otp.verify'), [
                'code' => '543210',
            ]);

        // Now user MUST exist in database and be verified
        $this->assertDatabaseHas('users', [
            'email' => 'verified_owner@example.com',
            'role' => 'landlord',
            'phone_number' => '0123456789',
        ]);

        $user = User::where('email', 'verified_owner@example.com')->first();
        $this->assertNotNull($user->email_verified_at);
        $this->assertNull($user->verification_code);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('landlord.dashboard'));
    }

    public function test_abandoned_registration_allows_registering_again_without_unique_email_error(): void
    {
        Notification::fake();

        // First attempt (not verified, abandoned)
        $this->post('/register', [
            'name' => 'Ikmal Russli',
            'email' => 'ikmal1020304050@gmail.com',
            'phone_number' => '0194374069',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $this->assertDatabaseMissing('users', ['email' => 'ikmal1020304050@gmail.com']);

        // User goes back and registers again with the same email
        $response = $this->post('/register', [
            'name' => 'Ikmal Russli',
            'email' => 'ikmal1020304050@gmail.com',
            'phone_number' => '0194374069',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        // Must succeed and NOT fail with 'This email address is already registered in our system.'
        $response->assertSessionDoesntHaveErrors(['email']);
        $response->assertRedirect(route('otp.verify.form'));
    }

    public function test_invalid_otp_is_rejected_and_user_is_not_created(): void
    {
        $pendingData = [
            'name' => 'Test Landlord',
            'email' => 'test_owner@example.com',
            'password' => Hash::make('Password123!'),
            'role' => 'landlord',
            'gender' => 'male',
            'phone_number' => '0123456789',
            'verification_code' => '123456',
            'verification_code_expires_at' => now()->addMinutes(15)->toIso8601String(),
        ];

        $response = $this->withSession(['pending_landlord_registration' => $pendingData])
            ->post(route('otp.verify'), [
                'code' => '000000',
            ]);

        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'test_owner@example.com']);
        $response->assertSessionHas('error');
    }

    public function test_password_without_uppercase_number_symbol_is_rejected(): void
    {
        $response = $this->post('/register', [
            'name' => 'En Ali bin Abu',
            'email' => 'weak_password@example.com',
            'phone_number' => '0123456789',
            'password' => 'simplepassword',
            'password_confirmation' => 'simplepassword',
        ]);

        $response->assertSessionHasErrors(['password']);
        $this->assertDatabaseMissing('users', ['email' => 'weak_password@example.com']);
    }

    public function test_change_verification_email_screen_can_be_rendered(): void
    {
        $pendingData = [
            'name' => 'Mistyped Owner',
            'email' => 'mistyped@example.com',
            'password' => Hash::make('Password123!'),
            'role' => 'landlord',
            'gender' => 'male',
            'phone_number' => '0198887776',
            'verification_code' => '112233',
            'verification_code_expires_at' => now()->addMinutes(15)->toIso8601String(),
        ];

        $response = $this->withSession(['pending_landlord_registration' => $pendingData])
            ->get(route('otp.change_email.form'));

        $response->assertStatus(200);
        $response->assertSee('Update Email Address');
        $response->assertSee('Mistyped Owner');
        $response->assertSee('0198887776');
    }

    public function test_pending_landlord_can_update_email_and_receive_new_otp(): void
    {
        Notification::fake();

        $pendingData = [
            'name' => 'En Abu',
            'email' => 'old_mistyped@example.com',
            'password' => Hash::make('Password123!'),
            'role' => 'landlord',
            'gender' => 'male',
            'phone_number' => '0198887776',
            'verification_code' => '111111',
            'verification_code_expires_at' => now()->addMinutes(15)->toIso8601String(),
        ];

        $response = $this->withSession(['pending_landlord_registration' => $pendingData])
            ->post(route('otp.change_email.save'), [
                'current_email' => 'old_mistyped@example.com',
                'email' => 'corrected_real@example.com',
            ]);

        $response->assertRedirect(route('otp.verify.form'));
        $this->assertEquals('corrected_real@example.com', session('pending_verification_email'));

        $updatedPending = session('pending_landlord_registration');
        $this->assertEquals('corrected_real@example.com', $updatedPending['email']);
        $this->assertNotEquals('111111', $updatedPending['verification_code']);
        $this->assertEquals(6, strlen($updatedPending['verification_code']));

        Notification::assertSentOnDemand(LandlordVerificationOtpNotification::class, function ($notification, $channels, $notifiable) {
            return $notifiable->routes['mail'] === 'corrected_real@example.com';
        });
    }

    public function test_landlord_otp_notification_mail_content(): void
    {
        $user = (object)['name' => 'Dr Ahmad', 'email' => 'ahmad@example.com'];
        $notification = new LandlordVerificationOtpNotification('789012', 'Dr Ahmad');

        $mail = $notification->toMail($user);
        $this->assertEquals('emails.landlord-otp', $mail->view);
        $this->assertStringContainsString('789012', $mail->subject);
        $this->assertEquals('789012', $mail->viewData['code']);
    }
}
