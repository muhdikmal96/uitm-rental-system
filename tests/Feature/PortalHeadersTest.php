<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Property;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalHeadersTest extends TestCase
{
    use RefreshDatabase;

    private function createStudent(): User
    {
        return User::factory()->create([
            'role' => 'student',
            'gender' => 'male',
            'email_verified_at' => now(),
            'identity_verified_at' => now(),
        ]);
    }

    private function createLandlord(): User
    {
        return User::factory()->create([
            'role' => 'landlord',
            'email_verified_at' => now(),
            'identity_verified_at' => now(),
        ]);
    }

    private function createAdmin(): User
    {
        return User::factory()->create([
            'role' => 'admin',
            'email_verified_at' => now(),
            'identity_verified_at' => now(),
        ]);
    }

    public function test_student_directory_has_standardized_header_without_subtitle(): void
    {
        $student = $this->createStudent();

        $response = $this->actingAs($student)->get('/directory');

        $response->assertStatus(200);
        $response->assertSee('Verified House Rental Directory');
        $response->assertSee('Student Accommodation Finder');
        // Assert no subtitles
        $response->assertDontSee('Explore verified off-campus accommodations');
        $response->assertDontSee('[MISSING SUBTITLE');
    }

    public function test_student_housemates_has_standardized_header_without_subtitle(): void
    {
        $student = $this->createStudent();

        $response = $this->actingAs($student)->get('/housemates');

        $response->assertStatus(200);
        // Assert no subtitles
        $response->assertDontSee('Connect with fellow UiTM students looking for housemates');
    }

    public function test_student_my_accommodation_has_standardized_header_without_subtitle(): void
    {
        $student = $this->createStudent();

        $response = $this->actingAs($student)->get('/my-accommodation');

        $response->assertStatus(200);
        $response->assertSee('My Accommodation Dashboard');
        $response->assertSee('Student Tenancy Portal');
        // Assert no subtitles
        $response->assertDontSee('View your assigned room, monthly rent calculation breakdown');
    }

    public function test_landlord_properties_has_standardized_header_without_subtitle(): void
    {
        $landlord = $this->createLandlord();

        $response = $this->actingAs($landlord)->get('/landlord/properties');

        $response->assertStatus(200);
        $response->assertSee('My Listed Rental Properties');
        $response->assertSee('Landlord Management Portal');
        // Assert no subtitles
        $response->assertDontSee('Track ownership verification status, manage student rooms');
    }

    public function test_profile_edit_has_standardized_header(): void
    {
        $student = $this->createStudent();

        $response = $this->actingAs($student)->get('/profile');

        $response->assertStatus(200);
        $response->assertSee('bg-gradient-to-r from-purple-950 via-purple-900 to-indigo-950', false);
    }

    public function test_admin_dashboard_has_standardized_header_without_subtitle(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->get('/admin/dashboard');

        $response->assertStatus(200);
        $response->assertSee('UPNR Management Portal');
        // Assert no subtitles
        $response->assertDontSee('UiTM Cawangan Melaka Kampus Jasin Accommodation Verification & Governance Overview');
    }

    public function test_admin_pending_properties_has_standardized_header(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->get(route('admin.properties'));

        $response->assertStatus(200);
        $response->assertSee('UPNR Accommodation Verification Portal');
    }

    public function test_admin_all_properties_has_standardized_header(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->get(route('admin.properties.all'));

        $response->assertStatus(200);
        $response->assertSee('All Accommodation Properties');
    }

    public function test_admin_landlords_has_standardized_header(): void
    {
        $admin = $this->createAdmin();

        $response = $this->actingAs($admin)->get(route('admin.landlords'));

        $response->assertStatus(200);
        $response->assertSee('Registered Landlords Directory');
    }
}
