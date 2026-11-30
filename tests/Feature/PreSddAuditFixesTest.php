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
use Tests\TestCase;

class PreSddAuditFixesTest extends TestCase
{
    use RefreshDatabase;

    public function test_application_to_occupied_private_room_is_rejected_without_creating_row(): void
    {
        $landlord = User::factory()->create(['role' => 'landlord', 'status' => 'active']);
        $occupant = User::factory()->create(['role' => 'student', 'gender' => 'Male', 'status' => 'active']);
        $applicant = User::factory()->create(['role' => 'student', 'gender' => 'Male', 'status' => 'active']);

        $property = Property::create([
            'user_id' => $landlord->id,
            'title' => 'Taman Seri Mendapat House',
            'address' => 'Jalan Mendapat 1',
            'monthly_rent' => 900,
            'room_count' => 1,
            'distance_km' => 1.5,
            'furnishing' => 'Fully Furnished',
            'gender_preference' => 'Male Only',
            'status' => 'verified',
        ]);

        $privateRoom = PropertyRoom::create([
            'property_id' => $property->id,
            'room_name' => 'Private Room 1',
            'capacity' => 2,
            'is_private' => true,
        ]);

        RoomTenant::create([
            'property_room_id' => $privateRoom->id,
            'user_id' => $occupant->id,
            'share_count' => 2,
            'status' => 'active',
        ]);

        $response = $this->actingAs($applicant)->post(route('rental.applications.store'), [
            'room_id' => $privateRoom->id,
            'check_in_date' => now()->addDays(5)->toDateString(),
            'term_months' => 6,
            'is_private' => false,
        ]);

        $response->assertSessionHas('error', 'Selected private room is already occupied.');
        $this->assertDatabaseCount('rental_applications', 0);
    }

    public function test_private_application_to_occupied_shared_room_is_rejected_while_shared_application_succeeds(): void
    {
        $landlord = User::factory()->create(['role' => 'landlord', 'status' => 'active']);
        $occupant = User::factory()->create(['role' => 'student', 'gender' => 'Male', 'status' => 'active']);
        $applicant = User::factory()->create(['role' => 'student', 'gender' => 'Male', 'status' => 'active']);

        $property = Property::create([
            'user_id' => $landlord->id,
            'title' => 'Taman Maju House',
            'address' => 'Jalan Maju 2',
            'monthly_rent' => 800,
            'room_count' => 1,
            'distance_km' => 2.0,
            'furnishing' => 'Fully Furnished',
            'gender_preference' => 'Male Only',
            'status' => 'verified',
        ]);

        $sharedRoom = PropertyRoom::create([
            'property_id' => $property->id,
            'room_name' => 'Shared Room 1',
            'capacity' => 2,
            'is_private' => false,
        ]);

        RoomTenant::create([
            'property_room_id' => $sharedRoom->id,
            'user_id' => $occupant->id,
            'share_count' => 1,
            'status' => 'active',
        ]);

        // Private request on occupied shared room must be rejected with zero rows created
        $rejected = $this->actingAs($applicant)->post(route('rental.applications.store'), [
            'room_id' => $sharedRoom->id,
            'check_in_date' => now()->addDays(5)->toDateString(),
            'term_months' => 6,
            'is_private' => true,
        ]);

        $rejected->assertSessionHas('error', 'Cannot apply for a private room because this room already has active occupants.');
        $this->assertSame(0, RentalApplication::count());

        // Valid shared-room application must succeed
        $accepted = $this->actingAs($applicant)->post(route('rental.applications.store'), [
            'room_id' => $sharedRoom->id,
            'check_in_date' => now()->addDays(5)->toDateString(),
            'term_months' => 6,
            'is_private' => false,
        ]);

        $accepted->assertSessionHas('success');
        $this->assertSame(1, RentalApplication::count());
    }

    public function test_chat_rejects_empty_status_recipient_and_oversized_inquiry_without_persisting_messages(): void
    {
        $sender = User::factory()->create(['role' => 'student', 'gender' => 'Male', 'status' => 'active']);
        $emptyStatusRecipient = User::factory()->create(['role' => 'landlord', 'status' => '']);

        $convWithEmptyStatus = Conversation::create([
            'sender_id' => $sender->id,
            'receiver_id' => $emptyStatusRecipient->id,
        ]);

        $this->assertSame('', (string) $emptyStatusRecipient->fresh()->status);

        $respEmpty = $this->actingAs($sender)->post(route('chat.send', $convWithEmptyStatus->id), [
            'inquiry_context' => '[Property Rental Inquiry] House A',
            'body' => 'Hello, is this room available?',
        ]);

        $respEmpty->assertStatus(302);
        $respEmpty->assertSessionHasErrors('body');
        $this->assertSame(0, Message::where('conversation_id', $convWithEmptyStatus->id)->count());

        // Active recipient with oversized inquiry_context (>2000 chars) must also reject both messages
        $activeRecipient = User::factory()->create(['role' => 'landlord', 'status' => 'active']);
        $convActive = Conversation::create([
            'sender_id' => $sender->id,
            'receiver_id' => $activeRecipient->id,
        ]);

        $respOversized = $this->actingAs($sender)->post(route('chat.send', $convActive->id), [
            'inquiry_context' => str_repeat('a', 2001),
            'body' => 'Valid message body',
        ]);

        $respOversized->assertSessionHasErrors('inquiry_context');
        $this->assertSame(0, Message::where('conversation_id', $convActive->id)->count());

        // Valid inquiry_context + body <= 2000 chars succeeds
        $respValid = $this->actingAs($sender)->post(route('chat.send', $convActive->id), [
            'inquiry_context' => '[Property Rental Inquiry] House A',
            'body' => str_repeat('b', 1500),
        ]);

        $respValid->assertSessionHasNoErrors();
        $this->assertSame(2, Message::where('conversation_id', $convActive->id)->count());
    }
}
