<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GoogleAuthOnboardingTest extends TestCase
{
    use RefreshDatabase;

    public function test_landlord_with_missing_phone_is_shown_onboarding_form(): void
    {
        $landlord = User::factory()->create([
            'role' => 'landlord',
            'email' => 'google_landlord@example.com',
            'phone_number' => null,
        ]);

        $response = $this->actingAs($landlord)->get(route('landlord.onboarding'));
        $response->assertStatus(200);
        $response->assertSee('Complete Landlord Profile');
    }

    public function test_landlord_can_submit_ic_name_and_phone_number_in_onboarding(): void
    {
        $landlord = User::factory()->create([
            'name' => 'Ikmal Google',
            'role' => 'landlord',
            'email' => 'ikmal@example.com',
            'phone_number' => null,
        ]);

        $response = $this->actingAs($landlord)->post(route('landlord.onboarding.save'), [
            'name' => 'MUHAMMAD IKMAL BIN RUSSLI',
            'phone_number' => '012-9876543',
        ]);

        $response->assertRedirect(route('landlord.dashboard'));

        $landlord->refresh();
        $this->assertEquals('MUHAMMAD IKMAL BIN RUSSLI', $landlord->name);
        $this->assertEquals('012-9876543', $landlord->phone_number);
    }
}
