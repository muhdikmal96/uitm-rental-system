<?php

namespace Tests\Feature;

use App\Models\MonthlyRentRecord;
use App\Models\Property;
use App\Models\PropertyRoom;
use App\Models\RentalApplication;
use App\Models\RoomTenant;
use App\Models\User;
use App\Notifications\RoomApplicationNotification;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class Strict3NFRegressionTest extends TestCase
{
    use RefreshDatabase;

    private User $landlordA;
    private User $landlordB;
    private User $adminUser;
    private User $student1;
    private User $student2;
    private Property $propertyA;
    private PropertyRoom $roomA1;
    private PropertyRoom $roomA2;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        Notification::fake();

        $this->landlordA = User::factory()->create([
            'role' => 'landlord',
            'name' => 'Landlord Alpha',
            'email' => 'alpha@landlord.com',
            'identity_verified_at' => now(),
        ]);

        $this->landlordB = User::factory()->create([
            'role' => 'landlord',
            'name' => 'Landlord Beta',
            'email' => 'beta@landlord.com',
            'identity_verified_at' => now(),
        ]);

        $this->adminUser = User::factory()->create([
            'role' => 'admin',
            'name' => 'URHP Admin',
            'email' => 'admin@uitm.edu.my',
            'identity_verified_at' => now(),
        ]);

        $this->student1 = User::factory()->create([
            'role' => 'student',
            'name' => 'Student One',
            'gender' => 'Male',
            'email' => 'student1@student.uitm.edu.my',
            'identity_verified_at' => now(),
        ]);

        $this->student2 = User::factory()->create([
            'role' => 'student',
            'name' => 'Student Two',
            'gender' => 'Male',
            'email' => 'student2@student.uitm.edu.my',
            'identity_verified_at' => now(),
        ]);

        $this->propertyA = Property::create([
            'user_id' => $this->landlordA->id,
            'title' => 'Alpha Residence',
            'address' => 'Bandar Jasin Bestari, Melaka',
            'monthly_rent' => 800.00,
            'distance_km' => 2.1,
            'room_count' => 2,
            'status' => 'verified',
            'gender_preference' => 'Male Only',
            'furnishing' => 'Fully Furnished',
            'verification_document' => 'docs/alpha.pdf',
        ]);

        $this->roomA1 = PropertyRoom::create([
            'property_id' => $this->propertyA->id,
            'room_name' => 'Room A1',
            'capacity' => 2,
            'is_private' => false,
        ]);

        $this->roomA2 = PropertyRoom::create([
            'property_id' => $this->propertyA->id,
            'room_name' => 'Room A2',
            'capacity' => 2,
            'is_private' => false,
        ]);
    }

    /**
     * Requirement: Verify migrated rental_applications schema has no property_id or landlord_id,
     * while room_id remains required and constrained.
     */
    public function test_rental_applications_schema_has_no_transitive_foreign_keys(): void
    {
        $this->assertFalse(Schema::hasColumn('rental_applications', 'property_id'), 'rental_applications must not have property_id column');
        $this->assertFalse(Schema::hasColumn('rental_applications', 'landlord_id'), 'rental_applications must not have landlord_id column');
        $this->assertTrue(Schema::hasColumn('rental_applications', 'room_id'), 'rental_applications must have room_id column');
        $this->assertTrue(Schema::hasColumn('rental_applications', 'student_id'), 'rental_applications must have student_id column');

        // Also verify room_tenants and monthly_rent_records removals remain absent
        $this->assertFalse(Schema::hasColumn('room_tenants', 'property_id'), 'room_tenants must not have property_id column');
        $this->assertFalse(Schema::hasColumn('monthly_rent_records', 'property_id'), 'monthly_rent_records must not have property_id column');
        $this->assertFalse(Schema::hasColumn('monthly_rent_records', 'user_id'), 'monthly_rent_records must not have user_id column');

        // Attempting to insert without room_id must trigger QueryException
        $this->expectException(QueryException::class);
        DB::table('rental_applications')->insert([
            'student_id' => $this->student1->id,
            'check_in_date' => now()->toDateString(),
            'check_out_date' => now()->addMonths(6)->toDateString(),
            'is_private' => false,
            'status' => 'pending',
            'deposit_status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Requirement: Test derived navigation across 3NF schema (no redundant FKs).
     */
    public function test_derived_relationships_across_3nf_schema(): void
    {
        // 1. Assign student1 to roomA1
        $tenant = RoomTenant::create([
            'property_room_id' => $this->roomA1->id,
            'user_id' => $this->student1->id,
            'share_count' => 1,
        ]);

        // Derived navigation: RoomTenant -> Property (hasOneThrough via PropertyRoom)
        $this->assertNotNull($tenant->property);
        $this->assertEquals($this->propertyA->id, $tenant->property->id);

        // 2. Create MonthlyRentRecord for student1's tenancy
        $rentRecord = MonthlyRentRecord::create([
            'room_tenant_id' => $tenant->id,
            'billing_month' => '2026-11',
            'amount' => 400.00,
            'status' => 'pending',
        ]);

        // Derived navigation: MonthlyRentRecord -> student (hasOneThrough via RoomTenant)
        $this->assertNotNull($rentRecord->student);
        $this->assertEquals($this->student1->id, $rentRecord->student->id);

        // Derived navigation: MonthlyRentRecord -> roomTenant -> room -> property
        $this->assertNotNull($rentRecord->roomTenant->room->property);
        $this->assertEquals($this->propertyA->id, $rentRecord->roomTenant->room->property->id);

        // 3. Create RentalApplication for student2 (Strict 3NF: room_id and student_id only)
        $application = RentalApplication::create([
            'room_id' => $this->roomA2->id,
            'student_id' => $this->student2->id,
            'check_in_date' => now()->toDateString(),
            'check_out_date' => now()->addMonths(6)->toDateString(),
            'status' => 'pending',
            'deposit_status' => 'pending',
        ]);

        // Derived navigation: RentalApplication -> room -> property
        $this->assertNotNull($application->room?->property);
        $this->assertEquals($this->propertyA->id, $application->room->property->id);

        // Derived navigation: RentalApplication -> room -> property -> landlord
        $this->assertNotNull($application->room?->property?->landlord);
        $this->assertEquals($this->landlordA->id, $application->room->property->landlord->id);

        // Test eager loading through room.property.landlord
        $loadedApp = RentalApplication::with('room.property.landlord')->find($application->id);
        $this->assertTrue($loadedApp->relationLoaded('room'));
        $this->assertTrue($loadedApp->room->relationLoaded('property'));
        $this->assertTrue($loadedApp->room->property->relationLoaded('landlord'));
        $this->assertEquals($this->landlordA->id, $loadedApp->room->property->landlord->id);

        // Test property-level application query via Property::rentalApplications (hasManyThrough via PropertyRoom)
        $propApps = $this->propertyA->rentalApplications;
        $this->assertTrue($propApps->contains('id', $application->id));

        // Test filtering via whereHas on room.property
        $filteredApps = RentalApplication::whereHas('room.property', fn($q) => $q->where('id', $this->propertyA->id))->get();
        $this->assertTrue($filteredApps->contains('id', $application->id));
    }

    /**
     * Requirement: Authenticated application submission, contract display, and deposit approval
     * produce the correct application, tenant, visible landlord/property details without fallback,
     * and correct notification recipients without removed columns.
     */
    public function test_authenticated_application_lifecycle_and_assignment_without_transitive_fks(): void
    {
        // 1. Student submits application via HTTP POST
        $res = $this->actingAs($this->student2)->post(route('rental.applications.store'), [
            'room_id' => $this->roomA2->id,
            'check_in_date' => now()->addDays(2)->toDateString(),
            'check_out_date' => now()->addMonths(6)->toDateString(),
            'is_private' => false,
            'message' => 'Applying for Room A2',
        ]);
        $res->assertSessionHas('success');

        $app = RentalApplication::where('student_id', $this->student2->id)->latest()->first();
        $this->assertNotNull($app);
        $this->assertEquals($this->roomA2->id, $app->room_id);
        $this->assertEquals('pending', $app->status);

        // Verify new_application notification sent to Landlord A and exercise payload generation
        Notification::assertSentTo($this->landlordA, RoomApplicationNotification::class, function ($n) use ($app) {
            $this->assertEquals('new_application', $n->type);
            $mail = $n->toMail($this->landlordA);
            $this->assertStringContainsString('Alpha Residence', $mail->subject);
            $data = $n->toArray($this->landlordA);
            $this->assertStringContainsString('Alpha Residence', $data['message']);
            $this->assertEquals($app->id, $data['application_id']);
            return true;
        });

        // 2. Pending accommodation view: Student views my-accommodation before contract offer
        $pendingAccomRes = $this->actingAs($this->student2)->get(route('student.accommodation'));
        $pendingAccomRes->assertStatus(200);
        $pendingAccomRes->assertSee($this->landlordA->name);
        $pendingAccomRes->assertSee($this->propertyA->title);

        // 3. Landlord offers contract with custom distinct terms that do NOT repeat fixture names
        $customTerms = "CUSTOM_AGREEMENT_BODY_CLAUSE_REF_998877_NO_FIXTURE_NAMES_CONTAINED";
        $offerRes = $this->actingAs($this->landlordA)->post(route('rental.applications.offer', $app->id), [
            'contract_terms' => $customTerms,
            'deposit_amount' => 350.00,
            'house_rules' => 'No smoking, keep clean.',
        ]);
        $offerRes->assertSessionHas('success');
        $app->refresh();
        $this->assertEquals('contract_offered', $app->status);

        // Verify contract_offered notification sent to Student 2 and exercise payload generation
        Notification::assertSentTo($this->student2, RoomApplicationNotification::class, function ($n) {
            $this->assertEquals('contract_offered', $n->type);
            $mail = $n->toMail($this->student2);
            $this->assertStringContainsString('Alpha Residence', $mail->subject);
            $data = $n->toArray($this->student2);
            $this->assertStringContainsString('Alpha Residence', $data['message']);
            return true;
        });

        // 4. Contract Display Verification:
        // Assert actual landlord name, email, phone, property title/address, and signatory details in respective sections
        $contractStudentRes = $this->actingAs($this->student2)->get(route('rental.applications.contract', $app->id));
        $contractStudentRes->assertStatus(200);
        $contractStudentRes->assertSee($this->landlordA->name);
        $contractStudentRes->assertSee($this->landlordA->email);
        $contractStudentRes->assertSee($this->propertyA->title);
        $contractStudentRes->assertSee($this->propertyA->address);
        $contractStudentRes->assertSee($this->student2->name);
        $contractStudentRes->assertSee($this->student2->email);
        $contractStudentRes->assertSee($customTerms);
        // Fallback 'Verified Landlord' must NOT appear when landlord relation resolves properly
        $contractStudentRes->assertDontSee('Verified Landlord');

        // Landlord viewing contract
        $contractLandlordRes = $this->actingAs($this->landlordA)->get(route('rental.applications.contract', $app->id));
        $contractLandlordRes->assertStatus(200);
        $contractLandlordRes->assertSee($this->landlordA->name);
        $contractLandlordRes->assertSee($this->propertyA->title);
        $contractLandlordRes->assertDontSee('Verified Landlord');

        // Authorized Admin viewing contract
        $contractAdminRes = $this->actingAs($this->adminUser)->get(route('rental.applications.contract', $app->id));
        $contractAdminRes->assertStatus(200);
        $contractAdminRes->assertSee($this->landlordA->name);
        $contractAdminRes->assertSee($this->propertyA->title);
        $contractAdminRes->assertDontSee('Verified Landlord');

        // Unrelated Student 1 IDOR access denied to contract
        $contractUnrelatedRes = $this->actingAs($this->student1)->get(route('rental.applications.contract', $app->id));
        $contractUnrelatedRes->assertStatus(403);

        // 5. Student signs agreement (unrelated student blocked)
        $unrelatedSignRes = $this->actingAs($this->student1)->post(route('rental.applications.sign', $app->id), [
            'consent_agreed' => '1',
            'signature_name' => 'Hacker Signature',
        ]);
        $unrelatedSignRes->assertStatus(403);

        // Authorized Student 2 signs agreement
        $signRes = $this->actingAs($this->student2)->post(route('rental.applications.sign', $app->id), [
            'consent_agreed' => '1',
            'signature_name' => 'Student Two Signed',
        ]);
        $signRes->assertRedirect(route('student.accommodation'));
        $app->refresh();
        $this->assertEquals('awaiting_deposit', $app->status);

        // Verify agreement_signed notification sent to Landlord A and exercise payload generation
        Notification::assertSentTo($this->landlordA, RoomApplicationNotification::class, function ($n) {
            if ($n->type === 'agreement_signed') {
                $mail = $n->toMail($this->landlordA);
                $this->assertStringContainsString('Room A2', $mail->subject);
                $data = $n->toArray($this->landlordA);
                $this->assertStringContainsString('Room A2', $data['message']);
                return true;
            }
            return false;
        });

        // 6. Student submits deposit slip (unrelated student blocked)
        $slip = UploadedFile::fake()->create('deposit_receipt.pdf', 200, 'application/pdf');
        $unrelatedDepositRes = $this->actingAs($this->student1)->post(route('rental.applications.submit_deposit', $app->id), [
            'deposit_receipt' => $slip,
        ]);
        $unrelatedDepositRes->assertStatus(403);

        // Authorized Student 2 submits deposit slip
        $depositRes = $this->actingAs($this->student2)->post(route('rental.applications.submit_deposit', $app->id), [
            'deposit_receipt' => $slip,
        ]);
        $depositRes->assertRedirect(route('student.accommodation'));
        $app->refresh();
        $this->assertEquals('payment_submitted', $app->status);

        // Verify deposit_submitted notification sent to Landlord A and exercise payload generation
        Notification::assertSentTo($this->landlordA, RoomApplicationNotification::class, function ($n) {
            if ($n->type === 'deposit_submitted') {
                $mail = $n->toMail($this->landlordA);
                $this->assertStringContainsString('Room A2', $mail->subject);
                $data = $n->toArray($this->landlordA);
                $this->assertStringContainsString('Room A2', $data['message']);
                return true;
            }
            return false;
        });

        // 7. Landlord verifies deposit (unrelated landlord blocked)
        $unrelatedVerifyRes = $this->actingAs($this->landlordB)->post(route('rental.applications.verify_deposit', $app->id));
        $unrelatedVerifyRes->assertStatus(403);

        // Authorized Landlord A verifies deposit
        $verifyRes = $this->actingAs($this->landlordA)->post(route('rental.applications.verify_deposit', $app->id));
        $verifyRes->assertSessionHas('success');
        $app->refresh();
        $this->assertEquals('approved', $app->status);
        $this->assertEquals('verified', $app->deposit_status);

        // Verify approved notification sent to Student 2 and exercise payload generation
        Notification::assertSentTo($this->student2, RoomApplicationNotification::class, function ($n) {
            if ($n->type === 'approved') {
                $mail = $n->toMail($this->student2);
                $this->assertStringContainsString('Tenancy Application Approved', $mail->subject);
                $data = $n->toArray($this->student2);
                $this->assertStringContainsString('Alpha Residence', $data['message']);
                return true;
            }
            return false;
        });

        // 8. Active tenant assignment verification
        $tenant = RoomTenant::where('property_room_id', $this->roomA2->id)->where('user_id', $this->student2->id)->first();
        $this->assertNotNull($tenant);
        $this->assertEquals($this->propertyA->id, $tenant->property->id);

        // 9. Active accommodation view: Student views my-accommodation with active tenancy
        $activeAccomRes = $this->actingAs($this->student2)->get(route('student.accommodation'));
        $activeAccomRes->assertStatus(200);
        $activeAccomRes->assertSee($this->landlordA->name);
        $activeAccomRes->assertSee($this->propertyA->title);
        $activeAccomRes->assertSee($this->roomA2->room_name);
    }

    /**
     * Requirement: Prevent duplicate tenancy assignments for the same student across rooms in the same property.
     * Note: This regression test exercises sequential business logic and serialized transaction locking.
     * While controllers execute inside DB::transaction with Property::lockForUpdate(), true multi-process
     * concurrency serialization is distinct from this single-threaded PHP regression verification.
     */
    public function test_cannot_assign_same_student_to_multiple_rooms_in_same_property(): void
    {
        // Assign student1 to roomA1
        RoomTenant::create([
            'property_room_id' => $this->roomA1->id,
            'user_id' => $this->student1->id,
            'share_count' => 1,
        ]);

        // Landlord A attempts manual assignment of student1 to roomA2
        $response = $this->actingAs($this->landlordA)->post(route('rooms.assign_tenant', $this->roomA2->id), [
            'user_id' => $this->student1->id,
        ]);

        $response->assertSessionHas('error', 'This student is already assigned to a room in this house.');
        $this->assertEquals(0, RoomTenant::where('property_room_id', $this->roomA2->id)->where('user_id', $this->student1->id)->count());

        // Also test verifyDeposit / approve path
        $app = RentalApplication::create([
            'room_id' => $this->roomA2->id,
            'student_id' => $this->student1->id,
            'check_in_date' => now()->toDateString(),
            'check_out_date' => now()->addMonths(6)->toDateString(),
            'status' => 'payment_submitted',
            'deposit_status' => 'submitted',
        ]);

        $approveResponse = $this->actingAs($this->landlordA)->post(route('rental.applications.approve', $app->id));
        $approveResponse->assertSessionHas('error');
        $this->assertEquals(0, RoomTenant::where('property_room_id', $this->roomA2->id)->where('user_id', $this->student1->id)->count());
    }

    /**
     * Requirement: Enforce monthly billing uniqueness on (room_tenant_id, billing_month).
     */
    public function test_monthly_billing_uniqueness_enforced(): void
    {
        $tenant = RoomTenant::create([
            'property_room_id' => $this->roomA1->id,
            'user_id' => $this->student1->id,
            'share_count' => 1,
        ]);

        MonthlyRentRecord::create([
            'room_tenant_id' => $tenant->id,
            'billing_month' => '2026-11',
            'amount' => 400.00,
            'status' => 'pending',
        ]);

        $this->expectException(QueryException::class);

        // Attempt duplicate insert with exact same room_tenant_id and billing_month
        MonthlyRentRecord::create([
            'room_tenant_id' => $tenant->id,
            'billing_month' => '2026-11',
            'amount' => 400.00,
            'status' => 'pending',
        ]);
    }

    /**
     * Requirement: Ownership denial: unauthorized users cannot verify, reject, or modify records.
     */
    public function test_ownership_denial_for_unauthorized_users(): void
    {
        $tenant = RoomTenant::create([
            'property_room_id' => $this->roomA1->id,
            'user_id' => $this->student1->id,
            'share_count' => 1,
        ]);

        $record = MonthlyRentRecord::create([
            'room_tenant_id' => $tenant->id,
            'billing_month' => '2026-11',
            'amount' => 400.00,
            'status' => 'pending',
        ]);

        $app = RentalApplication::create([
            'room_id' => $this->roomA1->id,
            'student_id' => $this->student2->id,
            'check_in_date' => now()->toDateString(),
            'check_out_date' => now()->addMonths(6)->toDateString(),
            'status' => 'pending',
            'deposit_status' => 'pending',
        ]);

        // Landlord B cannot verify Landlord A's rent record
        $res1 = $this->actingAs($this->landlordB)->post(route('rent.ledger.verify', $record->id));
        $res1->assertStatus(403);

        // Landlord B cannot reject Landlord A's rent record
        $res2 = $this->actingAs($this->landlordB)->post(route('rent.ledger.reject', $record->id), [
            'rejection_reason' => 'Invalid slip',
        ]);
        $res2->assertStatus(403);

        // Landlord B cannot revert Landlord A's rent record
        $res3 = $this->actingAs($this->landlordB)->post(route('rent.ledger.revert', $record->id));
        $res3->assertStatus(403);

        // Landlord B cannot approve Landlord A's application
        $res4 = $this->actingAs($this->landlordB)->post(route('rental.applications.approve', $app->id));
        $res4->assertStatus(403);

        // Landlord B cannot assign tenant to Landlord A's room
        $res5 = $this->actingAs($this->landlordB)->post(route('rooms.assign_tenant', $this->roomA1->id), [
            'user_id' => $this->student2->id,
        ]);
        $res5->assertStatus(403);

        // Landlord B cannot view Landlord A's contract
        $res6 = $this->actingAs($this->landlordB)->get(route('rental.applications.contract', $app->id));
        $res6->assertStatus(403);

        // Landlord B cannot offer contract for Landlord A's application
        $res7 = $this->actingAs($this->landlordB)->post(route('rental.applications.offer', $app->id), [
            'deposit_amount' => 300.00,
        ]);
        $res7->assertStatus(403);

        // Student 1 cannot submit payment slip for Student 2's application
        $slipFile = UploadedFile::fake()->create('slip.pdf', 100);
        $res8 = $this->actingAs($this->student1)->post(route('rental.applications.submit_deposit', $app->id), [
            'deposit_receipt' => $slipFile,
        ]);
        $res8->assertStatus(403);

        // Student 2 cannot submit payment slip for Student 1's tenancy
        $res9 = $this->actingAs($this->student2)->post(route('rent.ledger.submit_slip'), [
            'room_tenant_id' => $tenant->id,
            'billing_month' => '2026-11',
            'amount' => 400.00,
            'receipt_slip' => $slipFile,
        ]);
        $res9->assertStatus(403);

        // Admin user CAN view contract
        $adminContractRes = $this->actingAs($this->adminUser)->get(route('rental.applications.contract', $app->id));
        $adminContractRes->assertStatus(200);
    }
}
