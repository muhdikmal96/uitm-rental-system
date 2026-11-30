<?php

namespace Tests\Feature;

use App\Models\LandlordAuditLog;
use App\Models\MonthlyRentRecord;
use App\Models\Property;
use App\Models\PropertyRoom;
use App\Models\RentalApplication;
use App\Models\RoomTenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class TenancyTermAndGovernanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_tenancy_application_derives_end_date_from_duration_uc013(): void
    {
        $landlord = User::factory()->create(['role' => 'landlord', 'status' => 'active']);
        $student = User::factory()->create(['role' => 'student', 'gender' => 'Male', 'email' => 'student@student.uitm.edu.my']);

        $property = Property::create([
            'user_id' => $landlord->id,
            'title' => 'Taman Seri Mendapat',
            'address' => 'Jasin, Melaka',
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

        $startDate = now()->addDays(5)->format('Y-m-d');

        // Apply with 6 months term
        $response = $this->actingAs($student)->post(route('rental.applications.store'), [
            'room_id' => $room->id,
            'check_in_date' => $startDate,
            'term_months' => 6,
            'message' => 'CS266 student looking for clean room.',
        ]);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect();

        $app = RentalApplication::where('room_id', $room->id)->where('student_id', $student->id)->first();
        $this->assertNotNull($app);
        $this->assertEquals(6, $app->term_months);
        $this->assertEquals($startDate, $app->check_in_date->format('Y-m-d'));

        // Computed end date = start + 6 months - 1 day
        $expectedEndDate = \Carbon\Carbon::parse($startDate)->addMonthsNoOverflow(6)->subDay()->format('Y-m-d');
        $this->assertEquals($expectedEndDate, $app->check_out_date->format('Y-m-d'));
    }

    public function test_invalid_tenancy_term_is_rejected(): void
    {
        $landlord = User::factory()->create(['role' => 'landlord', 'status' => 'active']);
        $student = User::factory()->create(['role' => 'student', 'gender' => 'Male', 'email' => 'student2@student.uitm.edu.my']);

        $property = Property::create([
            'user_id' => $landlord->id,
            'title' => 'Taman Seri Mendapat',
            'address' => 'Jasin, Melaka',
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
            'room_name' => 'Single Room',
            'capacity' => 1,
            'is_private' => true,
        ]);

        // Attempt submission with invalid 3-month duration
        $response = $this->actingAs($student)->post(route('rental.applications.store'), [
            'room_id' => $room->id,
            'check_in_date' => now()->addDay()->format('Y-m-d'),
            'term_months' => 3, // only 6 or 12 allowed
        ]);

        $response->assertSessionHasErrors('term_months');
    }

    public function test_deposit_verification_generates_lease_billing_cycles_uc016(): void
    {
        $landlord = User::factory()->create(['role' => 'landlord', 'status' => 'active']);
        $student = User::factory()->create(['role' => 'student', 'gender' => 'Male', 'email' => 'student3@student.uitm.edu.my']);

        $property = Property::create([
            'user_id' => $landlord->id,
            'title' => 'Taman Maju Terrace',
            'address' => 'Jasin, Melaka',
            'monthly_rent' => 600,
            'distance_km' => 2.0,
            'room_count' => 2,
            'gender_preference' => 'Male Only',
            'furnishing' => 'Fully Furnished',
            'verification_document' => 'bill.pdf',
            'status' => 'verified',
        ]);

        $room = PropertyRoom::create([
            'property_id' => $property->id,
            'room_name' => 'Medium Room',
            'capacity' => 1,
            'is_private' => true,
        ]);

        $startDate = '2026-10-01';
        $endDate = '2027-03-31';

        $app = RentalApplication::create([
            'room_id' => $room->id,
            'student_id' => $student->id,
            'check_in_date' => $startDate,
            'check_out_date' => $endDate,
            'term_months' => 6,
            'is_private' => true,
            'status' => 'awaiting_deposit',
            'deposit_status' => 'submitted',
            'deposit_amount' => 200.00,
            'deposit_receipt' => 'receipts/deposit.jpg',
        ]);

        // Landlord verifies deposit (UC016)
        $response = $this->actingAs($landlord)->post(route('rental.applications.verify_deposit', $app->id));
        $response->assertSessionHasNoErrors();

        // Tenancy is created with term_months and dates
        $tenant = RoomTenant::where('user_id', $student->id)->where('property_room_id', $room->id)->first();
        $this->assertNotNull($tenant);
        $this->assertEquals(6, $tenant->term_months);
        $this->assertEquals($startDate, $tenant->start_date->format('Y-m-d'));
        $this->assertEquals($endDate, $tenant->end_date->format('Y-m-d'));

        // Exactly 6 lease billing cycles are generated in monthly_rent_records
        $records = MonthlyRentRecord::where('room_tenant_id', $tenant->id)->orderBy('billing_month')->get();
        $this->assertCount(6, $records);
        $this->assertEquals('2026-10', $records[0]->billing_month);
        $this->assertEquals('2026-11', $records[1]->billing_month);
        $this->assertEquals('2026-12', $records[2]->billing_month);
        $this->assertEquals('2027-01', $records[3]->billing_month);
        $this->assertEquals('2027-02', $records[4]->billing_month);
        $this->assertEquals('2027-03', $records[5]->billing_month);
        $this->assertEquals('unpaid', $records[0]->status);
    }

    public function test_admin_can_suspend_and_reinstate_landlord_uc012(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $landlord = User::factory()->create(['role' => 'landlord', 'status' => 'active']);

        $property = Property::create([
            'user_id' => $landlord->id,
            'title' => 'Suspicious House',
            'address' => 'Jasin',
            'monthly_rent' => 500,
            'distance_km' => 1.0,
            'room_count' => 1,
            'gender_preference' => 'Any / Mixed',
            'furnishing' => 'Unfurnished',
            'verification_document' => 'doc.pdf',
            'status' => 'verified',
        ]);

        $this->assertTrue(Property::discoverable()->where('properties.id', $property->id)->exists());

        // Admin suspends landlord
        $response = $this->actingAs($admin)->post(route('admin.landlords.suspend', $landlord->id), [
            'reason' => 'Fraudulent ownership documents and safety violation.',
        ]);
        $response->assertSessionHasNoErrors();
        $response->assertSessionHas('success');

        $landlord->refresh();
        $this->assertTrue($landlord->isSuspended());
        $this->assertEquals('Fraudulent ownership documents and safety violation.', $landlord->suspension_reason);

        // Audit log created
        $this->assertDatabaseHas('landlord_audit_logs', [
            'admin_id' => $admin->id,
            'landlord_id' => $landlord->id,
            'action' => 'suspended',
        ]);

        // Suspended landlord listings are hidden from public directory
        $this->assertFalse(Property::discoverable()->where('properties.id', $property->id)->exists());

        // Suspended landlord is blocked from protected landlord actions
        $blockedResponse = $this->actingAs($landlord)->get(route('landlord.properties'));
        $blockedResponse->assertStatus(403);

        // Admin reinstates landlord
        $reinstateResponse = $this->actingAs($admin)->post(route('admin.landlords.reinstate', $landlord->id), [
            'reason' => 'Compliance review passed; original title deed provided.',
        ]);
        $reinstateResponse->assertSessionHasNoErrors();

        $landlord->refresh();
        $this->assertTrue($landlord->isActive());
        $this->assertNull($landlord->suspension_reason);

        // Listings become discoverable again
        $this->assertTrue(Property::discoverable()->where('properties.id', $property->id)->exists());
    }

    public function test_lifestyle_profiles_has_no_property_id_column_strict_3nf(): void
    {
        $this->assertFalse(Schema::hasColumn('lifestyle_profiles', 'property_id'));
        $this->assertTrue(Schema::hasColumn('lifestyle_profiles', 'property_room_id'));
    }

    public function test_submitting_receipt_for_arbitrary_unbound_month_is_rejected(): void
    {
        $landlord = User::factory()->create(['role' => 'landlord', 'status' => 'active']);
        $student = User::factory()->create(['role' => 'student', 'gender' => 'Male', 'email' => 'student_ledger@student.uitm.edu.my']);

        $property = Property::create([
            'user_id' => $landlord->id,
            'title' => 'Ledger Test House',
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
            'room_name' => 'Room 1',
            'capacity' => 1,
            'is_private' => true,
        ]);

        $tenant = RoomTenant::create([
            'property_room_id' => $room->id,
            'user_id' => $student->id,
            'term_months' => 6,
            'start_date' => '2026-10-01',
            'end_date' => '2027-03-31',
            'status' => 'active',
        ]);

        // Pre-generated cycle is 2026-10
        MonthlyRentRecord::create([
            'room_tenant_id' => $tenant->id,
            'billing_month' => '2026-10',
            'amount' => 300,
            'status' => 'unpaid',
        ]);

        // Attempt submitting an arbitrary out-of-cycle month e.g. 2099-12
        $fakeFile = \Illuminate\Http\UploadedFile::fake()->create('receipt.pdf', 500, 'application/pdf');

        $response = $this->actingAs($student)->post(route('rent.ledger.submit_slip'), [
            'room_tenant_id' => $tenant->id,
            'billing_month' => '2099-12',
            'amount' => 300,
            'receipt_slip' => $fakeFile,
        ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('monthly_rent_records', [
            'room_tenant_id' => $tenant->id,
            'billing_month' => '2099-12',
        ]);
    }

    public function test_submitting_duplicate_receipt_for_paid_cycle_is_rejected(): void
    {
        $landlord = User::factory()->create(['role' => 'landlord', 'status' => 'active']);
        $student = User::factory()->create(['role' => 'student', 'gender' => 'Male', 'email' => 'student_paid@student.uitm.edu.my']);

        $property = Property::create([
            'user_id' => $landlord->id,
            'title' => 'Paid Cycle House',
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
            'room_name' => 'Room 1',
            'capacity' => 1,
            'is_private' => true,
        ]);

        $tenant = RoomTenant::create([
            'property_room_id' => $room->id,
            'user_id' => $student->id,
            'term_months' => 6,
            'start_date' => '2026-10-01',
            'end_date' => '2027-03-31',
            'status' => 'active',
        ]);

        // Existing cycle already verified and marked as PAID
        $record = MonthlyRentRecord::create([
            'room_tenant_id' => $tenant->id,
            'billing_month' => '2026-10',
            'amount' => 300,
            'status' => 'paid',
            'receipt_slip' => 'rent_receipts/valid_paid.pdf',
            'verified_at' => now(),
        ]);

        $fakeFile = \Illuminate\Http\UploadedFile::fake()->create('new_receipt.pdf', 500, 'application/pdf');

        $response = $this->actingAs($student)->post(route('rent.ledger.submit_slip'), [
            'room_tenant_id' => $tenant->id,
            'billing_month' => '2026-10',
            'amount' => 300,
            'receipt_slip' => $fakeFile,
        ]);

        $response->assertSessionHas('error');
        $record->refresh();
        $this->assertEquals('paid', $record->status);
        $this->assertEquals('rent_receipts/valid_paid.pdf', $record->receipt_slip);
    }

    public function test_applying_to_archived_listing_is_rejected(): void
    {
        $landlord = User::factory()->create(['role' => 'landlord', 'status' => 'active']);
        $student = User::factory()->create(['role' => 'student', 'gender' => 'Male', 'email' => 'student_arch@student.uitm.edu.my']);

        $property = Property::create([
            'user_id' => $landlord->id,
            'title' => 'Archived House',
            'address' => 'Jasin',
            'monthly_rent' => 600,
            'distance_km' => 1.5,
            'room_count' => 2,
            'gender_preference' => 'Male Only',
            'furnishing' => 'Fully Furnished',
            'verification_document' => 'bill.pdf',
            'status' => 'verified',
            'archived_at' => now(), // Property is archived
        ]);

        $room = PropertyRoom::create([
            'property_id' => $property->id,
            'room_name' => 'Room 1',
            'capacity' => 1,
            'is_private' => true,
        ]);

        $response = $this->actingAs($student)->post(route('rental.applications.store'), [
            'room_id' => $room->id,
            'check_in_date' => now()->addDay()->format('Y-m-d'),
            'term_months' => 6,
        ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('rental_applications', [
            'room_id' => $room->id,
            'student_id' => $student->id,
        ]);
    }

    public function test_shared_room_billing_amount_matches_agreed_contract_share(): void
    {
        $landlord = User::factory()->create(['role' => 'landlord', 'status' => 'active']);
        $student = User::factory()->create(['role' => 'student', 'gender' => 'Male', 'email' => 'student_shared@student.uitm.edu.my']);

        // House with monthly rent 800, 2 rooms with capacity 2 each = total capacity 4
        // Shared student rent share should be 800 / 4 = RM 200.00
        $property = Property::create([
            'user_id' => $landlord->id,
            'title' => 'Shared House 800',
            'address' => 'Jasin',
            'monthly_rent' => 800,
            'distance_km' => 1.5,
            'room_count' => 2,
            'gender_preference' => 'Male Only',
            'furnishing' => 'Fully Furnished',
            'verification_document' => 'bill.pdf',
            'status' => 'verified',
        ]);

        $room1 = PropertyRoom::create([
            'property_id' => $property->id,
            'room_name' => 'Room 1',
            'capacity' => 2,
            'is_private' => false,
        ]);

        $room2 = PropertyRoom::create([
            'property_id' => $property->id,
            'room_name' => 'Room 2',
            'capacity' => 2,
            'is_private' => false,
        ]);

        $app = RentalApplication::create([
            'room_id' => $room1->id,
            'student_id' => $student->id,
            'check_in_date' => '2026-10-01',
            'check_out_date' => '2027-03-31',
            'term_months' => 6,
            'is_private' => false, // Shared occupancy
            'status' => 'awaiting_deposit',
            'deposit_status' => 'submitted',
            'deposit_amount' => 200.00,
            'deposit_receipt' => 'receipts/dep.jpg',
        ]);

        // Check contract terms text calculation
        $contractText = $app->generateDefaultContract();
        $this->assertStringContainsString('200.00', $contractText);

        // Landlord verifies deposit
        $this->actingAs($landlord)->post(route('rental.applications.verify_deposit', $app->id));

        $tenant = RoomTenant::where('user_id', $student->id)->where('property_room_id', $room1->id)->first();
        $this->assertNotNull($tenant);

        // Verify generated billing cycle amount matches the RM 200.00 contract share exactly
        $cycles = MonthlyRentRecord::where('room_tenant_id', $tenant->id)->get();
        $this->assertCount(6, $cycles);
        foreach ($cycles as $cycle) {
            $this->assertEquals(200.00, (float) $cycle->amount);
        }
    }

    public function test_concluding_tenant_preserves_rent_records_and_financial_history(): void
    {
        $landlord = User::factory()->create(['role' => 'landlord', 'status' => 'active']);
        $student = User::factory()->create(['role' => 'student', 'gender' => 'Male', 'email' => 'student_retention@student.uitm.edu.my']);

        $property = Property::create([
            'user_id' => $landlord->id,
            'title' => 'Retention House',
            'address' => 'Jasin',
            'monthly_rent' => 600,
            'distance_km' => 1.5,
            'room_count' => 1,
            'gender_preference' => 'Male Only',
            'furnishing' => 'Fully Furnished',
            'verification_document' => 'bill.pdf',
            'status' => 'verified',
        ]);

        $room = PropertyRoom::create([
            'property_id' => $property->id,
            'room_name' => 'Room 1',
            'capacity' => 1,
            'is_private' => true,
        ]);

        $tenant = RoomTenant::create([
            'property_room_id' => $room->id,
            'user_id' => $student->id,
            'term_months' => 6,
            'start_date' => '2026-10-01',
            'end_date' => '2027-03-31',
            'status' => 'active',
        ]);

        // Student has paid records
        $record = MonthlyRentRecord::create([
            'room_tenant_id' => $tenant->id,
            'billing_month' => '2026-10',
            'amount' => 600,
            'status' => 'paid',
            'receipt_slip' => 'receipts/oct.pdf',
        ]);

        $this->assertEquals(0, $room->vacancies_count);

        // Landlord removes tenant (concludes tenancy)
        $response = $this->actingAs($landlord)->delete(route('rooms.remove_tenant', $tenant->id));
        $response->assertSessionHas('success');

        // Tenancy record is NOT deleted from database
        $tenant->refresh();
        $this->assertTrue($tenant->isConcluded());
        $this->assertNotNull($tenant->concluded_at);

        // Rent records and financial slips are 100% preserved
        $this->assertDatabaseHas('monthly_rent_records', [
            'id' => $record->id,
            'status' => 'paid',
            'receipt_slip' => 'receipts/oct.pdf',
        ]);

        // Vacancy increments back to 1
        $room->refresh();
        $this->assertEquals(1, $room->vacancies_count);
    }

    public function test_month_end_and_leap_year_boundary_calculations(): void
    {
        // Aug 31 with 6 months
        $startAug = \Carbon\Carbon::parse('2026-08-31');
        $endFeb = $startAug->copy()->addMonthsNoOverflow(6)->subDay();
        // 2026-08-31 + 6 months = 2027-02-28; subDay = 2027-02-27
        $this->assertEquals('2027-02-27', $endFeb->format('Y-m-d'));

        // Leap year start 2028-02-29 with 12 months
        $startLeap = \Carbon\Carbon::parse('2028-02-29');
        $endNextYear = $startLeap->copy()->addMonthsNoOverflow(12)->subDay();
        // 2028-02-29 + 12 months = 2029-02-28; subDay = 2029-02-27
        $this->assertEquals('2029-02-27', $endNextYear->format('Y-m-d'));
    }

    public function test_lifestyle_profiles_user_id_unique_constraint_enforced(): void
    {
        $student = User::factory()->create(['role' => 'student', 'gender' => 'Male', 'email' => 'unique_profile@student.uitm.edu.my']);

        \App\Models\LifestyleProfile::create([
            'user_id' => $student->id,
            'gender' => 'male',
            'sleeping_routine' => 'early_bird',
            'cleanliness_level' => 'strict',
            'smoking_vaping' => 'strictly_no',
            'guest_policy' => 'same_gender',
        ]);

        $this->expectException(\Illuminate\Database\QueryException::class);

        // Attempt creating a duplicate profile for the exact same user_id
        \App\Models\LifestyleProfile::create([
            'user_id' => $student->id,
            'gender' => 'male',
            'sleeping_routine' => 'night_owl',
            'cleanliness_level' => 'moderate',
            'smoking_vaping' => 'strictly_no',
            'guest_policy' => 'no_guests',
        ]);
    }

    public function test_landlord_cannot_manually_mark_arbitrary_unbound_month_as_paid(): void
    {
        $landlord = User::factory()->create(['role' => 'landlord', 'identity_verified_at' => now()]);
        $student = User::factory()->create(['role' => 'student', 'gender' => 'Male']);

        $property = Property::create([
            'user_id' => $landlord->id,
            'title' => 'House 1',
            'address' => 'Jasin',
            'monthly_rent' => 600,
            'room_count' => 3,
            'status' => 'verified',
            'gender_preference' => 'Male Only',
        ]);

        $room = PropertyRoom::create([
            'property_id' => $property->id,
            'room_name' => 'Room 1',
            'capacity' => 1,
            'is_private' => false,
        ]);

        $tenant = RoomTenant::create([
            'property_room_id' => $room->id,
            'user_id' => $student->id,
            'status' => 'active',
            'share_count' => 1,
            'term_months' => 6,
            'start_date' => '2026-11-01',
            'end_date' => '2027-04-30',
        ]);

        // Attempt marking arbitrary out-of-lease month as paid
        $response = $this->actingAs($landlord)->post(route('rent.ledger.manual_paid'), [
            'room_tenant_id' => $tenant->id,
            'billing_month' => '2099-12',
            'amount' => 600,
        ]);

        $response->assertSessionHas('error', 'No active billing cycle found for the specified month.');
        $this->assertDatabaseMissing('monthly_rent_records', [
            'room_tenant_id' => $tenant->id,
            'billing_month' => '2099-12',
        ]);
    }

    public function test_concluded_student_can_reapply_for_new_accommodation_uc013(): void
    {
        $landlord = User::factory()->create(['role' => 'landlord', 'identity_verified_at' => now()]);
        $student = User::factory()->create(['role' => 'student', 'gender' => 'Male']);

        $property = Property::create([
            'user_id' => $landlord->id,
            'title' => 'House 1',
            'address' => 'Jasin',
            'monthly_rent' => 600,
            'room_count' => 3,
            'status' => 'verified',
            'gender_preference' => 'Male Only',
        ]);

        $room1 = PropertyRoom::create([
            'property_id' => $property->id,
            'room_name' => 'Room 1',
            'capacity' => 1,
            'is_private' => false,
        ]);

        $room2 = PropertyRoom::create([
            'property_id' => $property->id,
            'room_name' => 'Room 2',
            'capacity' => 1,
            'is_private' => false,
        ]);

        // Prior concluded tenancy
        RoomTenant::create([
            'property_room_id' => $room1->id,
            'user_id' => $student->id,
            'status' => 'concluded',
            'concluded_at' => now()->subMonth(),
            'share_count' => 1,
            'term_months' => 6,
            'start_date' => '2026-01-01',
            'end_date' => '2026-06-30',
        ]);

        // Student applies to Room 2
        $response = $this->actingAs($student)->post(route('rental.applications.store'), [
            'room_id' => $room2->id,
            'check_in_date' => now()->addDays(5)->format('Y-m-d'),
            'term_months' => 6,
        ]);

        $response->assertSessionHas('success');
        $this->assertDatabaseHas('rental_applications', [
            'student_id' => $student->id,
            'room_id' => $room2->id,
            'status' => 'pending',
        ]);
    }

    public function test_concluded_tenant_does_not_consume_room_vacancy_capacity(): void
    {
        $landlord = User::factory()->create(['role' => 'landlord', 'identity_verified_at' => now()]);
        $pastStudent = User::factory()->create(['role' => 'student', 'gender' => 'Male']);

        $property = Property::create([
            'user_id' => $landlord->id,
            'title' => 'House 1',
            'address' => 'Jasin',
            'monthly_rent' => 400,
            'room_count' => 2,
            'status' => 'verified',
            'gender_preference' => 'Male Only',
        ]);

        $room = PropertyRoom::create([
            'property_id' => $property->id,
            'room_name' => 'Single Room',
            'capacity' => 1,
            'is_private' => false,
        ]);

        // Concluded tenant in room
        RoomTenant::create([
            'property_room_id' => $room->id,
            'user_id' => $pastStudent->id,
            'status' => 'concluded',
            'concluded_at' => now()->subWeek(),
            'share_count' => 1,
            'term_months' => 6,
            'start_date' => '2026-01-01',
            'end_date' => '2026-06-30',
        ]);

        // Capacity is 1, and active tenants is 0, so vacancies_count must be 1
        $this->assertEquals(1, $room->vacancies_count);

        // Another student can be assigned manually without capacity error
        $newStudent = User::factory()->create(['role' => 'student', 'gender' => 'Male']);
        $assignResponse = $this->actingAs($landlord)->post(route('rooms.assign_tenant', $room->id), [
            'user_id' => $newStudent->id,
        ]);

        $assignResponse->assertSessionMissing('error');
        $this->assertEquals(0, $room->fresh()->vacancies_count);
    }

    public function test_deposit_verification_allows_student_with_prior_concluded_tenancy_to_activate_new_lease_uc016(): void
    {
        $landlord = User::factory()->create(['role' => 'landlord', 'identity_verified_at' => now()]);
        $student = User::factory()->create(['role' => 'student', 'gender' => 'Male']);

        $property = Property::create([
            'user_id' => $landlord->id,
            'title' => 'House 1',
            'address' => 'Jasin',
            'monthly_rent' => 600,
            'room_count' => 3,
            'status' => 'verified',
            'gender_preference' => 'Male Only',
        ]);

        $room1 = PropertyRoom::create([
            'property_id' => $property->id,
            'room_name' => 'Room 1',
            'capacity' => 1,
            'is_private' => false,
        ]);

        $room2 = PropertyRoom::create([
            'property_id' => $property->id,
            'room_name' => 'Room 2',
            'capacity' => 1,
            'is_private' => false,
        ]);

        // Past concluded tenancy
        RoomTenant::create([
            'property_room_id' => $room1->id,
            'user_id' => $student->id,
            'status' => 'concluded',
            'concluded_at' => now()->subDays(10),
            'share_count' => 1,
            'term_months' => 6,
            'start_date' => '2026-01-01',
            'end_date' => '2026-06-30',
        ]);

        $application = RentalApplication::create([
            'room_id' => $room2->id,
            'student_id' => $student->id,
            'check_in_date' => '2026-12-01',
            'check_out_date' => '2027-05-31',
            'term_months' => 6,
            'status' => 'payment_submitted',
            'deposit_status' => 'submitted',
            'deposit_amount' => 300,
        ]);

        $response = $this->actingAs($landlord)->post(route('rental.applications.verify_deposit', $application->id));
        $response->assertSessionHas('success');

        // New tenancy is active
        $this->assertDatabaseHas('room_tenants', [
            'property_room_id' => $room2->id,
            'user_id' => $student->id,
            'status' => 'active',
            'term_months' => 6,
        ]);
    }

    public function test_student_portal_does_not_display_concluded_tenancy_as_current_housing(): void
    {
        $landlord = User::factory()->create(['role' => 'landlord', 'identity_verified_at' => now()]);
        $student = User::factory()->create(['role' => 'student', 'gender' => 'Male']);

        $property = Property::create([
            'user_id' => $landlord->id,
            'title' => 'Former Accommodation',
            'address' => 'Jasin',
            'monthly_rent' => 600,
            'room_count' => 3,
            'status' => 'verified',
            'gender_preference' => 'Male Only',
        ]);

        $room = PropertyRoom::create([
            'property_id' => $property->id,
            'room_name' => 'Room 1',
            'capacity' => 1,
            'is_private' => false,
        ]);

        // Only concluded tenancy exists for this student
        RoomTenant::create([
            'property_room_id' => $room->id,
            'user_id' => $student->id,
            'status' => 'concluded',
            'concluded_at' => now()->subMonth(),
            'share_count' => 1,
            'term_months' => 6,
            'start_date' => '2026-01-01',
            'end_date' => '2026-06-30',
        ]);

        $response = $this->actingAs($student)->get(route('student.accommodation'));
        $response->assertStatus(200);

        // The view variable $myTenancy must be null
        $response->assertViewHas('myTenancy', null);
    }
}
