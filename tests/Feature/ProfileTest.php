<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response->assertOk();
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('TEST USER', $user->name);
        $this->assertSame('test@example.com', $user->email);
        $this->assertNull($user->email_verified_at);
    }

    public function test_user_can_update_phone_number_in_profile(): void
    {
        $user = User::factory()->create([
            'phone_number' => '0123456789',
        ]);

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => $user->name,
                'email' => $user->email,
                'phone_number' => '+60194374069',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();
        $this->assertSame('+60194374069', $user->phone_number);
    }

    public function test_email_verification_status_is_unchanged_when_the_email_address_is_unchanged(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => $user->email,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    public function test_phone_number_digit_boundaries_are_enforced(): void
    {
        $user = User::factory()->create();

        // 7 digits -> rejected
        $this->actingAs($user)
            ->patch('/profile', ['name' => 'Test User', 'email' => $user->email, 'phone_number' => '0123456'])
            ->assertSessionHasErrors('phone_number');

        // 16 digits -> rejected
        $this->actingAs($user)
            ->patch('/profile', ['name' => 'Test User', 'email' => $user->email, 'phone_number' => '1234567890123456'])
            ->assertSessionHasErrors('phone_number');

        // Separators without enough digits -> rejected
        $this->actingAs($user)
            ->patch('/profile', ['name' => 'Test User', 'email' => $user->email, 'phone_number' => '1-------'])
            ->assertSessionHasErrors('phone_number');

        // 8 digits -> accepted
        $this->actingAs($user)
            ->patch('/profile', ['name' => 'Test User', 'email' => $user->email, 'phone_number' => '012-34567'])
            ->assertSessionHasNoErrors();

        // 15 digits with + and separators -> accepted
        $this->actingAs($user)
            ->patch('/profile', ['name' => 'Test User', 'email' => $user->email, 'phone_number' => '+60 12345-67890123'])
            ->assertSessionHasNoErrors();
    }

    public function test_self_service_account_deletion_is_unavailable(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->delete('/profile', [
                'password' => 'password',
            ]);

        // Method Not Allowed as self-service deletion endpoint has been removed to preserve institutional audit integrity
        $response->assertStatus(405);
        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh());
    }

    public function test_profile_page_does_not_render_delete_account_form(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response->assertOk();
        $response->assertDontSee('Delete Account');
        $response->assertDontSee('delete-user-form');
    }

    public function test_user_can_upload_and_update_avatar(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');

        $user = User::factory()->create();
        // 1x1 valid PNG image bytes (does not require GD library)
        $pngBase64 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';
        $file = \Illuminate\Http\UploadedFile::fake()->createWithContent('avatar.png', base64_decode($pngBase64));

        $response = $this
            ->actingAs($user)
            ->postJson(route('profile.avatar.update'), [
                'avatar' => $file,
            ]);

        $response->assertOk()
            ->assertJson([
                'success' => true,
                'message' => 'Profile picture updated successfully.',
            ]);

        $user->refresh();
        $this->assertNotNull($user->avatar);
        $this->assertStringContainsString('storage/avatars/', $user->avatar);
    }

    public function test_profile_update_saves_avatar_only_when_submitted(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');

        $user = User::factory()->create([
            'avatar' => 'https://example.com/original-avatar.png',
        ]);

        // Submitting without an avatar preserves the existing avatar
        $this->actingAs($user)
            ->patch('/profile', [
                'name' => $user->name,
                'email' => $user->email,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertSame('https://example.com/original-avatar.png', $user->fresh()->avatar);

        // Submitting with a new avatar stores and updates it
        $pngBase64 = 'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==';
        $file = \Illuminate\Http\UploadedFile::fake()->createWithContent('new-avatar.png', base64_decode($pngBase64));

        $this->actingAs($user)
            ->patch('/profile', [
                'name' => $user->name,
                'email' => $user->email,
                'avatar' => $file,
            ])
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();
        $this->assertNotNull($user->avatar);
        $this->assertStringContainsString('storage/avatars/', $user->avatar);
    }

    public function test_profile_update_rejects_invalid_avatar_file(): void
    {
        \Illuminate\Support\Facades\Storage::fake('public');

        $user = User::factory()->create([
            'avatar' => 'https://example.com/original-avatar.png',
        ]);

        $file = \Illuminate\Http\UploadedFile::fake()->create('document.pdf', 100, 'application/pdf');

        $this->actingAs($user)
            ->patch('/profile', [
                'name' => $user->name,
                'email' => $user->email,
                'avatar' => $file,
            ])
            ->assertSessionHasErrors('avatar');

        $this->assertSame('https://example.com/original-avatar.png', $user->fresh()->avatar);
    }
}
