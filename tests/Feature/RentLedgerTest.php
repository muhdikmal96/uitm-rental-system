<?php

namespace Tests\Feature;

use App\Models\MonthlyRentRecord;
use App\Models\Property;
use App\Models\PropertyRoom;
use App\Models\RoomTenant;
use App\Models\User;
use App\Notifications\RentPaymentNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RentLedgerTest extends TestCase
{
    use RefreshDatabase;

    private User $landlord;
    private User $student;
    private Property $property;
    private PropertyRoom $room;
    private RoomTenant $tenant;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        Notification::fake();

        $this->landlord = User::factory()->create([
            'role' => 'landlord',
            'name' => 'Owner Landlord',
            'email' => 'landlord@test.com',
            'identity_verified_at' => now(),
        ]);

        $this->student = User::factory()->create([
            'role' => 'student',
            'name' => 'Muhammad Ikmal',
            'email' => 'ikmal@student.uitm.edu.my',
            'gender' => 'Male',
        ]);

        $this->property = Property::create([
            'user_id' => $this->landlord->id,
            'title' => 'Taman Seri Jasin House',
            'address' => 'Jasin, Melaka',
            'monthly_rent' => 600.00,
            'distance_km' => 2.5,
            'room_count' => 3,
            'status' => 'verified',
            'gender_preference' => 'Male Only',
            'furnishing' => 'Fully Furnished',
            'verification_document' => 'docs/utility.pdf',
        ]);

        $this->room = PropertyRoom::create([
            'property_id' => $this->property->id,
            'room_name' => 'Master Bedroom',
            'capacity' => 2,
            'is_private' => false,
        ]);

        $this->tenant = RoomTenant::create([
            'property_room_id' => $this->room->id,
            'user_id' => $this->student->id,
            'share_count' => 1,
        ]);
    }

    public function test_student_can_submit_monthly_rent_receipt_slip(): void
    {
        // Pre-generated cycle exists for the active lease
        MonthlyRentRecord::create([
            'room_tenant_id' => $this->tenant->id,
            'billing_month' => '2026-11',
            'amount' => 300.00,
            'status' => 'unpaid',
        ]);

        $slipFile = UploadedFile::fake()->create('slip_nov.pdf', 200, 'application/pdf');

        $response = $this->actingAs($this->student)->post(route('rent.ledger.submit_slip'), [
            'room_tenant_id' => $this->tenant->id,
            'billing_month' => '2026-11',
            'amount' => 300.00,
            'payment_method' => 'Online Banking / DuitNow Transfer',
            'receipt_slip' => $slipFile,
            'student_notes' => 'Maybank Ref: 109283921',
        ]);

        $response->assertSessionHas('success');

        $this->assertDatabaseHas('monthly_rent_records', [
            'room_tenant_id' => $this->tenant->id,
            'billing_month' => '2026-11',
            'amount' => 300.00,
            'status' => 'pending',
            'student_notes' => 'Maybank Ref: 109283921',
        ]);

        Notification::assertSentTo($this->landlord, RentPaymentNotification::class);
    }

    public function test_landlord_can_verify_slip_and_mark_as_paid(): void
    {
        $record = MonthlyRentRecord::create([
            'room_tenant_id' => $this->tenant->id,
            'billing_month' => '2026-11',
            'amount' => 300.00,
            'status' => 'pending',
            'payment_method' => 'Online Transfer',
            'receipt_slip' => 'rent_receipts/fake.pdf',
            'submitted_at' => now(),
        ]);

        $response = $this->actingAs($this->landlord)->post(route('rent.ledger.verify', $record->id), [
            'landlord_notes' => 'Confirmed in Maybank statement.',
        ]);

        $response->assertSessionHas('success');

        $record->refresh();
        $this->assertEquals('paid', $record->status);
        $this->assertNotNull($record->verified_at);

        Notification::assertSentTo($this->student, RentPaymentNotification::class);
    }

    public function test_landlord_can_manually_mark_tenant_as_paid_without_prior_slip(): void
    {
        // Pre-generated cycle exists for the active lease
        MonthlyRentRecord::create([
            'room_tenant_id' => $this->tenant->id,
            'billing_month' => '2026-11',
            'amount' => 300.00,
            'status' => 'unpaid',
        ]);

        $response = $this->actingAs($this->landlord)->post(route('rent.ledger.manual_paid'), [
            'room_tenant_id' => $this->tenant->id,
            'billing_month' => '2026-11',
            'amount' => 300.00,
            'landlord_notes' => 'Cash handed over at house.',
        ]);

        $response->assertSessionHas('success');

        $this->assertDatabaseHas('monthly_rent_records', [
            'room_tenant_id' => $this->tenant->id,
            'billing_month' => '2026-11',
            'amount' => 300.00,
            'status' => 'paid',
        ]);

        Notification::assertSentTo($this->student, RentPaymentNotification::class);
    }

    public function test_landlord_can_revert_payment_status_to_unpaid(): void
    {
        $record = MonthlyRentRecord::create([
            'room_tenant_id' => $this->tenant->id,
            'billing_month' => '2026-11',
            'amount' => 300.00,
            'status' => 'paid',
            'verified_at' => now(),
        ]);

        $response = $this->actingAs($this->landlord)->post(route('rent.ledger.revert', $record->id));

        $response->assertSessionHas('info');

        $record->refresh();
        $this->assertEquals('unpaid', $record->status);
        $this->assertNull($record->verified_at);
    }

    public function test_landlord_can_reject_invalid_slip_with_reason(): void
    {
        $record = MonthlyRentRecord::create([
            'room_tenant_id' => $this->tenant->id,
            'billing_month' => '2026-11',
            'amount' => 300.00,
            'status' => 'pending',
            'receipt_slip' => 'rent_receipts/fake.pdf',
        ]);

        $response = $this->actingAs($this->landlord)->post(route('rent.ledger.reject', $record->id), [
            'rejection_reason' => 'Transfer amount does not match statement.',
        ]);

        $response->assertSessionHas('info');

        $record->refresh();
        $this->assertEquals('unpaid', $record->status);
        $this->assertEquals('Transfer amount does not match statement.', $record->landlord_notes);

        Notification::assertSentTo($this->student, RentPaymentNotification::class);
    }

    public function test_unauthorized_user_cannot_verify_or_submit_for_other_property(): void
    {
        $otherLandlord = User::factory()->create(['role' => 'landlord']);
        $otherStudent = User::factory()->create(['role' => 'student', 'gender' => 'Male']);

        $record = MonthlyRentRecord::create([
            'room_tenant_id' => $this->tenant->id,
            'billing_month' => '2026-11',
            'amount' => 300.00,
            'status' => 'pending',
        ]);

        // Another landlord cannot verify this record
        $response = $this->actingAs($otherLandlord)->post(route('rent.ledger.verify', $record->id));
        $response->assertStatus(403);

        // Another student cannot submit slip for this tenancy
        $slipFile = UploadedFile::fake()->create('slip.pdf', 100);
        $subResponse = $this->actingAs($otherStudent)->post(route('rent.ledger.submit_slip'), [
            'room_tenant_id' => $this->tenant->id,
            'billing_month' => '2026-11',
            'amount' => 300.00,
            'receipt_slip' => $slipFile,
        ]);
        $subResponse->assertStatus(403);
    }
}
