<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\PropertyRoom;
use App\Models\RoomTenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GenderLockingTest extends TestCase
{
    use RefreshDatabase;

    public function test_gender_scoping_hides_opposite_gender_listings(): void
    {
        $landlord = User::factory()->create(['role' => 'landlord', 'email' => 'landlord@example.com']);

        $maleHouse = Property::create([
            'user_id' => $landlord->id,
            'title' => 'Male Hostel',
            'address' => 'Jasin',
            'monthly_rent' => 600,
            'distance_km' => 1.5,
            'room_count' => 3,
            'gender_preference' => 'Male Only',
            'furnishing' => 'Fully Furnished',
            'verification_document' => 'doc.pdf',
            'status' => 'verified',
        ]);

        $femaleHouse = Property::create([
            'user_id' => $landlord->id,
            'title' => 'Female Hostel',
            'address' => 'Jasin',
            'monthly_rent' => 650,
            'distance_km' => 1.2,
            'room_count' => 3,
            'gender_preference' => 'Female Only',
            'furnishing' => 'Fully Furnished',
            'verification_document' => 'doc.pdf',
            'status' => 'verified',
        ]);

        $maleStudent = User::factory()->create([
            'role' => 'student',
            'gender' => 'Male',
            'email' => '2025111111@student.uitm.edu.my',
        ]);

        $response = $this->actingAs($maleStudent)->get(route('student.directory'));
        $response->assertStatus(200);

        $properties = $response->viewData('properties');
        $titles = $properties->pluck('title')->toArray();

        $this->assertContains('Male Hostel', $titles);
        $this->assertNotContains('Female Hostel', $titles);
    }

    public function test_dynamic_resident_locking_locks_mixed_house_to_occupant_gender(): void
    {
        $landlord = User::factory()->create(['role' => 'landlord', 'email' => 'landlord@example.com']);

        // Mixed house initially vacant
        $mixedHouse = Property::create([
            'user_id' => $landlord->id,
            'title' => 'Taman Seri Mixed House',
            'address' => 'Jasin',
            'monthly_rent' => 700,
            'distance_km' => 2.0,
            'room_count' => 2,
            'gender_preference' => 'Any / Mixed',
            'furnishing' => 'Fully Furnished',
            'verification_document' => 'doc.pdf',
            'status' => 'verified',
        ]);

        $room = PropertyRoom::create([
            'property_id' => $mixedHouse->id,
            'room_name' => 'Room 1',
            'capacity' => 2,
            'is_private' => false,
        ]);

        // Place an active Female student occupant into the house
        $femaleOccupant = User::factory()->create([
            'name' => 'Siti Nurhaliza Binti Tarudin',
            'role' => 'student',
            'gender' => 'Female',
            'email' => '2025888888@student.uitm.edu.my',
        ]);

        RoomTenant::create([
            'property_room_id' => $room->id,
            'user_id' => $femaleOccupant->id,
            'share_count' => 1,
        ]);

        // Now a male student browses directory
        $maleStudent = User::factory()->create([
            'name' => 'Muhammad Ali Bin Abu',
            'role' => 'student',
            'gender' => 'Male',
            'email' => '2025999999@student.uitm.edu.my',
        ]);

        $response = $this->actingAs($maleStudent)->get(route('student.directory'));
        $response->assertStatus(200);

        $properties = $response->viewData('properties');
        $titles = $properties->pluck('title')->toArray();

        // The mixed house is dynamically locked to female occupants, so male student CANNOT see it!
        $this->assertNotContains('Taman Seri Mixed House', $titles);

        // However, a female student CAN see it!
        $otherFemaleStudent = User::factory()->create([
            'name' => 'Aisyah Binti Razak',
            'role' => 'student',
            'gender' => 'Female',
            'email' => '2025777777@student.uitm.edu.my',
        ]);

        $responseFemale = $this->actingAs($otherFemaleStudent)->get(route('student.directory'));
        $responseFemale->assertStatus(200);

        $propertiesFemale = $responseFemale->viewData('properties');
        $titlesFemale = $propertiesFemale->pluck('title')->toArray();

        $this->assertContains('Taman Seri Mixed House', $titlesFemale);
    }

    public function test_landlord_cannot_change_gender_preference_while_active_tenants_exist(): void
    {
        $landlord = User::factory()->create(['role' => 'landlord', 'email' => 'landlord-lock@example.com']);

        $property = Property::create([
            'user_id' => $landlord->id,
            'title' => 'Taman Jasin Active Tenant House',
            'address' => 'Jasin',
            'monthly_rent' => 900,
            'distance_km' => 2.5,
            'room_count' => 3,
            'gender_preference' => 'Any / Mixed',
            'furnishing' => 'Fully Furnished',
            'verification_document' => 'doc.pdf',
            'status' => 'verified',
        ]);

        $room = PropertyRoom::create([
            'property_id' => $property->id,
            'room_name' => 'Room 1',
            'capacity' => 2,
            'is_private' => false,
        ]);

        $maleOccupant = User::factory()->create([
            'name' => 'Ahmad Faiz Bin Ismail',
            'role' => 'student',
            'gender' => 'Male',
            'email' => '2025666666@student.uitm.edu.my',
        ]);

        RoomTenant::create([
            'property_room_id' => $room->id,
            'user_id' => $maleOccupant->id,
            'share_count' => 1,
        ]);

        $response = $this->actingAs($landlord)->put(route('landlord.properties.update', $property->id), [
            'title' => 'Taman Jasin Active Tenant House',
            'address' => 'Jasin',
            'allowed_tenancy_durations' => [6],
            'bank_name' => 'Test Bank',
            'bank_account_number' => '123456789',
            'bank_account_holder' => 'Test Owner',
            'monthly_rent' => 900,
            'distance_km' => 2.5,
            'room_count' => 3,
            'gender_preference' => 'Female Only',
            'furnishing' => 'Fully Furnished',
        ]);

        $response->assertSessionHasErrors('gender_preference');
        $this->assertSame('Any / Mixed', $property->fresh()->gender_preference);
    }
}
