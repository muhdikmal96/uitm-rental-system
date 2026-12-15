<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Laravel\Socialite\Facades\Socialite;
use Tests\TestCase;

class WebR9ATest extends TestCase
{
    use RefreshDatabase;

    public function test_recovery_and_change_eligibility(): void
    {
        Notification::fake();
        $message = 'If your account is eligible, we will email you a password reset link.';
        $this->post('/forgot-password', ['email' => 'unknown@example.com'])->assertSessionHas('status', $message);
        foreach (['student', 'landlord', 'admin'] as $role) {
            foreach ([false, true] as $local) {
                $this->travel(2)->minutes();
                $user = User::factory()->create([
                    'role' => $role, 'gender' => 'Male', 'google_id' => fake()->uuid(),
                    'password' => $local ? 'password' : null,
                ]);
                $eligible = $local && $role !== 'student';
                $data = ['email' => $user->email, 'password' => 'Replacement123!', 'password_confirmation' => 'Replacement123!'];
                $this->post('/forgot-password', ['email' => $user->email])->assertSessionHas('status', $message);
                $data['token'] = Password::createToken($user);
                if ($eligible) {
                    Notification::assertSentTo($user, ResetPassword::class);
                    $this->post('/reset-password', array_replace($data, ['token' => 'wrong']))->assertSessionHasErrors('email');
                    $this->travel(2)->hours();
                    $this->post('/reset-password', $data)->assertSessionHasErrors('email');
                    $data['token'] = Password::createToken($user);
                    $this->post('/reset-password', array_replace($data, ['password_confirmation' => 'wrong']))->assertSessionHasErrors('password');
                    $this->post('/reset-password', $data)->assertRedirect(route('login'));
                    $this->post('/reset-password', $data)->assertSessionHasErrors('email');
                    $this->assertTrue(Hash::check($data['password'], $user->refresh()->password));
                } else {
                    Notification::assertNotSentTo($user, ResetPassword::class);
                    $this->post('/reset-password', $data)->assertSessionHasErrors('email');
                    $this->assertSame($user->password, $user->fresh()->password);
                }
                $profile = $this->actingAs($user)->get('/profile')->assertOk();
                $change = ['current_password' => $data['password'], 'password' => 'Updated123!', 'password_confirmation' => 'Updated123!'];
                if ($eligible) {
                    $profile->assertSee('update_password_current_password');
                    $this->put('/password', array_replace($change, ['password_confirmation' => 'wrong']))
                        ->assertSessionHasErrorsIn('updatePassword', 'password');
                    $this->put('/password', $change)->assertSessionHas('status', 'password-updated');
                    $this->assertTrue(Hash::check($change['password'], $user->fresh()->password));
                } else {
                    $profile->assertDontSee('update_password_current_password');
                    $this->put('/password', $change)->assertForbidden();
                }
                auth()->logout();
            }
        }
    }

    public function test_google_initial_picture_and_custom_picture_survive_linked_login(): void
    {
        $user = User::factory()->create(['role' => 'landlord', 'avatar' => null]);
        $google = (new \Laravel\Socialite\Two\User)->setRaw(['email_verified' => true])
            ->map(['email' => $user->email, 'id' => '123', 'name' => 'Owner', 'avatar' => 'https://example.org/google.jpg']);
        Socialite::shouldReceive('driver->user')->twice()->andReturn($google);
        $this->get(route('auth.google.callback'))->assertRedirect();
        $this->assertSame($google->avatar, $user->refresh()->avatar);
        $user->update(['avatar' => '/storage/avatars/custom.png']);
        auth()->logout();
        $this->get(route('auth.google.callback'))->assertRedirect();
        $this->assertAuthenticatedAs($user);
        $this->assertSame('/storage/avatars/custom.png', $user->refresh()->avatar);
        $this->assertTrue($user->canManageLocalPassword());
    }
}
