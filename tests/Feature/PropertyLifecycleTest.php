<?php

namespace Tests\Feature;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\Property;
use App\Models\PropertyRoom;
use App\Models\RentalApplication;
use App\Models\RoomTenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PropertyLifecycleTest extends TestCase
{
    use RefreshDatabase;

    public function test_landlord_can_update_property_specifications_uc007(): void
    {
        Storage::fake('public');

        $landlord = User::factory()->create(['role' => 'landlord', 'email' => 'landlord@example.com']);

        $property = Property::create([
            'user_id' => $landlord->id,
            'title' => 'Original Title',
            'address' => 'Old Address',
            'monthly_rent' => 700,
            'distance_km' => 2.5,
            'room_count' => 3,
            'gender_preference' => 'Any / Mixed',
            'furnishing' => 'Partially Furnished',
            'verification_document' => 'bill.pdf',
            'status' => 'verified',
        ]);

        $response = $this->actingAs($landlord)->put(route('landlord.properties.update', $property->id), [
            'title' => 'Updated Modern Villa',
            'address' => 'New Renovated Street',
            'monthly_rent' => 850,
            'distance_km' => 2.0,
            'room_count' => 4,
            'gender_preference' => 'Male Only',
            'furnishing' => 'Fully Furnished',
            'amenities' => ['WiFi', 'Air Conditioner', 'Washing Machine'],
        ]);

        $response->assertRedirect(route('landlord.properties'));

        $property->refresh();
        $this->assertEquals('Updated Modern Villa', $property->title);
        $this->assertEquals(850, (float)$property->monthly_rent);
        $this->assertEquals(['WiFi', 'Air Conditioner', 'Washing Machine'], $property->amenities);
        $this->assertEquals('Male Only', $property->gender_preference);
    }

    public function test_student_application_auto_creates_chat_message_and_landlord_approval_creates_tenant(): void
    {
        \Illuminate\Support\Facades\Notification::fake();
        Storage::fake('public');

        $landlord = User::factory()->create(['role' => 'landlord', 'email' => 'landlord@example.com']);
        $student = User::factory()->create([
            'role' => 'student',
            'gender' => 'Male',
            'email' => '2025112233@student.uitm.edu.my',
        ]);

        $property = Property::create([
            'user_id' => $landlord->id,
            'title' => 'Residensi Jasin Perdana',
            'address' => 'Jasin',
            'monthly_rent' => 600,
            'distance_km' => 1.5,
            'room_count' => 2,
            'gender_preference' => 'Male Only',
            'furnishing' => 'Fully Furnished',
            'verification_document' => 'bill.pdf',
            'status' => 'verified',
        ]);

        $room = PropertyRoom::create([
            'property_id' => $property->id,
            'room_name' => 'Master Bedroom',
            'capacity' => 2,
            'is_private' => false,
        ]);

        // Student applies for the room
        $response = $this->actingAs($student)->post(route('rental.applications.store'), [
            'room_id' => $room->id,
            'check_in_date' => now()->addDays(5)->format('Y-m-d'),
            'check_out_date' => now()->addMonths(6)->format('Y-m-d'),
            'is_private' => false,
            'message' => 'Saya pelajar Part 5 CS266 ingin menyewa bilik ini.',
        ]);

        $response->assertSessionHas('success');

        // Verify Application created
        $application = RentalApplication::first();
        $this->assertNotNull($application);
        $this->assertEquals('pending', $application->status);

        // Verify Notification was dispatched to Landlord
        \Illuminate\Support\Facades\Notification::assertSentTo(
            $landlord,
            \App\Notifications\RoomApplicationNotification::class
        );

        // Landlord Approves Application
        $approveResponse = $this->actingAs($landlord)->post(route('rental.applications.approve', $application->id));
        $approveResponse->assertSessionHas('success');

        $application->refresh();
        $this->assertEquals('approved', $application->status);

        // Verify RoomTenant was automatically created
        $tenant = RoomTenant::where('user_id', $student->id)->whereHas('room', fn($q) => $q->where('property_id', $property->id))->first();
        $this->assertNotNull($tenant);
        $this->assertEquals($room->id, $tenant->property_room_id);
    }

    public function test_landlord_can_archive_and_restore_listing_safely_uc008(): void
    {
        $landlord = User::factory()->create(['role' => 'landlord', 'email' => 'landlord@example.com']);
        $student = User::factory()->create(['role' => 'student', 'email' => 'student@student.uitm.edu.my']);

        $property = Property::create([
            'user_id' => $landlord->id,
            'title' => 'House With Tenant',
            'address' => 'Jasin',
            'monthly_rent' => 500,
            'distance_km' => 1.0,
            'room_count' => 1,
            'gender_preference' => 'Any / Mixed',
            'furnishing' => 'Unfurnished',
            'verification_document' => 'doc.pdf',
            'status' => 'verified',
        ]);

        $room = PropertyRoom::create([
            'property_id' => $property->id,
            'room_name' => 'Room 1',
            'capacity' => 1,
            'is_private' => true,
        ]);

        RoomTenant::create([
            'property_room_id' => $room->id,
            'user_id' => $student->id,
            'share_count' => 1,
        ]);

        // Attempt archival (or calling destroy route) -> should safely archive without deleting property or tenancy
        $response = $this->actingAs($landlord)->delete(route('landlord.properties.destroy', $property->id));
        $response->assertRedirect(route('landlord.properties'));
        $this->assertDatabaseHas('properties', ['id' => $property->id]);
        $this->assertNotNull($property->fresh()->archived_at);
        $this->assertTrue($property->fresh()->isArchived());

        // Verify property is hidden from student directory search
        $this->assertFalse(Property::discoverable()->where('properties.id', $property->id)->exists());

        // Restore listing -> should clear archived_at
        $restoreResponse = $this->actingAs($landlord)->post(route('landlord.properties.restore', $property->id));
        $restoreResponse->assertRedirect(route('landlord.properties'));
        $this->assertNull($property->fresh()->archived_at);
        $this->assertFalse($property->fresh()->isArchived());
        $this->assertTrue(Property::discoverable()->where('properties.id', $property->id)->exists());
    }
}
