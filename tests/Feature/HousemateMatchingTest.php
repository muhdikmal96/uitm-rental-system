<?php

namespace Tests\Feature;

use App\Models\LifestyleProfile;
use App\Models\Property;
use App\Models\PropertyRoom;
use App\Models\RoomTenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HousemateMatchingTest extends TestCase
{
    use RefreshDatabase;

    public function test_same_gender_isolation_policy_in_matching(): void
    {
        // 1. Male student
        $maleStudent = User::factory()->create([
            'role' => 'student',
            'gender' => 'Male',
            'email' => '2025111111@student.uitm.edu.my',
        ]);
        LifestyleProfile::create([
            'user_id' => $maleStudent->id,
            'gender' => 'male',
            'course_code' => 'CS266',
            'part_number' => 5,
            'roommates_needed' => 1,
            'target_unit' => 'Taman Seri Jasin',
            'sleeping_routine' => 'early_bird',
            'cleanliness_level' => 'strict',
            'smoking_vaping' => 'strictly_no',
            'guest_policy' => 'same_gender',
            'study_environment' => 'silent',
            'transport_mode' => 'own_transport',
            'cooking_habit' => 'frequent',
            'ac_usage' => 'fan_minimal',
        ]);

        // 2. Another male student
        $otherMale = User::factory()->create([
            'role' => 'student',
            'gender' => 'Male',
            'email' => '2025222222@student.uitm.edu.my',
        ]);
        LifestyleProfile::create([
            'user_id' => $otherMale->id,
            'gender' => 'male',
            'course_code' => 'CS266',
            'part_number' => 5,
            'roommates_needed' => 1,
            'target_unit' => 'Taman Seri Jasin',
            'sleeping_routine' => 'early_bird',
            'cleanliness_level' => 'strict',
            'smoking_vaping' => 'strictly_no',
            'guest_policy' => 'same_gender',
            'study_environment' => 'silent',
            'transport_mode' => 'own_transport',
            'cooking_habit' => 'frequent',
            'ac_usage' => 'fan_minimal',
        ]);

        // 3. Female student
        $femaleStudent = User::factory()->create([
            'role' => 'student',
            'gender' => 'Female',
            'email' => '2025333333@student.uitm.edu.my',
        ]);
        LifestyleProfile::create([
            'user_id' => $femaleStudent->id,
            'gender' => 'female',
            'course_code' => 'CS266',
            'part_number' => 5,
            'roommates_needed' => 1,
            'target_unit' => 'Taman Seri Jasin',
            'sleeping_routine' => 'early_bird',
            'cleanliness_level' => 'strict',
            'smoking_vaping' => 'strictly_no',
            'guest_policy' => 'same_gender',
            'study_environment' => 'silent',
            'transport_mode' => 'own_transport',
            'cooking_habit' => 'frequent',
            'ac_usage' => 'fan_minimal',
        ]);

        $landlord = User::factory()->create(['role' => 'landlord']);
        $propMale = Property::create([
            'user_id' => $landlord->id,
            'title' => 'Male Unit',
            'address' => 'Jasin',
            'monthly_rent' => 500,
            'distance_km' => 1.0,
            'room_count' => 1,
            'gender_preference' => 'Male Only',
            'status' => 'verified',
        ]);
        $roomMale = PropertyRoom::create([
            'property_id' => $propMale->id,
            'room_name' => 'Room 1',
            'capacity' => 2,
            'is_private' => false,
        ]);
        RoomTenant::create([
            'property_room_id' => $roomMale->id,
            'user_id' => $otherMale->id,
            'share_count' => 1,
        ]);

        $propFemale = Property::create([
            'user_id' => $landlord->id,
            'title' => 'Female Unit',
            'address' => 'Jasin',
            'monthly_rent' => 500,
            'distance_km' => 1.0,
            'room_count' => 1,
            'gender_preference' => 'Female Only',
            'status' => 'verified',
        ]);
        $roomFemale = PropertyRoom::create([
            'property_id' => $propFemale->id,
            'room_name' => 'Room 1',
            'capacity' => 2,
            'is_private' => false,
        ]);
        RoomTenant::create([
            'property_room_id' => $roomFemale->id,
            'user_id' => $femaleStudent->id,
            'share_count' => 1,
        ]);

        // When male student views matching board
        $response = $this->actingAs($maleStudent)->get(route('housemates.index'));
        $response->assertStatus(200);

        // Male student should see other male student, NOT female student
        $candidates = $response->viewData('candidates');
        $candidateUserIds = $candidates->pluck('user_id')->toArray();

        $this->assertContains($otherMale->id, $candidateUserIds);
        $this->assertNotContains($femaleStudent->id, $candidateUserIds);
    }

    public function test_perfect_matching_yields_100_percent_compatibility_score(): void
    {
        $studentA = User::factory()->create(['role' => 'student', 'gender' => 'Male', 'email' => 'a@student.uitm.edu.my']);
        $studentB = User::factory()->create(['role' => 'student', 'gender' => 'Male', 'email' => 'b@student.uitm.edu.my']);

        $attributes = [
            'gender' => 'male',
            'course_code' => 'CS266',
            'part_number' => 4,
            'roommates_needed' => 1,
            'target_unit' => 'Jasin Bestari',
            'sleeping_routine' => 'night_owl',
            'cleanliness_level' => 'moderate',
            'smoking_vaping' => 'strictly_no',
            'guest_policy' => 'no_guests',
            'study_environment' => 'moderate',
            'transport_mode' => 'own_transport',
            'cooking_habit' => 'light_dining_out',
            'ac_usage' => 'aircond_shared',
            'weight_sleeping' => 3,
            'weight_cleanliness' => 2,
            'weight_smoking' => 3,
            'weight_study' => 2,
            'weight_ac' => 1,
            'weight_guest' => 1,
            'weight_cooking' => 1,
            'weight_transport' => 2,
        ];

        LifestyleProfile::create(array_merge($attributes, ['user_id' => $studentA->id]));
        LifestyleProfile::create(array_merge($attributes, ['user_id' => $studentB->id]));

        $landlord = User::factory()->create(['role' => 'landlord']);
        $prop = Property::create([
            'user_id' => $landlord->id,
            'title' => 'Test Unit',
            'address' => 'Jasin',
            'monthly_rent' => 500,
            'distance_km' => 1.0,
            'room_count' => 1,
            'gender_preference' => 'Male Only',
            'status' => 'verified',
        ]);
        $room = PropertyRoom::create([
            'property_id' => $prop->id,
            'room_name' => 'Room 1',
            'capacity' => 2,
            'is_private' => false,
        ]);
        RoomTenant::create([
            'property_room_id' => $room->id,
            'user_id' => $studentB->id,
            'share_count' => 1,
        ]);

        $response = $this->actingAs($studentA)->get(route('housemates.index'));
        $response->assertStatus(200);

        $candidates = $response->viewData('candidates');
        $candidateB = $candidates->firstWhere('user_id', $studentB->id);

        $this->assertNotNull($candidateB);
        $this->assertEquals(100, $candidateB->compatibility_score);
    }
}
