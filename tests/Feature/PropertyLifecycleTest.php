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
        Storage::fake(private_storage_disk());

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

        $payload = [
            'title' => 'Updated Modern Villa',
            'address' => 'New Renovated Street',
            'authorized_listing' => 1,
            'verification_document' => \Illuminate\Http\UploadedFile::fake()->create('bill.pdf', 100, 'application/pdf'),
            'allowed_tenancy_durations' => [6],
            'bank_name' => 'Test Bank',
            'bank_account_number' => '123456789',
            'bank_account_holder' => 'Test Owner',
            'monthly_rent' => 850,
            'distance_km' => 2.0,
            'room_count' => 4,
            'gender_preference' => 'Male Only',
            'furnishing' => 'Fully Furnished',
            'amenities' => ['WiFi', 'Air Conditioner', 'Washing Machine'],
        ];
        $url = route('landlord.properties.update', $property);
        $oldToken = $property->reviewToken();
        $this->actingAs($landlord)->put($url, array_diff_key($payload, ['verification_document' => true]))
            ->assertSessionHasErrors('verification_document');
        $this->assertSame('Old Address', $property->refresh()->address);
        $response = $this->put($url, $payload);

        $response->assertRedirect(route('landlord.properties'));

        $property->refresh();
        $this->assertSame('pending', $property->status);
        $this->assertFalse(Property::discoverable()->whereKey($property)->exists());
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->post(route('admin.properties.approve', $property), ['review_token' => $oldToken])->assertStatus(409);
        $this->get(route('admin.properties'))->assertOk()->assertSee($property->reviewToken());
        $this->assertEquals('Updated Modern Villa', $property->title);
        $this->assertEquals(850, (float)$property->monthly_rent);
        $this->assertEquals(['WiFi', 'Air Conditioner', 'Washing Machine'], $property->amenities);
        $this->assertEquals('Male Only', $property->gender_preference);
    }

    public function test_student_application_auto_creates_chat_message_and_landlord_approval_creates_tenant(): void
    {
        \Illuminate\Support\Facades\Notification::fake();
        Storage::fake('public');
        Storage::fake(private_storage_disk());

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

        // A direct approval must not bypass acceptance.
        $approveResponse = $this->actingAs($landlord)->post(route('rental.applications.approve', $application->id));
        $approveResponse->assertSessionHas('error');
        $this->assertDatabaseCount('room_tenants', 0);
        $this->actingAs($landlord)->post(route('rental.applications.offer', $application), [
            'deposit_amount' => 0,
        ])->assertSessionHas('success');
        $this->actingAs($student)->post(route('rental.applications.sign', $application), [
            'consent_agreed' => 1, 'offer_version' => 1,
        ])->assertSessionHas('success');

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
