<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SecurityAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_protected_routes(): void
    {
        $this->get('/landlord/properties')->assertRedirect('/login');
        $this->get('/admin/dashboard')->assertRedirect('/login');
        $this->get('/chat')->assertRedirect('/login');
        $this->get('/housemates')->assertRedirect('/login');
    }

    public function test_student_cannot_access_landlord_or_admin_portals(): void
    {
        $student = User::factory()->create([
            'role' => 'student',
            'email' => '2025111222@student.uitm.edu.my',
            'gender' => 'Male',
        ]);

        $this->actingAs($student)->get('/landlord/properties')->assertStatus(403);
        $this->actingAs($student)->get('/admin/dashboard')->assertStatus(403);
        $this->actingAs($student)->get('/upnr/verification')->assertStatus(403);
    }

    public function test_landlord_cannot_access_admin_portal(): void
    {
        $landlord = User::factory()->create([
            'role' => 'landlord',
            'email' => 'owner@example.com',
        ]);

        $this->actingAs($landlord)->get('/admin/dashboard')->assertStatus(403);
        $this->actingAs($landlord)->get('/upnr/verification')->assertStatus(403);
    }

    public function test_idor_protection_landlord_cannot_modify_another_landlords_property(): void
    {
        $landlordA = User::factory()->create(['role' => 'landlord', 'email' => 'a@example.com']);
        $landlordB = User::factory()->create(['role' => 'landlord', 'email' => 'b@example.com']);

        $propertyB = Property::create([
            'user_id' => $landlordB->id,
            'title' => 'House B',
            'address' => 'Taman Seri Jasin',
            'monthly_rent' => 800,
            'distance_km' => 2.0,
            'room_count' => 3,
            'gender_preference' => 'Male Only',
            'furnishing' => 'Fully Furnished',
            'verification_document' => 'doc.pdf',
            'status' => 'verified',
        ]);

        // Landlord A attempts to auto-generate rooms on Property B
        $response = $this->actingAs($landlordA)->post(route('rooms.auto_generate', $propertyB->id));
        $response->assertStatus(403);

        // Landlord A attempts to manually add a room on Property B
        $responseRoom = $this->actingAs($landlordA)->post(route('rooms.store', $propertyB->id), [
            'room_name' => 'Hacked Room',
            'capacity' => 2,
        ]);
        $responseRoom->assertStatus(403);

        // Landlord A attempts to edit Property B (UC007)
        $this->actingAs($landlordA)->get(route('landlord.properties.edit', $propertyB->id))->assertStatus(403);

        // Landlord A attempts to delete Property B (UC008)
        $this->actingAs($landlordA)->delete(route('landlord.properties.destroy', $propertyB->id))->assertStatus(403);
    }
}
