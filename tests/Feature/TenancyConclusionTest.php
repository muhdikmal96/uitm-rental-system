<?php

namespace Tests\Feature;

use App\Models\LifestyleProfile;
use App\Models\MonthlyRentRecord;
use App\Models\Property;
use App\Models\PropertyRoom;
use App\Models\RentalApplication;
use App\Models\RoomTenant;
use App\Models\User;
use App\Services\TenancyConclusionService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TenancyConclusionTest extends TestCase
{
    use RefreshDatabase;

    private function createVerifiedLandlord(string $email = 'landlord@example.com'): User
    {
        return User::factory()->create([
            'role' => 'landlord',
            'email' => $email,
            'is_identity_verified' => true,
            'verification_status' => 'verified',
        ]);
    }

    private function createStudent(string $email, string $gender = 'Male'): User
    {
        return User::factory()->create([
            'role' => 'student',
            'email' => $email,
            'gender' => $gender,
        ]);
    }

    private function createVerifiedProperty(User $landlord, string $genderPref = 'Male Only'): Property
    {
        return Property::create([
            'user_id' => $landlord->id,
            'title' => 'Jasin Harmoni Residence',
            'address' => 'No 12, Taman Harmoni, 77300 Merlimau, Melaka',
            'monthly_rent' => 600,
            'distance_km' => 2.5,
            'room_count' => 1,
            'furnishing' => 'Fully Furnished',
            'gender_preference' => $genderPref,
            'status' => 'verified',
            'bank_name' => 'Maybank',
            'bank_account_number' => '1234567890',
            'bank_account_holder' => $landlord->name,
            'allowed_tenancy_durations' => [6, 12],
        ]);
    }

    public function test_automatic_expiry_respects_inclusive_end_date_local_midnight_and_utc_boundary(): void
    {
        $landlord = $this->createVerifiedLandlord();
        $property = $this->createVerifiedProperty($landlord);
        $room = PropertyRoom::create([
            'property_id' => $property->id,
            'room_name' => 'Room A',
            'capacity' => 2,
            'is_private' => false,
        ]);

        $student = $this->createStudent('boundary@student.uitm.edu.my');
        $tenancy = RoomTenant::create([
            'property_room_id' => $room->id,
            'user_id' => $student->id,
            'share_count' => 1,
            'status' => 'active',
            'term_months' => 6,
            'start_date' => '2026-07-01',
            'end_date' => '2026-12-31',
        ]);

        // 2026-12-31 15:59:59 UTC == 2026-12-31 23:59:59 Asia/Kuala_Lumpur (still inclusive last day)
        Carbon::setTestNow(Carbon::create(2026, 12, 31, 15, 59, 59, 'UTC'));
        $this->artisan('tenancies:conclude-expired')->assertExitCode(0);
        $tenancy->refresh();
        $this->assertTrue($tenancy->isActive());
        $this->assertNull($tenancy->concluded_at);

        // 2026-12-31 16:00:00 UTC == 2027-01-01 00:00:00 Asia/Kuala_Lumpur (exact local midnight)
        Carbon::setTestNow(Carbon::create(2026, 12, 31, 16, 0, 0, 'UTC'));
        $this->artisan('tenancies:conclude-expired')->assertExitCode(0);
        $tenancy->refresh();
        $this->assertTrue($tenancy->isConcluded());
        $this->assertSame(RoomTenant::CONCLUSION_AUTOMATIC, $tenancy->conclusion_type);
        $this->assertNull($tenancy->concluded_by);
        $this->assertNotEmpty($tenancy->conclusion_reason);
        $this->assertNotNull($tenancy->concluded_at);
        $this->assertSame('2026-07-01', $tenancy->start_date->format('Y-m-d'));
        $this->assertSame('2026-12-31', $tenancy->end_date->format('Y-m-d'));

        $firstConcludedAt = $tenancy->concluded_at->toIso8601String();

        // Repeated execution is idempotent
        Carbon::setTestNow(Carbon::create(2027, 1, 2, 0, 5, 0, 'Asia/Kuala_Lumpur'));
        $this->artisan('tenancies:conclude-expired')->assertExitCode(0);
        $tenancy->refresh();
        $this->assertSame($firstConcludedAt, $tenancy->concluded_at->toIso8601String());

        Carbon::setTestNow();
    }

    public function test_automatic_expiry_catches_up_missed_runs_skips_anomalies_without_pii_and_preserves_concluded(): void
    {
        $landlord = $this->createVerifiedLandlord();
        $property = $this->createVerifiedProperty($landlord);
        $room = PropertyRoom::create([
            'property_id' => $property->id,
            'room_name' => 'Room B',
            'capacity' => 4,
            'is_private' => false,
        ]);

        $missedStudent = $this->createStudent('missed@student.uitm.edu.my');
        $missingDateStudent = $this->createStudent('missingdate@student.uitm.edu.my');
        $inconsistentStudent = $this->createStudent('inconsistent@student.uitm.edu.my');
        $alreadyConcludedStudent = $this->createStudent('already@student.uitm.edu.my');

        $missedTenancy = RoomTenant::create([
            'property_room_id' => $room->id,
            'user_id' => $missedStudent->id,
            'status' => 'active',
            'term_months' => 6,
            'start_date' => '2026-06-01',
            'end_date' => '2026-11-30',
        ]);

        $missingDateTenancy = RoomTenant::create([
            'property_room_id' => $room->id,
            'user_id' => $missingDateStudent->id,
            'status' => 'active',
            'term_months' => 6,
            'start_date' => '2026-06-01',
            'end_date' => null,
        ]);

        $inconsistentTenancy = RoomTenant::create([
            'property_room_id' => $room->id,
            'user_id' => $inconsistentStudent->id,
            'status' => 'active',
            'term_months' => 6,
            'start_date' => '2026-12-15',
            'end_date' => '2026-12-01',
        ]);

        $originalConcludedAt = Carbon::create(2026, 11, 15, 10, 0, 0, 'Asia/Kuala_Lumpur');
        $alreadyConcluded = RoomTenant::create([
            'property_room_id' => $room->id,
            'user_id' => $alreadyConcludedStudent->id,
            'status' => 'concluded',
            'term_months' => 6,
            'start_date' => '2026-05-01',
            'end_date' => '2026-10-31',
            'concluded_at' => $originalConcludedAt,
            'conclusion_type' => RoomTenant::CONCLUSION_MANUAL,
            'conclusion_reason' => 'Original manual reason',
            'concluded_by' => $landlord->id,
        ]);

        Carbon::setTestNow(Carbon::create(2026, 12, 13, 12, 0, 0, 'Asia/Kuala_Lumpur'));

        $exitCode = Artisan::call('tenancies:conclude-expired', ['--batch-size' => 1]);
        $output = Artisan::output();

        $this->assertSame(0, $exitCode);
        $this->assertStringContainsString('Anomalies skipped without personal data', $output);
        $this->assertStringNotContainsString($missingDateStudent->email, $output);
        $this->assertStringNotContainsString($missingDateStudent->name, $output);
        $this->assertStringNotContainsString($inconsistentStudent->email, $output);

        $this->assertTrue($missedTenancy->fresh()->isConcluded());
        $this->assertSame(RoomTenant::CONCLUSION_AUTOMATIC, $missedTenancy->fresh()->conclusion_type);
        $this->assertTrue($missingDateTenancy->fresh()->isActive());
        $this->assertTrue($inconsistentTenancy->fresh()->isActive());

        $alreadyConcluded->refresh();
        $this->assertSame(RoomTenant::CONCLUSION_MANUAL, $alreadyConcluded->conclusion_type);
        $this->assertSame('Original manual reason', $alreadyConcluded->conclusion_reason);
        $this->assertSame($landlord->id, $alreadyConcluded->concluded_by);
        $this->assertSame($originalConcludedAt->toIso8601String(), $alreadyConcluded->concluded_at->toIso8601String());

        Carbon::setTestNow();
    }

    public function test_manual_conclusion_authorization_validation_early_departure_and_stale_conflicts(): void
    {
        $owner = $this->createVerifiedLandlord('owner@example.com');
        $otherLandlord = $this->createVerifiedLandlord('other@example.com');
        $admin = User::factory()->create(['role' => 'admin', 'email' => 'admin@example.com']);
        $student = $this->createStudent('early@student.uitm.edu.my');
        $otherStudent = $this->createStudent('otherstudent@student.uitm.edu.my');

        $property = $this->createVerifiedProperty($owner);
        $room = PropertyRoom::create([
            'property_id' => $property->id,
            'room_name' => 'Master Room',
            'capacity' => 2,
            'is_private' => false,
        ]);

        $tenancy = RoomTenant::create([
            'property_room_id' => $room->id,
            'user_id' => $student->id,
            'share_count' => 1,
            'status' => 'active',
            'term_months' => 6,
            'start_date' => '2026-10-01',
            'end_date' => '2027-03-31',
        ]);

        // Unauthenticated, student, and foreign landlord are rejected
        $this->delete(route('rooms.remove_tenant', $tenancy->id), ['reason' => 'Test', 'confirm_end_tenancy' => '1'])
            ->assertRedirect(route('login'));
        $this->actingAs($otherStudent)
            ->delete(route('rooms.remove_tenant', $tenancy->id), ['reason' => 'Test', 'confirm_end_tenancy' => '1'])
            ->assertForbidden();
        $this->actingAs($otherLandlord)
            ->delete(route('rooms.remove_tenant', $tenancy->id), ['reason' => 'Test', 'confirm_end_tenancy' => '1'])
            ->assertForbidden();

        // Missing, whitespace-only, and over-length reasons fail validation without concluding
        $this->actingAs($owner)
            ->delete(route('rooms.remove_tenant', $tenancy->id), ['confirm_end_tenancy' => '1'])
            ->assertSessionHasErrors('reason');
        $this->actingAs($owner)
            ->delete(route('rooms.remove_tenant', $tenancy->id), ['reason' => '   ', 'confirm_end_tenancy' => '1'])
            ->assertSessionHasErrors('reason');
        $this->actingAs($owner)
            ->delete(route('rooms.remove_tenant', $tenancy->id), ['reason' => str_repeat('a', 501), 'confirm_end_tenancy' => '1'])
            ->assertSessionHasErrors('reason');
        $this->assertTrue($tenancy->fresh()->isActive());

        // Early departure preserves immutable start_date and end_date and records manual metadata
        Carbon::setTestNow(Carbon::create(2026, 12, 13, 14, 0, 0, 'Asia/Kuala_Lumpur'));
        $this->actingAs($owner)
            ->delete(route('rooms.remove_tenant', $tenancy->id), [
                'reason' => '  Student received campus hostel placement  ',
                'confirm_end_tenancy' => '1',
            ])
            ->assertSessionHas('success');

        $tenancy->refresh();
        $this->assertTrue($tenancy->isConcluded());
        $this->assertSame(RoomTenant::CONCLUSION_MANUAL, $tenancy->conclusion_type);
        $this->assertSame('Student received campus hostel placement', $tenancy->conclusion_reason);
        $this->assertSame($owner->id, $tenancy->concluded_by);
        $this->assertSame('2026-10-01', $tenancy->start_date->format('Y-m-d'));
        $this->assertSame('2027-03-31', $tenancy->end_date->format('Y-m-d'));

        // Stale manual retry by admin does not overwrite metadata
        $this->actingAs($admin)
            ->delete(route('rooms.remove_tenant', $tenancy->id), ['reason' => 'Duplicate retry', 'confirm_end_tenancy' => '1'])
            ->assertSessionHas('error');
        $tenancy->refresh();
        $this->assertSame($owner->id, $tenancy->concluded_by);
        $this->assertSame('Student received campus hostel placement', $tenancy->conclusion_reason);

        // Stale manual request after automatic expiry does not overwrite automatic metadata
        $autoStudent = $this->createStudent('auto2@student.uitm.edu.my');
        $autoTenancy = RoomTenant::create([
            'property_room_id' => $room->id,
            'user_id' => $autoStudent->id,
            'status' => 'active',
            'term_months' => 6,
            'start_date' => '2026-05-01',
            'end_date' => '2026-10-31',
        ]);
        $this->artisan('tenancies:conclude-expired')->assertExitCode(0);
        $this->actingAs($admin)
            ->delete(route('rooms.remove_tenant', $autoTenancy->id), ['reason' => 'Late manual click', 'confirm_end_tenancy' => '1'])
            ->assertSessionHas('error');
        $autoTenancy->refresh();
        $this->assertSame(RoomTenant::CONCLUSION_AUTOMATIC, $autoTenancy->conclusion_type);
        $this->assertNull($autoTenancy->concluded_by);

        Carbon::setTestNow();
    }

    public function test_multiple_occupants_privacy_lifestyle_evidence_replacement_and_archive_after_conclusion(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 13, 14, 0, 0, 'Asia/Kuala_Lumpur'));
        Storage::fake(private_storage_disk());

        try {

        $landlord = $this->createVerifiedLandlord();
        $property = $this->createVerifiedProperty($landlord, 'male');
        $sharedRoom = PropertyRoom::create([
            'property_id' => $property->id,
            'room_name' => 'Shared Room',
            'capacity' => 2,
            'is_private' => false,
        ]);
        $privateRoom = PropertyRoom::create([
            'property_id' => $property->id,
            'room_name' => 'Private Room',
            'capacity' => 2,
            'is_private' => true,
        ]);

        $studentA = $this->createStudent('studenta@student.uitm.edu.my');
        $studentB = $this->createStudent('studentb@student.uitm.edu.my');
        $studentPriv = $this->createStudent('studentpriv@student.uitm.edu.my');
        $replacement = $this->createStudent('replacement@student.uitm.edu.my');

        $profileA = LifestyleProfile::create([
            'user_id' => $studentA->id,
            'property_room_id' => $sharedRoom->id,
            'gender' => 'male',
            'sleeping_routine' => 'early_bird',
            'cleanliness_level' => 'strict',
            'smoking_vaping' => 'strictly_no',
            'guest_policy' => 'same_gender',
        ]);
        $profileB = LifestyleProfile::create([
            'user_id' => $studentB->id,
            'property_room_id' => $sharedRoom->id,
            'gender' => 'male',
            'sleeping_routine' => 'early_bird',
            'cleanliness_level' => 'strict',
            'smoking_vaping' => 'strictly_no',
            'guest_policy' => 'same_gender',
        ]);
        $profilePriv = LifestyleProfile::create([
            'user_id' => $studentPriv->id,
            'property_room_id' => $privateRoom->id,
            'gender' => 'male',
            'sleeping_routine' => 'early_bird',
            'cleanliness_level' => 'strict',
            'smoking_vaping' => 'strictly_no',
            'guest_policy' => 'same_gender',
        ]);

        $receiptPath = 'deposits/receipt_a.pdf';
        $receiptBytes = "%PDF-1.4\nDeposit Evidence A\n%%EOF";
        Storage::disk(private_storage_disk())->put($receiptPath, $receiptBytes);

        $appA = RentalApplication::forceCreate([
            'student_id' => $studentA->id,
            'room_id' => $sharedRoom->id,
            'status' => 'approved',
            'is_private' => false,
            'term_months' => 6,
            'check_in_date' => '2026-10-01',
            'check_out_date' => '2027-03-31',
            'contract_terms' => 'Fixed 6-month tenancy agreement',
            'deposit_amount' => 300.00,
            'deposit_receipt' => $receiptPath,
            'student_agreed_at' => now()->subDays(10),
            'student_signature_name' => 'Student A Signature',
        ]);

        $tenancyA = RoomTenant::create([
            'property_room_id' => $sharedRoom->id,
            'user_id' => $studentA->id,
            'share_count' => 1,
            'status' => 'active',
            'term_months' => 6,
            'start_date' => '2026-10-01',
            'end_date' => '2027-03-31',
        ]);
        $tenancyB = RoomTenant::create([
            'property_room_id' => $sharedRoom->id,
            'user_id' => $studentB->id,
            'share_count' => 1,
            'status' => 'active',
            'term_months' => 6,
            'start_date' => '2026-10-01',
            'end_date' => '2027-03-31',
        ]);
        $tenancyPriv = RoomTenant::create([
            'property_room_id' => $privateRoom->id,
            'user_id' => $studentPriv->id,
            'share_count' => 2,
            'status' => 'active',
            'term_months' => 6,
            'start_date' => '2026-10-01',
            'end_date' => '2027-03-31',
        ]);

        $rentRecordA = MonthlyRentRecord::create([
            'room_tenant_id' => $tenancyA->id,
            'billing_month' => '2026-10',
            'amount' => 150.00,
            'status' => 'paid',
            'receipt_slip' => $receiptPath,
        ]);

        // Conclude Tenant A while Tenant B remains active
        $this->actingAs($landlord)
            ->delete(route('rooms.remove_tenant', $tenancyA->id), ['reason' => 'Early checkout', 'confirm_end_tenancy' => '1'])
            ->assertSessionHas('success');

        $this->assertNull($profileA->fresh()->property_room_id);
        $this->assertSame($sharedRoom->id, $profileB->fresh()->property_room_id);
        $this->assertEquals(1, $sharedRoom->fresh()->vacancies_count);

        // Preserved application, signed terms, deposit, monthly record, and actual receipt bytes
        $appA->refresh();
        $this->assertSame('Fixed 6-month tenancy agreement', $appA->contract_terms);
        $this->assertEquals(300.00, (float) $appA->deposit_amount);
        $this->assertNotNull($appA->student_agreed_at);
        $this->assertSame('Student A Signature', $appA->student_signature_name);
        $this->assertDatabaseHas('monthly_rent_records', ['id' => $rentRecordA->id, 'amount' => 150.00]);
        $this->assertSame($receiptBytes, Storage::disk(private_storage_disk())->get($receiptPath));

        // Student A's accommodation page shows Tenancy Concluded (not Active Resident)
        $studentView = $this->actingAs($studentA)->get(route('student.accommodation'));
        $studentView->assertOk();
        $studentView->assertDontSee('Active Resident');
        $studentView->assertSee('Tenancy Concluded');

        // Replacement applies through existing online flow
        $this->assertFalse(Route::has('rooms.assign_tenant'));
        $this->actingAs($replacement)
            ->post(route('rental.applications.store'), [
                'room_id' => $sharedRoom->id,
                'term_months' => 6,
                'check_in_date' => '2027-01-01',
            ])
            ->assertSessionHas('success');

        // Concluding private room occupant resets is_private to false
        $this->actingAs($landlord)
            ->delete(route('rooms.remove_tenant', $tenancyPriv->id), ['reason' => 'End of term', 'confirm_end_tenancy' => '1'])
            ->assertSessionHas('success');

        $privateRoom->refresh();
        $this->assertFalse((bool) $privateRoom->is_private);
        $this->assertNull($profilePriv->fresh()->property_room_id);
        $this->assertEquals(2, $privateRoom->vacancies_count);

        // Room can be archived after all active occupants conclude (with matching approved app + concluded tenancy)
        RentalApplication::create([
            'student_id' => $studentPriv->id,
            'room_id' => $privateRoom->id,
            'status' => 'approved',
            'is_private' => true,
            'term_months' => 6,
            'check_in_date' => '2026-10-01',
            'check_out_date' => '2027-03-31',
        ]);
        $this->actingAs($landlord)
            ->post(route('rooms.archive', $privateRoom->id))
            ->assertSessionHas('success');
        $this->assertTrue($privateRoom->fresh()->isArchived());
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_rollback_on_failure_and_preserves_newer_lifestyle_assignment(): void
    {
        $landlord = $this->createVerifiedLandlord();
        $property = $this->createVerifiedProperty($landlord);
        $room1 = PropertyRoom::create([
            'property_id' => $property->id,
            'room_name' => 'Room 1',
            'capacity' => 1,
            'is_private' => true,
        ]);
        $room2 = PropertyRoom::create([
            'property_id' => $property->id,
            'room_name' => 'Room 2',
            'capacity' => 1,
            'is_private' => false,
        ]);

        $student = $this->createStudent('rollback@student.uitm.edu.my');
        $tenancy1 = RoomTenant::create([
            'property_room_id' => $room1->id,
            'user_id' => $student->id,
            'status' => 'active',
            'term_months' => 6,
            'start_date' => '2026-06-01',
            'end_date' => '2026-11-30',
        ]);

        // Rollback after a write: exception on PropertyRoom::updating (after room_tenants was written) rolls back tenancy & lifestyle
        $profileRoom1 = LifestyleProfile::create([
            'user_id' => $student->id,
            'property_room_id' => $room1->id,
            'gender' => 'male',
            'sleeping_routine' => 'early_bird',
            'cleanliness_level' => 'strict',
            'smoking_vaping' => 'strictly_no',
            'guest_policy' => 'same_gender',
        ]);
        PropertyRoom::updating(function () {
            throw new \RuntimeException('Simulated room update failure after tenancy write');
        });
        try {
            app(TenancyConclusionService::class)->concludeManually($tenancy1, $landlord, 'Post-write rollback test');
            $this->fail('Expected RuntimeException was not thrown.');
        } catch (\RuntimeException $e) {
            $this->assertSame('Simulated room update failure after tenancy write', $e->getMessage());
        } finally {
            PropertyRoom::flushEventListeners();
        }
        $this->assertTrue($tenancy1->fresh()->isActive());
        $this->assertNull($tenancy1->fresh()->concluded_at);
        $this->assertSame($room1->id, $profileRoom1->fresh()->property_room_id);
        $profileRoom1->delete();

        // Simulate profile already linked to a newer room (Room 2)
        $profile = LifestyleProfile::create([
            'user_id' => $student->id,
            'property_room_id' => $room2->id,
            'gender' => 'male',
            'sleeping_routine' => 'early_bird',
            'cleanliness_level' => 'strict',
            'smoking_vaping' => 'strictly_no',
            'guest_policy' => 'same_gender',
        ]);

        // Rollback test: exception inside updating event leaves tenancy active and room1 private
        RoomTenant::updating(function () {
            throw new \RuntimeException('Simulated DB failure');
        });

        try {
            app(TenancyConclusionService::class)->concludeManually($tenancy1, $landlord, 'Rollback test');
            $this->fail('Expected RuntimeException was not thrown.');
        } catch (\RuntimeException $e) {
            $this->assertSame('Simulated DB failure', $e->getMessage());
        } finally {
            RoomTenant::flushEventListeners();
        }

        $this->assertTrue($tenancy1->fresh()->isActive());
        $this->assertTrue((bool) $room1->fresh()->is_private);
        $this->assertSame($room2->id, $profile->fresh()->property_room_id);

        // Successful conclusion of Room 1 does NOT clear Room 2's newer lifestyle link
        app(TenancyConclusionService::class)->concludeManually($tenancy1, $landlord, 'Valid conclusion');
        $this->assertTrue($tenancy1->fresh()->isConcluded());
        $this->assertFalse((bool) $room1->fresh()->is_private);
        $this->assertSame($room2->id, $profile->fresh()->property_room_id);
    }

    public function test_gender_lock_and_landlord_view_wording_after_conclusion(): void
    {
        $landlord = $this->createVerifiedLandlord();
        $property = $this->createVerifiedProperty($landlord, 'male');
        $room = PropertyRoom::create([
            'property_id' => $property->id,
            'room_name' => 'Room G',
            'capacity' => 2,
            'is_private' => false,
        ]);
        $student = $this->createStudent('gender@student.uitm.edu.my');
        $tenancy = RoomTenant::create([
            'property_room_id' => $room->id,
            'user_id' => $student->id,
            'status' => 'active',
            'term_months' => 6,
            'start_date' => '2026-10-01',
            'end_date' => '2027-03-31',
        ]);

        $landlordView = $this->actingAs($landlord)->get(route('landlord.properties'));
        $landlordView->assertOk();
        $landlordView->assertSee('End Tenancy');
        $landlordView->assertSee('Confirm End Tenancy');
        $landlordView->assertSee('deposit refund or forfeiture is settled directly');
        $landlordView->assertDontSee('Checkout / Remove');

        $this->actingAs($landlord)
            ->delete(route('rooms.remove_tenant', $tenancy->id), ['reason' => 'Completed stay', 'confirm_end_tenancy' => '1'])
            ->assertSessionHas('success');

        // Active tenants count is now 0, so gender lock is released
        $this->assertEquals(0, $property->activeTenants()->count());
    }

    public function test_migration_preserves_existing_rows_with_nullable_conclusion_metadata(): void
    {
        $landlord = $this->createVerifiedLandlord();
        $property = $this->createVerifiedProperty($landlord);
        $room = PropertyRoom::create([
            'property_id' => $property->id,
            'room_name' => 'Legacy Room',
            'capacity' => 2,
            'is_private' => false,
        ]);
        $student = $this->createStudent('legacy@student.uitm.edu.my');

        $this->artisan('migrate:rollback', [
            '--path' => 'database/migrations/2026_12_13_224500_add_conclusion_metadata_to_room_tenants_table.php',
        ])->assertExitCode(0);

        $legacyId = DB::table('room_tenants')->insertGetId([
            'property_room_id' => $room->id,
            'user_id' => $student->id,
            'share_count' => 1,
            'status' => 'concluded',
            'term_months' => 6,
            'start_date' => '2026-01-01',
            'end_date' => '2026-06-30',
            'concluded_at' => '2026-06-30 12:00:00',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->artisan('migrate', [
            '--path' => 'database/migrations/2026_12_13_224500_add_conclusion_metadata_to_room_tenants_table.php',
        ])->assertExitCode(0);

        $row = DB::table('room_tenants')->where('id', $legacyId)->first();
        $this->assertNotNull($row);
        $this->assertSame('concluded', $row->status);
        $this->assertSame('2026-06-30 12:00:00', $row->concluded_at);
        $this->assertNull($row->conclusion_type);
        $this->assertNull($row->conclusion_reason);
        $this->assertNull($row->concluded_by);
    }

    public function test_c1_01_migration_preserves_repeat_stays_and_monthly_child_in_both_directions(): void
    {
        $landlord = $this->createVerifiedLandlord();
        $property = $this->createVerifiedProperty($landlord);
        $room = PropertyRoom::create([
            'property_id' => $property->id,
            'room_name' => 'Repeat Stay Room',
            'capacity' => 2,
            'is_private' => false,
        ]);
        $student = $this->createStudent('repeatmig@student.uitm.edu.my');

        $this->artisan('migrate:rollback', [
            '--path' => 'database/migrations/2026_12_13_224500_add_conclusion_metadata_to_room_tenants_table.php',
        ])->assertExitCode(0);

        $concludedId = DB::table('room_tenants')->insertGetId([
            'property_room_id' => $room->id,
            'user_id' => $student->id,
            'share_count' => 1,
            'status' => 'concluded',
            'term_months' => 6,
            'start_date' => '2026-01-01',
            'end_date' => '2026-06-30',
            'concluded_at' => '2026-06-30 12:00:00',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $activeId = DB::table('room_tenants')->insertGetId([
            'property_room_id' => $room->id,
            'user_id' => $student->id,
            'share_count' => 1,
            'status' => 'active',
            'term_months' => 6,
            'start_date' => '2026-07-01',
            'end_date' => '2026-12-31',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $monthlyId = DB::table('monthly_rent_records')->insertGetId([
            'room_tenant_id' => $concludedId,
            'billing_month' => '2026-02',
            'amount' => 300.00,
            'status' => 'paid',
            'receipt_slip' => 'receipts/feb.pdf',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->artisan('migrate', [
            '--path' => 'database/migrations/2026_12_13_224500_add_conclusion_metadata_to_room_tenants_table.php',
        ])->assertExitCode(0);

        $this->assertDatabaseHas('room_tenants', ['id' => $concludedId, 'status' => 'concluded']);
        $this->assertDatabaseHas('room_tenants', ['id' => $activeId, 'status' => 'active']);
        $this->assertDatabaseHas('monthly_rent_records', ['id' => $monthlyId, 'room_tenant_id' => $concludedId, 'receipt_slip' => 'receipts/feb.pdf']);
    }

    public function test_c1_02_stale_moved_room_rejected_and_unused_model_writer_removed(): void
    {
        $ownerA = $this->createVerifiedLandlord('ownera@example.com');
        $ownerB = $this->createVerifiedLandlord('ownerb@example.com');
        $propA = $this->createVerifiedProperty($ownerA);
        $propB = $this->createVerifiedProperty($ownerB);
        $roomA = PropertyRoom::create(['property_id' => $propA->id, 'room_name' => 'Room A', 'capacity' => 2, 'is_private' => false]);
        $roomB = PropertyRoom::create(['property_id' => $propB->id, 'room_name' => 'Room B', 'capacity' => 2, 'is_private' => false]);
        $student = $this->createStudent('moved@student.uitm.edu.my');

        $tenancy = RoomTenant::create([
            'property_room_id' => $roomA->id,
            'user_id' => $student->id,
            'status' => 'active',
            'term_months' => 6,
            'start_date' => '2026-07-01',
            'end_date' => '2026-12-31',
        ]);

        // Simulate tenancy moving to ownerB's room after $tenancy instance was loaded
        DB::table('room_tenants')->where('id', $tenancy->id)->update(['property_room_id' => $roomB->id]);

        $result = app(TenancyConclusionService::class)->concludeManually($tenancy, $ownerA, 'Stale room attempt');
        $this->assertSame('stale_association', $result['outcome']);
        $this->assertTrue($tenancy->fresh()->isActive());
        $this->assertFalse(method_exists(RoomTenant::class, 'concludeTenancy'));
    }

    public function test_c1_03_null_start_excluded_and_anomalies_do_not_consume_max_records(): void
    {
        $landlord = $this->createVerifiedLandlord();
        $property = $this->createVerifiedProperty($landlord);
        $room = PropertyRoom::create(['property_id' => $property->id, 'room_name' => 'Room C3', 'capacity' => 4, 'is_private' => false]);

        $nullStartStudent = $this->createStudent('nullstart@student.uitm.edu.my');
        $reversedStudent = $this->createStudent('reversed@student.uitm.edu.my');
        $validStudent = $this->createStudent('valid@student.uitm.edu.my');

        $nullStart = RoomTenant::create([
            'property_room_id' => $room->id,
            'user_id' => $nullStartStudent->id,
            'status' => 'active',
            'term_months' => 6,
            'start_date' => null,
            'end_date' => '2026-11-30',
        ]);
        $reversed = RoomTenant::create([
            'property_room_id' => $room->id,
            'user_id' => $reversedStudent->id,
            'status' => 'active',
            'term_months' => 6,
            'start_date' => '2026-12-10',
            'end_date' => '2026-12-01',
        ]);
        $valid = RoomTenant::create([
            'property_room_id' => $room->id,
            'user_id' => $validStudent->id,
            'status' => 'active',
            'term_months' => 6,
            'start_date' => '2026-06-01',
            'end_date' => '2026-11-30',
        ]);

        Carbon::setTestNow(Carbon::create(2026, 12, 13, 12, 0, 0, 'Asia/Kuala_Lumpur'));
        $this->artisan('tenancies:conclude-expired', ['--max-records' => 1])->assertExitCode(0);

        $this->assertTrue($nullStart->fresh()->isActive());
        $this->assertTrue($reversed->fresh()->isActive());
        $this->assertTrue($valid->fresh()->isConcluded());
        Carbon::setTestNow();
    }

    public function test_c1_04_confirmation_required_server_side_and_repeat_stay_badges_accurate(): void
    {
        $landlord = $this->createVerifiedLandlord();
        $property = $this->createVerifiedProperty($landlord);
        $room = PropertyRoom::create(['property_id' => $property->id, 'room_name' => 'Room C4', 'capacity' => 2, 'is_private' => false]);
        $student = $this->createStudent('repeatbadge@student.uitm.edu.my');

        $activeTenancy = RoomTenant::create([
            'property_room_id' => $room->id,
            'user_id' => $student->id,
            'status' => 'active',
            'term_months' => 6,
            'start_date' => '2027-01-01',
            'end_date' => '2027-06-30',
        ]);

        // Missing or false confirmation must fail validation
        $this->actingAs($landlord)
            ->delete(route('rooms.remove_tenant', $activeTenancy->id), ['reason' => 'Valid reason'])
            ->assertSessionHasErrors('confirm_end_tenancy');
        $this->actingAs($landlord)
            ->delete(route('rooms.remove_tenant', $activeTenancy->id), [
                'reason' => 'Valid reason',
                'confirm_end_tenancy' => '0',
            ])
            ->assertSessionHasErrors('confirm_end_tenancy');
        $this->assertTrue($activeTenancy->fresh()->isActive());

        // Repeat stay: 1 concluded + 1 active for same student & room
        RoomTenant::create([
            'property_room_id' => $room->id,
            'user_id' => $student->id,
            'status' => 'concluded',
            'term_months' => 6,
            'start_date' => '2026-06-01',
            'end_date' => '2026-11-30',
            'concluded_at' => now()->subDays(10),
        ]);
        RentalApplication::create([
            'student_id' => $student->id,
            'room_id' => $room->id,
            'status' => 'approved',
            'is_private' => false,
            'term_months' => 6,
            'check_in_date' => '2026-06-01',
            'check_out_date' => '2026-11-30',
        ]);
        RentalApplication::create([
            'student_id' => $student->id,
            'room_id' => $room->id,
            'status' => 'approved',
            'is_private' => false,
            'term_months' => 6,
            'check_in_date' => '2027-01-01',
            'check_out_date' => '2027-06-30',
        ]);

        $resp = $this->actingAs($student)->get(route('student.accommodation'));
        $resp->assertOk();
        $this->assertSame(1, substr_count($resp->getContent(), 'Tenancy Active'));
        $this->assertSame(1, substr_count($resp->getContent(), 'Tenancy Concluded'));
    }

    public function test_c1_05_post_conclusion_matching_eligibility_and_gender_lock_release(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 13, 14, 0, 0, 'Asia/Kuala_Lumpur'));

        try {
        $landlord = $this->createVerifiedLandlord();
        $property = $this->createVerifiedProperty($landlord, 'Male Only');
        $room = PropertyRoom::create(['property_id' => $property->id, 'room_name' => 'Room C5', 'capacity' => 2, 'is_private' => false]);
        $student = $this->createStudent('eligible@student.uitm.edu.my', 'Male');
        $hostStudent = User::factory()->create([
            'name' => 'Compatible Host C5',
            'role' => 'student',
            'email' => 'hostc5@student.uitm.edu.my',
            'gender' => 'Male',
        ]);

        $tenancy = RoomTenant::create([
            'property_room_id' => $room->id,
            'user_id' => $student->id,
            'status' => 'active',
            'term_months' => 6,
            'start_date' => '2026-07-01',
            'end_date' => '2026-12-31',
        ]);
        LifestyleProfile::create([
            'user_id' => $student->id,
            'property_room_id' => $room->id,
            'gender' => 'male',
            'sleeping_routine' => 'early_bird',
            'cleanliness_level' => 'strict',
            'smoking_vaping' => 'strictly_no',
            'guest_policy' => 'same_gender',
        ]);

        // While active: cannot apply to another room, and property has active tenant
        $otherRoom = PropertyRoom::create(['property_id' => $property->id, 'room_name' => 'Room C5-2', 'capacity' => 2, 'is_private' => false]);
        RoomTenant::create([
            'property_room_id' => $otherRoom->id,
            'user_id' => $hostStudent->id,
            'status' => 'active',
            'term_months' => 6,
            'start_date' => '2026-07-01',
            'end_date' => '2026-12-31',
        ]);
        LifestyleProfile::create([
            'user_id' => $hostStudent->id,
            'property_room_id' => $otherRoom->id,
            'gender' => 'male',
            'sleeping_routine' => 'early_bird',
            'cleanliness_level' => 'strict',
            'smoking_vaping' => 'strictly_no',
            'guest_policy' => 'same_gender',
        ]);

        $this->actingAs($student)
            ->post(route('rental.applications.store'), ['room_id' => $otherRoom->id, 'term_months' => 6, 'check_in_date' => '2027-01-01'])
            ->assertSessionHas('error');

        // Conclude both tenancies with explicit confirmation
        $this->actingAs($landlord)
            ->delete(route('rooms.remove_tenant', $tenancy->id), [
                'reason' => 'Completed stay',
                'confirm_end_tenancy' => '1',
            ])
            ->assertSessionHas('success');

        // Post-conclusion: student transitions to unplaced searcher matching state, sees compatible host, and can apply
        $matchingResp = $this->actingAs($student)->get(route('housemates.index'));
        $matchingResp->assertOk();
        $matchingResp->assertViewHas('isHost', false);
        $matchingResp->assertViewHas('isFull', false);
        $matchingResp->assertSee('Compatible Host C5');
        $matchingResp->assertSee('% Match');

        $this->actingAs($student)
            ->post(route('rental.applications.store'), ['room_id' => $otherRoom->id, 'term_months' => 6, 'check_in_date' => '2027-01-01'])
            ->assertSessionHas('success');

        // Conclude hostStudent as well so property activeTenants count reaches 0 and gender lock releases
        $hostTenancy = RoomTenant::where('user_id', $hostStudent->id)->where('status', 'active')->firstOrFail();
        $this->actingAs($landlord)
            ->delete(route('rooms.remove_tenant', $hostTenancy->id), [
                'reason' => 'Host completed stay',
                'confirm_end_tenancy' => '1',
            ])
            ->assertSessionHas('success');

        $this->actingAs($landlord)
            ->put(route('landlord.properties.update', $property->id), [
                'title' => $property->title,
                'address' => $property->address,
                'monthly_rent' => 600,
                'distance_km' => 2.5,
                'room_count' => 1,
                'furnishing' => 'Fully Furnished',
                'gender_preference' => 'Female Only',
                'bank_name' => 'Maybank',
                'bank_account_number' => '1234567890',
                'bank_account_holder' => $landlord->name,
                'allowed_tenancy_durations' => [6, 12],
            ])
            ->assertRedirect(route('landlord.properties'));

        $this->assertSame('Female Only', $property->fresh()->gender_preference);
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_c2_01_invalid_and_malformed_calendar_dates_cannot_conclude_abort_or_consume_bounded_run(): void
    {
        $landlord = $this->createVerifiedLandlord();
        $property = $this->createVerifiedProperty($landlord);
        $room = PropertyRoom::create(['property_id' => $property->id, 'room_name' => 'Room C2-01', 'capacity' => 4, 'is_private' => false]);

        $validStudent = $this->createStudent('c2valid@student.uitm.edu.my');
        $validTenancy = RoomTenant::create([
            'property_room_id' => $room->id,
            'user_id' => $validStudent->id,
            'status' => 'active',
            'term_months' => 6,
            'start_date' => '2026-01-01',
            'end_date' => '2026-06-30',
        ]);

        if (DB::connection()->getDriverName() === 'sqlite') {
            $impossibleStudent = $this->createStudent('impossible@student.uitm.edu.my');
            $malformedStudent = $this->createStudent('malformed@student.uitm.edu.my');

            // Insert invalid-date rows ahead of a valid expired row
            $impossibleId = DB::table('room_tenants')->insertGetId([
                'property_room_id' => $room->id,
                'user_id' => $impossibleStudent->id,
                'share_count' => 1,
                'status' => 'active',
                'term_months' => 6,
                'start_date' => '2026-01-01',
                'end_date' => '2026-02-30',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $malformedId = DB::table('room_tenants')->insertGetId([
                'property_room_id' => $room->id,
                'user_id' => $malformedStudent->id,
                'share_count' => 1,
                'status' => 'active',
                'term_months' => 6,
                'start_date' => '2026-01-01',
                'end_date' => 'not-a-date',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Move valid row after the invalid rows by creating a fresh valid row with higher ID
            $validTenancy->delete();
            $validTenancy = RoomTenant::create([
                'property_room_id' => $room->id,
                'user_id' => $validStudent->id,
                'status' => 'active',
                'term_months' => 6,
                'start_date' => '2026-01-01',
                'end_date' => '2026-06-30',
            ]);

            Carbon::setTestNow(Carbon::create(2026, 12, 13, 12, 0, 0, 'Asia/Kuala_Lumpur'));

            // Direct service check under lock must skip invalid dates without throwing or concluding
            $impossibleModel = RoomTenant::findOrFail($impossibleId);
            $directImpossible = app(TenancyConclusionService::class)->concludeAutomatically($impossibleModel, '2026-12-13');
            $this->assertSame('ineligible', $directImpossible['outcome']);
            $this->assertSame('invalid_dates', $directImpossible['reason']);

            $malformedModel = RoomTenant::findOrFail($malformedId);
            $directMalformed = app(TenancyConclusionService::class)->concludeAutomatically($malformedModel, '2026-12-13');
            $this->assertSame('ineligible', $directMalformed['outcome']);
            $this->assertSame('invalid_dates', $directMalformed['reason']);

            // Bounded run (--max-records=1 --batch-size=1) must not abort or be consumed by invalid rows ahead of valid row
            $exitCode = Artisan::call('tenancies:conclude-expired', ['--batch-size' => 1, '--max-records' => 1]);
            $output = Artisan::output();

            $this->assertSame(0, $exitCode);
            $this->assertStringContainsString('Anomalies skipped without personal data', $output);
            $this->assertStringNotContainsString($impossibleStudent->email, $output);
            $this->assertStringNotContainsString($malformedStudent->email, $output);

            $this->assertSame('active', DB::table('room_tenants')->where('id', $impossibleId)->value('status'));
            $this->assertSame('active', DB::table('room_tenants')->where('id', $malformedId)->value('status'));
            $this->assertTrue($validTenancy->fresh()->isConcluded());
        } else {
            // PostgreSQL date columns reject impossible/malformed dates at storage level; legitimate format still concludes
            $this->expectException(\Illuminate\Database\QueryException::class);
            try {
                DB::transaction(function () use ($room, $validStudent) {
                    DB::table('room_tenants')->insert([
                        'property_room_id' => $room->id,
                        'user_id' => $validStudent->id,
                        'share_count' => 1,
                        'status' => 'active',
                        'term_months' => 6,
                        'start_date' => '2026-01-01',
                        'end_date' => '2026-02-30',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                });
            } finally {
                Carbon::setTestNow(Carbon::create(2026, 12, 13, 12, 0, 0, 'Asia/Kuala_Lumpur'));
                $this->artisan('tenancies:conclude-expired', ['--batch-size' => 1, '--max-records' => 1])->assertExitCode(0);
                $this->assertTrue($validTenancy->fresh()->isConcluded());
                Carbon::setTestNow();
            }
        }

        Carbon::setTestNow();
    }

    public function test_c2_02_approved_application_status_requires_unique_evidence_across_active_and_concluded(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 13, 12, 0, 0, 'Asia/Kuala_Lumpur'));

        try {
            $landlord = $this->createVerifiedLandlord();
            $property = $this->createVerifiedProperty($landlord);
            $roomCollision = PropertyRoom::create(['property_id' => $property->id, 'room_name' => 'Room Collision', 'capacity' => 2, 'is_private' => false]);
            $roomDup = PropertyRoom::create(['property_id' => $property->id, 'room_name' => 'Room Dup', 'capacity' => 2, 'is_private' => false]);
            $roomRepeat = PropertyRoom::create(['property_id' => $property->id, 'room_name' => 'Room Repeat', 'capacity' => 2, 'is_private' => false]);

            // 1. Collision: 1 active + 1 concluded for same student, room, and dates
            $collisionStudent = $this->createStudent('collision@student.uitm.edu.my');
            RoomTenant::create([
                'property_room_id' => $roomCollision->id,
                'user_id' => $collisionStudent->id,
                'status' => 'active',
                'term_months' => 6,
                'start_date' => '2026-01-01',
                'end_date' => '2026-06-30',
            ]);
            RoomTenant::create([
                'property_room_id' => $roomCollision->id,
                'user_id' => $collisionStudent->id,
                'status' => 'concluded',
                'term_months' => 6,
                'start_date' => '2026-01-01',
                'end_date' => '2026-06-30',
                'concluded_at' => now()->subDays(5),
            ]);
            RentalApplication::create([
                'student_id' => $collisionStudent->id,
                'room_id' => $roomCollision->id,
                'status' => 'approved',
                'is_private' => false,
                'term_months' => 6,
                'check_in_date' => '2026-01-01',
                'check_out_date' => '2026-06-30',
            ]);

            $collisionResp = $this->actingAs($collisionStudent)->get(route('student.accommodation'));
            $collisionResp->assertOk();
            $collisionResp->assertSee('Approved (Status Unavailable)');
            $collisionResp->assertDontSee('Tenancy Active');
            $collisionResp->assertDontSee('Tenancy Concluded');

            // 2. Unmatched approved application
            $unmatchedStudent = $this->createStudent('unmatched@student.uitm.edu.my');
            RentalApplication::create([
                'student_id' => $unmatchedStudent->id,
                'room_id' => $roomCollision->id,
                'status' => 'approved',
                'is_private' => false,
                'term_months' => 6,
                'check_in_date' => '2026-01-01',
                'check_out_date' => '2026-06-30',
            ]);
            $unmatchedResp = $this->actingAs($unmatchedStudent)->get(route('student.accommodation'));
            $unmatchedResp->assertOk();
            $unmatchedResp->assertSee('Approved (Status Unavailable)');
            $unmatchedResp->assertDontSee('Tenancy Active');
            $unmatchedResp->assertDontSee('Tenancy Concluded');

            // 3. Duplicate claims: 2 approved applications claiming the exact same concluded tenancy
            $dupStudent = $this->createStudent('dupclaims@student.uitm.edu.my');
            RoomTenant::create([
                'property_room_id' => $roomDup->id,
                'user_id' => $dupStudent->id,
                'status' => 'concluded',
                'term_months' => 6,
                'start_date' => '2026-01-01',
                'end_date' => '2026-06-30',
                'concluded_at' => now()->subDays(5),
            ]);
            RentalApplication::create([
                'student_id' => $dupStudent->id,
                'room_id' => $roomDup->id,
                'status' => 'approved',
                'is_private' => false,
                'term_months' => 6,
                'check_in_date' => '2026-01-01',
                'check_out_date' => '2026-06-30',
            ]);
            RentalApplication::create([
                'student_id' => $dupStudent->id,
                'room_id' => $roomDup->id,
                'status' => 'approved',
                'is_private' => false,
                'term_months' => 6,
                'check_in_date' => '2026-01-01',
                'check_out_date' => '2026-06-30',
            ]);

            $dupResp = $this->actingAs($dupStudent)->get(route('student.accommodation'));
            $dupResp->assertOk();
            $this->assertSame(2, substr_count($dupResp->getContent(), 'Approved (Status Unavailable)'));
            $dupResp->assertDontSee('Tenancy Active');
            $dupResp->assertDontSee('Tenancy Concluded');

            // 4. Distinct repeat terms: 1 concluded + 1 active with distinct dates
            $repeatStudent = $this->createStudent('distinctrepeat@student.uitm.edu.my');
            RoomTenant::create([
                'property_room_id' => $roomRepeat->id,
                'user_id' => $repeatStudent->id,
                'status' => 'concluded',
                'term_months' => 6,
                'start_date' => '2026-01-01',
                'end_date' => '2026-06-30',
                'concluded_at' => now()->subDays(20),
            ]);
            RoomTenant::create([
                'property_room_id' => $roomRepeat->id,
                'user_id' => $repeatStudent->id,
                'status' => 'active',
                'term_months' => 6,
                'start_date' => '2026-07-01',
                'end_date' => '2026-12-31',
            ]);
            RentalApplication::create([
                'student_id' => $repeatStudent->id,
                'room_id' => $roomRepeat->id,
                'status' => 'approved',
                'is_private' => false,
                'term_months' => 6,
                'check_in_date' => '2026-01-01',
                'check_out_date' => '2026-06-30',
            ]);
            RentalApplication::create([
                'student_id' => $repeatStudent->id,
                'room_id' => $roomRepeat->id,
                'status' => 'approved',
                'is_private' => false,
                'term_months' => 6,
                'check_in_date' => '2026-07-01',
                'check_out_date' => '2026-12-31',
            ]);

            $repeatResp = $this->actingAs($repeatStudent)->get(route('student.accommodation'));
            $repeatResp->assertOk();
            $this->assertSame(1, substr_count($repeatResp->getContent(), 'Tenancy Active'));
            $this->assertSame(1, substr_count($repeatResp->getContent(), 'Tenancy Concluded'));
            $repeatResp->assertDontSee('Approved (Status Unavailable)');
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_c2_03_admin_conclusion_retained_private_cooccupancy_and_populated_migration_down_up(): void
    {
        $landlord = $this->createVerifiedLandlord();
        $admin = User::factory()->create(['role' => 'admin', 'email' => 'c2admin@example.com']);
        $property = $this->createVerifiedProperty($landlord);
        $privateRoom = PropertyRoom::create(['property_id' => $property->id, 'room_name' => 'Private Co Room', 'capacity' => 2, 'is_private' => true]);

        $student1 = $this->createStudent('privco1@student.uitm.edu.my');
        $student2 = $this->createStudent('privco2@student.uitm.edu.my');

        $tenancy1 = RoomTenant::create([
            'property_room_id' => $privateRoom->id,
            'user_id' => $student1->id,
            'share_count' => 1,
            'status' => 'active',
            'term_months' => 6,
            'start_date' => '2026-10-01',
            'end_date' => '2027-03-31',
        ]);
        $tenancy2 = RoomTenant::create([
            'property_room_id' => $privateRoom->id,
            'user_id' => $student2->id,
            'share_count' => 1,
            'status' => 'active',
            'term_months' => 6,
            'start_date' => '2026-10-01',
            'end_date' => '2027-03-31',
        ]);

        $this->actingAs($admin)->get(route('admin.properties.all'))->assertOk()
            ->assertSee('Private Co Room')->assertSee($student1->name)
            ->assertSee(route('rooms.remove_tenant', $tenancy1))->assertSee('confirm_end_tenancy');

        // Admin successfully concludes tenancy1 while tenancy2 remains active -> is_private stays true
        $this->actingAs($admin)
            ->delete(route('rooms.remove_tenant', $tenancy1->id), [
                'reason' => 'Admin-approved early release',
                'confirm_end_tenancy' => '1',
            ])
            ->assertSessionHas('success');

        $tenancy1->refresh();
        $this->assertTrue($tenancy1->isConcluded());
        $this->assertSame(RoomTenant::CONCLUSION_MANUAL, $tenancy1->conclusion_type);
        $this->assertSame($admin->id, $tenancy1->concluded_by);
        $this->assertSame('Admin-approved early release', $tenancy1->conclusion_reason);
        $this->assertTrue((bool) $privateRoom->fresh()->is_private);

        // Concluding remaining active occupant resets is_private to false
        $this->actingAs($admin)
            ->delete(route('rooms.remove_tenant', $tenancy2->id), [
                'reason' => 'Final occupant departed',
                'confirm_end_tenancy' => '1',
            ])
            ->assertSessionHas('success');
        $this->assertFalse((bool) $privateRoom->fresh()->is_private);

        // Populated migration down and up with repeat stays, monthly child, and duplicate active rejection
        $repeatStudent = $this->createStudent('populatedmig@student.uitm.edu.my');
        $concludedId = DB::table('room_tenants')->insertGetId([
            'property_room_id' => $privateRoom->id,
            'user_id' => $repeatStudent->id,
            'share_count' => 1,
            'status' => 'concluded',
            'term_months' => 6,
            'start_date' => '2026-01-01',
            'end_date' => '2026-06-30',
            'concluded_at' => '2026-06-30 12:00:00',
            'conclusion_type' => 'manual',
            'conclusion_reason' => 'Populated prior stay',
            'concluded_by' => $admin->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $activeId = DB::table('room_tenants')->insertGetId([
            'property_room_id' => $privateRoom->id,
            'user_id' => $repeatStudent->id,
            'share_count' => 1,
            'status' => 'active',
            'term_months' => 6,
            'start_date' => '2026-07-01',
            'end_date' => '2026-12-31',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $monthlyId = DB::table('monthly_rent_records')->insertGetId([
            'room_tenant_id' => $concludedId,
            'billing_month' => '2026-03',
            'amount' => 300.00,
            'status' => 'paid',
            'receipt_slip' => 'receipts/mar.pdf',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        // Rollback (down) with populated repeat stays + monthly child
        $this->artisan('migrate:rollback', [
            '--path' => 'database/migrations/2026_12_13_224500_add_conclusion_metadata_to_room_tenants_table.php',
        ])->assertExitCode(0);

        $this->assertDatabaseHas('room_tenants', ['id' => $concludedId, 'status' => 'concluded']);
        $this->assertDatabaseHas('room_tenants', ['id' => $activeId, 'status' => 'active']);
        $this->assertDatabaseHas('monthly_rent_records', ['id' => $monthlyId, 'room_tenant_id' => $concludedId, 'receipt_slip' => 'receipts/mar.pdf']);

        // Duplicate active row must be rejected even after down
        $dupAfterDownRejected = false;
        try {
            DB::transaction(function () use ($privateRoom, $repeatStudent) {
                DB::table('room_tenants')->insert([
                    'property_room_id' => $privateRoom->id,
                    'user_id' => $repeatStudent->id,
                    'share_count' => 1,
                    'status' => 'active',
                    'term_months' => 6,
                    'start_date' => '2027-01-01',
                    'end_date' => '2027-06-30',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            });
        } catch (\Illuminate\Database\QueryException $e) {
            $dupAfterDownRejected = true;
        }
        $this->assertTrue($dupAfterDownRejected, 'Duplicate active tenancy should be rejected after migration down.');

        // Re-apply (up) with populated repeat stays + monthly child
        $this->artisan('migrate', [
            '--path' => 'database/migrations/2026_12_13_224500_add_conclusion_metadata_to_room_tenants_table.php',
        ])->assertExitCode(0);

        $this->assertDatabaseHas('room_tenants', ['id' => $concludedId, 'status' => 'concluded']);
        $this->assertDatabaseHas('room_tenants', ['id' => $activeId, 'status' => 'active']);
        $this->assertDatabaseHas('monthly_rent_records', ['id' => $monthlyId, 'room_tenant_id' => $concludedId, 'receipt_slip' => 'receipts/mar.pdf']);

        // Duplicate active row must still be rejected after up
        $dupAfterUpRejected = false;
        try {
            DB::transaction(function () use ($privateRoom, $repeatStudent) {
                DB::table('room_tenants')->insert([
                    'property_room_id' => $privateRoom->id,
                    'user_id' => $repeatStudent->id,
                    'share_count' => 1,
                    'status' => 'active',
                    'term_months' => 6,
                    'start_date' => '2027-01-01',
                    'end_date' => '2027-06-30',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            });
        } catch (\Illuminate\Database\QueryException $e) {
            $dupAfterUpRejected = true;
        }
        $this->assertTrue($dupAfterUpRejected, 'Duplicate active tenancy should be rejected after migration up.');
    }

    public function test_c3_01_reversed_term_dates_rejected_without_suppressing_valid_term(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 13, 12, 0, 0, 'Asia/Kuala_Lumpur'));

        try {
            $landlord = $this->createVerifiedLandlord();
            $property = $this->createVerifiedProperty($landlord);
            $room1 = PropertyRoom::create(['property_id' => $property->id, 'room_name' => 'Room C3-1', 'capacity' => 2, 'is_private' => false]);
            $room2 = PropertyRoom::create(['property_id' => $property->id, 'room_name' => 'Room C3-2', 'capacity' => 2, 'is_private' => false]);

            $reversedStudent = $this->createStudent('reversedmatch@student.uitm.edu.my');
            DB::table('room_tenants')->insert([
                'property_room_id' => $room1->id,
                'user_id' => $reversedStudent->id,
                'share_count' => 1,
                'status' => 'active',
                'term_months' => 6,
                'start_date' => '2026-01-01',
                'end_date' => '2025-12-31',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $reversedApp = RentalApplication::create([
                'student_id' => $reversedStudent->id,
                'room_id' => $room1->id,
                'status' => 'approved',
                'is_private' => false,
                'term_months' => 6,
                'check_in_date' => '2026-01-01',
                'check_out_date' => '2025-12-31',
            ]);
            RoomTenant::create([
                'property_room_id' => $room2->id,
                'user_id' => $reversedStudent->id,
                'status' => 'concluded',
                'term_months' => 6,
                'start_date' => '2026-07-01',
                'end_date' => '2026-12-31',
                'concluded_at' => now()->subDays(2),
            ]);
            $validApp = RentalApplication::create([
                'student_id' => $reversedStudent->id,
                'room_id' => $room2->id,
                'status' => 'approved',
                'is_private' => false,
                'term_months' => 6,
                'check_in_date' => '2026-07-01',
                'check_out_date' => '2026-12-31',
            ]);

            $reversedResp = $this->actingAs($reversedStudent)->get(route('student.accommodation'));
            $reversedResp->assertOk();
            $statuses = $reversedResp->viewData('applicationTenancyStatuses');
            $this->assertSame('unknown', $statuses[$reversedApp->id] ?? null);
            $this->assertSame('concluded', $statuses[$validApp->id] ?? null);
            $reversedResp->assertSee('Approved (Status Unavailable)');
            $reversedResp->assertSee('Tenancy Concluded');
            $reversedResp->assertDontSee('Tenancy Active');
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_c3_02_invalid_rollover_date_rejected_without_breaking_valid_term(): void
    {
        if (DB::connection()->getDriverName() !== 'sqlite') {
            $this->assertTrue(true);
            return;
        }

        Carbon::setTestNow(Carbon::create(2026, 12, 13, 12, 0, 0, 'Asia/Kuala_Lumpur'));

        try {
            $landlord = $this->createVerifiedLandlord();
            $property = $this->createVerifiedProperty($landlord);
            $room1 = PropertyRoom::create(['property_id' => $property->id, 'room_name' => 'Room C3-Inv', 'capacity' => 2, 'is_private' => false]);

            $invalidStudent = $this->createStudent('invalidmatch@student.uitm.edu.my');
            DB::table('room_tenants')->insert([
                'property_room_id' => $room1->id,
                'user_id' => $invalidStudent->id,
                'share_count' => 1,
                'status' => 'active',
                'term_months' => 6,
                'start_date' => '2026-01-01',
                'end_date' => '2026-02-30',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $invalidApp = RentalApplication::create([
                'student_id' => $invalidStudent->id,
                'room_id' => $room1->id,
                'status' => 'approved',
                'is_private' => false,
                'term_months' => 6,
                'check_in_date' => '2026-01-01',
                'check_out_date' => '2026-03-02',
            ]);

            $invalidResp = $this->actingAs($invalidStudent)->get(route('student.accommodation'));
            $invalidResp->assertOk();
            $statuses = $invalidResp->viewData('applicationTenancyStatuses');
            $this->assertSame('unknown', $statuses[$invalidApp->id] ?? null);
            $invalidResp->assertSee('Approved (Status Unavailable)');
            $invalidResp->assertDontSee('Tenancy Active');
            $invalidResp->assertDontSee('Tenancy Concluded');
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_c3_03_malformed_date_does_not_break_page_or_suppress_valid_term(): void
    {
        if (DB::connection()->getDriverName() !== 'sqlite') {
            $this->assertTrue(true);
            return;
        }

        Carbon::setTestNow(Carbon::create(2026, 12, 13, 12, 0, 0, 'Asia/Kuala_Lumpur'));

        try {
            $landlord = $this->createVerifiedLandlord();
            $property = $this->createVerifiedProperty($landlord);
            $room1 = PropertyRoom::create(['property_id' => $property->id, 'room_name' => 'Room C3-Mal1', 'capacity' => 2, 'is_private' => false]);
            $room2 = PropertyRoom::create(['property_id' => $property->id, 'room_name' => 'Room C3-Mal2', 'capacity' => 2, 'is_private' => false]);

            $malformedStudent = $this->createStudent('malformedmatch@student.uitm.edu.my');
            DB::table('room_tenants')->insert([
                'property_room_id' => $room1->id,
                'user_id' => $malformedStudent->id,
                'share_count' => 1,
                'status' => 'concluded',
                'term_months' => 6,
                'start_date' => '2026-01-01',
                'end_date' => 'not-a-date',
                'concluded_at' => '2026-06-30 12:00:00',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            $malformedApp = RentalApplication::create([
                'student_id' => $malformedStudent->id,
                'room_id' => $room1->id,
                'status' => 'approved',
                'is_private' => false,
                'term_months' => 6,
                'check_in_date' => '2026-01-01',
                'check_out_date' => '2026-06-30',
            ]);
            RoomTenant::create([
                'property_room_id' => $room2->id,
                'user_id' => $malformedStudent->id,
                'status' => 'active',
                'term_months' => 6,
                'start_date' => '2026-07-01',
                'end_date' => '2026-12-31',
            ]);
            $validApp = RentalApplication::create([
                'student_id' => $malformedStudent->id,
                'room_id' => $room2->id,
                'status' => 'approved',
                'is_private' => false,
                'term_months' => 6,
                'check_in_date' => '2026-07-01',
                'check_out_date' => '2026-12-31',
            ]);

            $malformedResp = $this->actingAs($malformedStudent)->get(route('student.accommodation'));
            $malformedResp->assertOk();
            $statuses = $malformedResp->viewData('applicationTenancyStatuses');
            $this->assertSame('unknown', $statuses[$malformedApp->id] ?? null);
            $this->assertSame('active', $statuses[$validApp->id] ?? null);
            $malformedResp->assertSee('Approved (Status Unavailable)');
            $malformedResp->assertSee('Tenancy Active');
            $malformedResp->assertDontSee('Tenancy Concluded');
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_c4_01_malformed_approved_check_in_date_renders_unavailable_period_and_preserves_valid_term(): void
    {
        if (DB::connection()->getDriverName() !== 'sqlite') {
            $this->assertTrue(true);
            return;
        }

        Carbon::setTestNow(Carbon::create(2026, 12, 13, 12, 0, 0, 'Asia/Kuala_Lumpur'));

        try {
            $landlord = $this->createVerifiedLandlord();
            $property = $this->createVerifiedProperty($landlord);
            $room = PropertyRoom::create(['property_id' => $property->id, 'room_name' => 'Room C4-1', 'capacity' => 2, 'is_private' => false]);
            $student = $this->createStudent('c4malin@student.uitm.edu.my');

            RoomTenant::create([
                'property_room_id' => $room->id,
                'user_id' => $student->id,
                'status' => 'active',
                'term_months' => 6,
                'start_date' => '2026-01-01',
                'end_date' => '2026-06-30',
            ]);
            $validApp = RentalApplication::create([
                'student_id' => $student->id,
                'room_id' => $room->id,
                'status' => 'approved',
                'is_private' => false,
                'term_months' => 6,
                'check_in_date' => '2026-01-01',
                'check_out_date' => '2026-06-30',
            ]);
            $badAppId = DB::table('rental_applications')->insertGetId([
                'student_id' => $student->id,
                'room_id' => $room->id,
                'status' => 'approved',
                'is_private' => false,
                'term_months' => 6,
                'check_in_date' => 'not-a-date',
                'check_out_date' => '2026-06-30',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $resp = $this->actingAs($student)->get(route('student.accommodation'));
            $resp->assertOk();
            $statuses = $resp->viewData('applicationTenancyStatuses');
            $this->assertSame('active', $statuses[$validApp->id] ?? null);
            $this->assertSame('unknown', $statuses[$badAppId] ?? null);
            $resp->assertSee('01 Jan 2026 to 30 Jun 2026');
            $resp->assertSee('Tenancy Active');
            $resp->assertSee('Approved (Status Unavailable)');
            $resp->assertSee('Period Unavailable');
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_c4_02_malformed_approved_check_out_date_renders_unavailable_period_and_preserves_valid_term(): void
    {
        if (DB::connection()->getDriverName() !== 'sqlite') {
            $this->assertTrue(true);
            return;
        }

        Carbon::setTestNow(Carbon::create(2026, 12, 13, 12, 0, 0, 'Asia/Kuala_Lumpur'));

        try {
            $landlord = $this->createVerifiedLandlord();
            $property = $this->createVerifiedProperty($landlord);
            $room = PropertyRoom::create(['property_id' => $property->id, 'room_name' => 'Room C4-2', 'capacity' => 2, 'is_private' => false]);
            $student = $this->createStudent('c4malout@student.uitm.edu.my');

            RoomTenant::create([
                'property_room_id' => $room->id,
                'user_id' => $student->id,
                'status' => 'active',
                'term_months' => 6,
                'start_date' => '2026-01-01',
                'end_date' => '2026-06-30',
            ]);
            $validApp = RentalApplication::create([
                'student_id' => $student->id,
                'room_id' => $room->id,
                'status' => 'approved',
                'is_private' => false,
                'term_months' => 6,
                'check_in_date' => '2026-01-01',
                'check_out_date' => '2026-06-30',
            ]);
            $badAppId = DB::table('rental_applications')->insertGetId([
                'student_id' => $student->id,
                'room_id' => $room->id,
                'status' => 'approved',
                'is_private' => false,
                'term_months' => 6,
                'check_in_date' => '2026-01-01',
                'check_out_date' => 'not-a-date',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $resp = $this->actingAs($student)->get(route('student.accommodation'));
            $resp->assertOk();
            $statuses = $resp->viewData('applicationTenancyStatuses');
            $this->assertSame('active', $statuses[$validApp->id] ?? null);
            $this->assertSame('unknown', $statuses[$badAppId] ?? null);
            $resp->assertSee('01 Jan 2026 to 30 Jun 2026');
            $resp->assertSee('Tenancy Active');
            $resp->assertSee('Approved (Status Unavailable)');
            $resp->assertSee('Period Unavailable');
        } finally {
            Carbon::setTestNow();
        }
    }

    public function test_c4_03_impossible_approved_check_out_date_renders_unavailable_period_without_rollover(): void
    {
        if (DB::connection()->getDriverName() !== 'sqlite') {
            $this->assertTrue(true);
            return;
        }

        Carbon::setTestNow(Carbon::create(2026, 12, 13, 12, 0, 0, 'Asia/Kuala_Lumpur'));

        try {
            $landlord = $this->createVerifiedLandlord();
            $property = $this->createVerifiedProperty($landlord);
            $room = PropertyRoom::create(['property_id' => $property->id, 'room_name' => 'Room C4-3', 'capacity' => 2, 'is_private' => false]);
            $student = $this->createStudent('c4rollover@student.uitm.edu.my');

            RoomTenant::create([
                'property_room_id' => $room->id,
                'user_id' => $student->id,
                'status' => 'active',
                'term_months' => 6,
                'start_date' => '2026-01-01',
                'end_date' => '2026-06-30',
            ]);
            $validApp = RentalApplication::create([
                'student_id' => $student->id,
                'room_id' => $room->id,
                'status' => 'approved',
                'is_private' => false,
                'term_months' => 6,
                'check_in_date' => '2026-01-01',
                'check_out_date' => '2026-06-30',
            ]);
            $badAppId = DB::table('rental_applications')->insertGetId([
                'student_id' => $student->id,
                'room_id' => $room->id,
                'status' => 'approved',
                'is_private' => false,
                'term_months' => 6,
                'check_in_date' => '2026-01-01',
                'check_out_date' => '2026-02-30',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $resp = $this->actingAs($student)->get(route('student.accommodation'));
            $resp->assertOk();
            $statuses = $resp->viewData('applicationTenancyStatuses');
            $this->assertSame('active', $statuses[$validApp->id] ?? null);
            $this->assertSame('unknown', $statuses[$badAppId] ?? null);
            $resp->assertSee('01 Jan 2026 to 30 Jun 2026');
            $resp->assertSee('Tenancy Active');
            $resp->assertSee('Approved (Status Unavailable)');
            $resp->assertSee('Period Unavailable');
            $resp->assertDontSee('02 Mar 2026');
        } finally {
            Carbon::setTestNow();
        }
    }
}
