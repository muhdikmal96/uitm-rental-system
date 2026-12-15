<?php

namespace Tests\Feature;

use App\Models\LifestyleProfile;
use App\Models\MonthlyRentRecord;
use App\Models\Property;
use App\Models\PropertyRoom;
use App\Models\RentalApplication;
use App\Models\Room;
use App\Models\RoomTenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RoomLifecycleTest extends TestCase
{
    use RefreshDatabase;

    private User $landlord;
    private User $otherLandlord;
    private User $admin;
    private User $student;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
        Storage::fake(private_storage_disk());
        Notification::fake();

        $this->landlord = User::factory()->create([
            'role' => 'landlord',
            'name' => 'Owner Landlord',
            'status' => 'active',
            'is_identity_verified' => true,
            'verification_status' => 'verified',
        ]);

        $this->otherLandlord = User::factory()->create([
            'role' => 'landlord',
            'name' => 'Other Landlord',
            'status' => 'active',
            'is_identity_verified' => true,
            'verification_status' => 'verified',
        ]);

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'name' => 'URHP Admin',
            'status' => 'active',
        ]);

        $this->student = User::factory()->create([
            'role' => 'student',
            'name' => 'Muhammad Ikmal',
            'gender' => 'Male',
            'status' => 'active',
        ]);
    }

    private function createProperty(array $overrides = []): Property
    {
        return Property::create(array_merge([
            'user_id' => $this->landlord->id,
            'title' => 'Taman Merlimau Perdana',
            'address' => 'Jalan MP 1, Merlimau',
            'monthly_rent' => 1000,
            'distance_km' => 2.5,
            'room_count' => 2,
            'furnishing' => 'Fully Furnished',
            'gender_preference' => 'Male Only',
            'status' => 'verified',
            'bank_name' => 'Maybank',
            'bank_account_number' => '1234567890',
            'bank_account_holder' => 'Owner Landlord',
            'allowed_tenancy_durations' => [6, 12],
        ], $overrides));
    }

    private function createRoom(Property $property, array $overrides = []): PropertyRoom
    {
        return PropertyRoom::create(array_merge([
            'property_id' => $property->id,
            'room_name' => 'Master Bedroom',
            'capacity' => 2,
            'is_private' => false,
        ], $overrides));
    }

    public function test_room_edit_waits_for_competing_property_writer_on_postgres(): void
    {
        if (DB::getDriverName() !== 'pgsql') {
            $this->markTestSkipped('This contention test requires PostgreSQL.');
        }

        config(['database.connections.room_writer' => config('database.connections.pgsql')]);
        $peer = DB::connection('room_writer');
        $attributes = $this->createProperty()->getAttributes();
        unset($attributes['id']);
        $owner = $peer->table('users')->insertGetId([
            'name' => 'Concurrent owner', 'role' => 'landlord', 'email' => fake()->unique()->safeEmail(),
        ]);
        DB::beginTransaction();
        try {
            $attributes['user_id'] = $owner;
            $id = $peer->table('properties')->insertGetId($attributes);
            $room = $this->createRoom(Property::findOrFail($id));
            $this->actingAs($this->admin);
            $peer->beginTransaction();
            $peer->table('properties')->where('id', $id)->lock('for no key update')->first();
            DB::statement("SET LOCAL lock_timeout = '500ms'");
            $this->withoutExceptionHandling();
            try {
                $this->patch(route('rooms.update', $room), ['capacity' => 3, 'room_name' => 'East']);
                $this->fail('The edit bypassed the competing writer.');
            } catch (\Illuminate\Database\QueryException $error) {
                $this->assertSame('55P03', $error->getCode());
            } finally {
                $peer->rollBack();
                $this->withExceptionHandling();
                DB::statement('SET LOCAL lock_timeout = DEFAULT');
            }
            $this->assertSame('Master Bedroom', $room->fresh()->room_name);
            $this->patch(route('rooms.update', $room), ['capacity' => 3, 'room_name' => 'East'])
                ->assertSessionHas('success');
            $this->assertSame('East', $room->fresh()->room_name);
        } finally {
            $peer->rollBack();
            DB::rollBack();
            $peer->table('properties')->where('user_id', $owner)->delete();
            $peer->table('users')->where('id', $owner)->delete();
            DB::disconnect('room_writer');
        }
    }

    public function test_single_room_edit_rejects_blank_names_and_preserves_ownership(): void
    {
        $room = $this->createRoom($this->createProperty());
        $url = route('rooms.update', $room);
        $this->actingAs($this->otherLandlord)->patch($url, ['capacity' => 3, 'room_name' => 'West'])->assertForbidden();
        foreach (['', '   '] as $name) {
            $this->actingAs($this->landlord)->patch($url, ['capacity' => 3, 'room_name' => $name])
                ->assertSessionHasErrors('room_name');
        }
        $this->assertSame($room->room_name, $room->fresh()->room_name);
        $this->patch($url, ['capacity' => 3, 'room_name' => ' West '])->assertSessionHas('success');
        $this->assertSame('West', $room->refresh()->room_name);
        $this->assertSame(3, $room->capacity);
    }

    public function test_migration_adds_nullable_archived_at_column_with_default_null(): void
    {
        $this->assertTrue(Schema::hasColumn('property_rooms', 'archived_at'));
        $property = $this->createProperty();
        $room = $this->createRoom($property);

        $this->assertNull($room->fresh()->archived_at);
        $this->assertFalse($room->fresh()->isArchived());

        // Rollback migration, insert existing row without archived_at, migrate up, verify row preserved with null archived_at
        $this->artisan('migrate:rollback', [
            '--path' => 'database/migrations/2026_12_13_183500_add_archived_at_to_property_rooms_table.php',
        ])->assertExitCode(0);
        $this->assertFalse(Schema::hasColumn('property_rooms', 'archived_at'));

        $legacyId = \Illuminate\Support\Facades\DB::table('property_rooms')->insertGetId([
            'property_id' => $property->id,
            'room_name' => 'Legacy Pre-Migration Room',
            'capacity' => 2,
            'is_private' => false,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->artisan('migrate', [
            '--path' => 'database/migrations/2026_12_13_183500_add_archived_at_to_property_rooms_table.php',
        ])->assertExitCode(0);
        $this->assertTrue(Schema::hasColumn('property_rooms', 'archived_at'));
        $legacyRoom = PropertyRoom::findOrFail($legacyId);
        $this->assertNull($legacyRoom->archived_at);
        $this->assertFalse($legacyRoom->isArchived());
    }

    public function test_authorization_enforced_for_archive_restore_and_delete(): void
    {
        $property = $this->createProperty();
        $room = $this->createRoom($property);

        // Guest
        $this->post(route('rooms.archive', $room->id))->assertRedirect(route('login'));
        $this->post(route('rooms.restore', $room->id))->assertRedirect(route('login'));
        $this->delete(route('rooms.destroy', $room->id))->assertRedirect(route('login'));

        // Student
        $this->actingAs($this->student)->post(route('rooms.archive', $room->id))->assertStatus(403);
        $this->actingAs($this->student)->post(route('rooms.restore', $room->id))->assertStatus(403);
        $this->actingAs($this->student)->delete(route('rooms.destroy', $room->id))->assertStatus(403);

        // Other landlord (IDOR)
        $this->actingAs($this->otherLandlord)->post(route('rooms.archive', $room->id))->assertStatus(403);
        $this->actingAs($this->otherLandlord)->post(route('rooms.restore', $room->id))->assertStatus(403);
        $this->actingAs($this->otherLandlord)->delete(route('rooms.destroy', $room->id))->assertStatus(403);

        // Admin can archive, restore, and delete never-used room
        $this->actingAs($this->admin)->post(route('rooms.archive', $room->id))->assertRedirect();
        $this->assertNotNull($room->fresh()->archived_at);

        $this->actingAs($this->admin)->post(route('rooms.restore', $room->id))->assertRedirect();
        $this->assertNull($room->fresh()->archived_at);

        $this->actingAs($this->admin)->delete(route('rooms.destroy', $room->id))->assertRedirect();
        $this->assertDatabaseMissing('property_rooms', ['id' => $room->id]);
    }

    public function test_blocks_both_archive_and_deletion_for_active_occupant_and_unresolved_states(): void
    {
        $property = $this->createProperty();

        // 1. Active occupant
        $occupiedRoom = $this->createRoom($property, ['room_name' => 'Occupied Room']);
        $tenancy = RoomTenant::create([
            'property_room_id' => $occupiedRoom->id,
            'user_id' => $this->student->id,
            'share_count' => 1,
            'status' => 'active',
            'term_months' => 6,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addMonths(6)->toDateString(),
            'joined_at' => now(),
        ]);

        $this->actingAs($this->landlord)->post(route('rooms.archive', $occupiedRoom->id))
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->actingAs($this->landlord)->delete(route('rooms.destroy', $occupiedRoom->id))
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertNull($occupiedRoom->fresh()->archived_at);
        $this->assertDatabaseHas('room_tenants', ['id' => $tenancy->id, 'status' => 'active']);

        // 2. Each unresolved application state
        foreach (['pending', 'contract_offered', 'awaiting_deposit', 'payment_submitted'] as $idx => $status) {
            $appRoom = $this->createRoom($property, ['room_name' => "Unresolved {$status}"]);
            $applicant = User::factory()->create(['role' => 'student', 'gender' => 'Male', 'status' => 'active']);
            $app = RentalApplication::create([
                'room_id' => $appRoom->id,
                'student_id' => $applicant->id,
                'check_in_date' => now()->addDays(5)->toDateString(),
                'check_out_date' => now()->addMonths(6)->toDateString(),
                'term_months' => 6,
                'status' => $status,
                'deposit_status' => $status === 'payment_submitted' ? 'submitted' : 'pending',
            ]);

            $this->actingAs($this->landlord)->post(route('rooms.archive', $appRoom->id))
                ->assertRedirect()
                ->assertSessionHas('error');
            $this->actingAs($this->landlord)->delete(route('rooms.destroy', $appRoom->id))
                ->assertRedirect()
                ->assertSessionHas('error');
            $this->assertNull($appRoom->fresh()->archived_at);
            $this->assertDatabaseHas('rental_applications', ['id' => $app->id, 'status' => $status]);
        }

        // 3. Ambiguous approved application without any tenancy record
        $ambiguousRoom = $this->createRoom($property, ['room_name' => 'Ambiguous Room']);
        RentalApplication::create([
            'room_id' => $ambiguousRoom->id,
            'student_id' => $this->student->id,
            'check_in_date' => now()->toDateString(),
            'check_out_date' => now()->addMonths(6)->toDateString(),
            'term_months' => 6,
            'status' => 'approved',
            'deposit_status' => 'verified',
        ]);

        $this->actingAs($this->landlord)->post(route('rooms.archive', $ambiguousRoom->id))
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->actingAs($this->landlord)->delete(route('rooms.destroy', $ambiguousRoom->id))
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertNull($ambiguousRoom->fresh()->archived_at);
    }

    public function test_empty_room_with_historical_records_is_archived_not_cascade_deleted(): void
    {
        $property = $this->createProperty();
        $room = $this->createRoom($property);

        $receiptPath = 'deposits/historical_receipt_' . $room->id . '.png';
        $receiptBytes = 'FAKE_PNG_RECEIPT_BYTES_HISTORICAL_12345';
        Storage::disk(private_storage_disk())->put($receiptPath, $receiptBytes);

        $application = RentalApplication::create([
            'room_id' => $room->id,
            'student_id' => $this->student->id,
            'check_in_date' => now()->subMonths(6)->toDateString(),
            'check_out_date' => now()->subDay()->toDateString(),
            'term_months' => 6,
            'is_private' => false,
            'deposit_amount' => 250.00,
            'deposit_status' => 'verified',
            'deposit_receipt' => $receiptPath,
            'deposit_paid_at' => now()->subMonths(6),
            'deposit_verified_at' => now()->subMonths(6),
            'student_agreed_at' => now()->subMonths(6),
            'student_signature_name' => $this->student->name,
            'status' => 'approved',
        ]);

        $tenancy = RoomTenant::create([
            'property_room_id' => $room->id,
            'user_id' => $this->student->id,
            'share_count' => 1,
            'status' => 'concluded',
            'term_months' => 6,
            'start_date' => now()->subMonths(6)->toDateString(),
            'end_date' => now()->subDay()->toDateString(),
            'concluded_at' => now()->subDay(),
            'joined_at' => now()->subMonths(6),
        ]);

        $rentRecord = MonthlyRentRecord::create([
            'room_tenant_id' => $tenancy->id,
            'billing_month' => now()->subMonths(2)->format('Y-m'),
            'amount' => 250.00,
            'status' => 'paid',
            'payment_method' => 'bank_transfer',
            'submitted_at' => now()->subMonths(2),
            'verified_at' => now()->subMonths(2),
        ]);

        // Permanent deletion must fail safely when historical records exist
        $this->actingAs($this->landlord)->delete(route('rooms.destroy', $room->id))
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertDatabaseHas('property_rooms', ['id' => $room->id, 'archived_at' => null]);

        // Archival succeeds and preserves all historical records + fixture bytes
        $this->actingAs($this->landlord)->post(route('rooms.archive', $room->id))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertNotNull($room->fresh()->archived_at);
        $this->assertDatabaseHas('property_rooms', ['id' => $room->id, 'property_id' => $property->id]);
        $this->assertDatabaseHas('room_tenants', ['id' => $tenancy->id, 'status' => 'concluded', 'property_room_id' => $room->id]);
        $this->assertDatabaseHas('monthly_rent_records', ['id' => $rentRecord->id, 'status' => 'paid', 'amount' => 250.00]);
        $this->assertDatabaseHas('rental_applications', ['id' => $application->id, 'status' => 'approved', 'deposit_amount' => 250.00]);
        $this->assertSame($receiptBytes, Storage::disk(private_storage_disk())->get($receiptPath));

        // Historical relationship traversal works through both PropertyRoom and Room
        $this->assertCount(1, PropertyRoom::findOrFail($room->id)->tenants);
        $this->assertCount(1, Room::findOrFail($room->id)->applications);
        $this->assertSame($room->id, $application->fresh()->room->id);
        $this->assertSame($room->id, $tenancy->fresh()->room->id);

        // Repeated archive is safe & idempotent; deleting archived room is blocked
        $this->actingAs($this->landlord)->post(route('rooms.archive', $room->id))
            ->assertRedirect()
            ->assertSessionHas('success');
        $this->actingAs($this->landlord)->delete(route('rooms.destroy', $room->id))
            ->assertRedirect()
            ->assertSessionHas('error');

        // Restoration restores the same room without recreating occupants or reopening applications
        $this->actingAs($this->landlord)->post(route('rooms.restore', $room->id))
            ->assertRedirect()
            ->assertSessionHas('success');
        $this->assertNull($room->fresh()->archived_at);
        $this->assertSame(0, $room->activeTenants()->count());
        $this->assertDatabaseHas('room_tenants', ['id' => $tenancy->id, 'status' => 'concluded']);
        $this->assertDatabaseHas('rental_applications', ['id' => $application->id, 'status' => 'approved']);

        // Repeated restore is safe
        $this->actingAs($this->landlord)->post(route('rooms.restore', $room->id))
            ->assertRedirect()
            ->assertSessionHas('success');
    }

    public function test_terminal_application_history_requires_archive_and_stale_delete_fails_safely(): void
    {
        $property = $this->createProperty();

        foreach (['rejected', 'expired', 'withdrawn'] as $status) {
            $room = $this->createRoom($property, ['room_name' => "Room {$status}"]);
            RentalApplication::create([
                'room_id' => $room->id,
                'student_id' => $this->student->id,
                'check_in_date' => now()->addDays(7)->toDateString(),
                'check_out_date' => now()->addMonths(6)->toDateString(),
                'term_months' => 6,
                'status' => $status,
                'deposit_status' => 'pending',
            ]);

            // Stale permanent delete must fail safely
            $this->actingAs($this->landlord)->delete(route('rooms.destroy', $room->id))
                ->assertRedirect()
                ->assertSessionHas('error');
            $this->assertDatabaseHas('property_rooms', ['id' => $room->id]);

            // Archive succeeds
            $this->actingAs($this->landlord)->post(route('rooms.archive', $room->id))
                ->assertRedirect()
                ->assertSessionHas('success');
            $this->assertNotNull($room->fresh()->archived_at);
        }
    }

    public function test_archived_room_rejects_edits_applications_offers_and_placement(): void
    {
        $property = $this->createProperty();
        $room = $this->createRoom($property, ['archived_at' => now()]);

        // Edits rejected
        $this->actingAs($this->landlord)->patch(route('rooms.update', $room->id), [
            'capacity' => 4,
            'room_name' => 'Renamed Room',
        ])->assertRedirect()->assertSessionHas('error');

        $this->actingAs($this->landlord)->patch(route('rooms.update_capacities', $property->id), [
            'capacities' => [$room->id => 4],
        ])->assertRedirect()->assertSessionHas('error');
        $this->assertSame(2, $room->fresh()->capacity);

        // Student application rejected
        $this->actingAs($this->student)->post(route('rental.applications.store'), [
            'room_id' => $room->id,
            'check_in_date' => now()->addDays(5)->toDateString(),
            'term_months' => 6,
        ])->assertRedirect()->assertSessionHas('error');
        $this->assertDatabaseCount('rental_applications', 0);

        // Even if an application row existed, offerContract & verifyDeposit reject archived room
        $app = RentalApplication::create([
            'room_id' => $room->id,
            'student_id' => $this->student->id,
            'check_in_date' => now()->addDays(5)->toDateString(),
            'check_out_date' => now()->addMonths(6)->toDateString(),
            'term_months' => 6,
            'status' => 'pending',
            'deposit_status' => 'pending',
        ]);

        $this->actingAs($this->landlord)->post(route('rental.applications.offer', $app->id), [
            'deposit_amount' => 300,
        ])->assertRedirect()->assertSessionHas('error');

        $app->update(['status' => 'payment_submitted', 'deposit_status' => 'submitted']);
        $this->actingAs($this->landlord)->post(route('rental.applications.verify_deposit', $app->id))
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertDatabaseCount('room_tenants', 0);
    }

    public function test_all_archived_and_mixed_properties_exclude_archived_inventory_and_prevent_parent_cascade(): void
    {
        // All-archived property
        $allArchivedProp = $this->createProperty(['title' => 'All Archived Villa', 'monthly_rent' => 1200, 'room_count' => 2]);
        $archivedRoom1 = $this->createRoom($allArchivedProp, ['room_name' => 'Archived Master', 'capacity' => 2, 'archived_at' => now()]);
        $concludedTenant = RoomTenant::create([
            'property_room_id' => $archivedRoom1->id,
            'user_id' => $this->student->id,
            'share_count' => 1,
            'status' => 'concluded',
            'term_months' => 6,
            'start_date' => now()->subMonths(6)->toDateString(),
            'end_date' => now()->subDay()->toDateString(),
            'concluded_at' => now()->subDay(),
            'joined_at' => now()->subMonths(6),
        ]);

        // Auto-generate must NOT regenerate archived rooms
        $this->actingAs($this->landlord)->post(route('rooms.auto_generate', $allArchivedProp->id))
            ->assertRedirect();
        $this->assertSame(1, $allArchivedProp->rooms()->count());
        $this->assertSame(0, $allArchivedProp->activeRooms()->count());

        // Parent delete must detect history even when all rooms are archived, and archive instead of cascading
        $this->actingAs($this->landlord)->delete(route('landlord.properties.destroy', $allArchivedProp->id))
            ->assertRedirect();
        $this->assertNotNull($allArchivedProp->fresh()->archived_at);
        $this->assertDatabaseHas('property_rooms', ['id' => $archivedRoom1->id]);
        $this->assertDatabaseHas('room_tenants', ['id' => $concludedTenant->id, 'status' => 'concluded']);

        // Mixed property (1 active room with capacity 3, 1 archived room with capacity 2)
        $mixedProp = $this->createProperty(['title' => 'Mixed Active Villa', 'monthly_rent' => 900, 'room_count' => 2]);
        $activeRoom = $this->createRoom($mixedProp, ['room_name' => 'Active Room', 'capacity' => 3]);
        $archivedRoom2 = $this->createRoom($mixedProp, ['room_name' => 'Archived Room', 'capacity' => 2, 'archived_at' => now()]);

        // Directory & sorting & filters exclude archived room
        $dirResponse = $this->actingAs($this->student)->get(route('properties.directory', ['sort' => 'most_vacancies']));
        $dirResponse->assertStatus(200);
        $dirResponse->assertSee('Active Room');
        $dirResponse->assertDontSee('Archived Room');
        // 900 / 3 active capacity = 300 per pax (not 900 / 5 = 180)
        $dirResponse->assertSee('RM 300');

        // Budget filter: 900 / 3 = 300 > 200, so max_budget=200 must exclude mixedProp (would have been 180 if archived room included!)
        $budgetResponse = $this->actingAs($this->student)->get(route('properties.directory', ['max_budget' => 200]));
        $budgetResponse->assertStatus(200);
        $budgetResponse->assertDontSee('Mixed Active Villa');

        // Welcome page renders as guest without division by zero or phantom vacancies
        auth()->logout();
        $welcomeResponse = $this->get('/');
        $welcomeResponse->assertStatus(200);
        $welcomeResponse->assertSee('Mixed Active Villa');

        // Landlord views & confirmation wording
        $landlordProps = $this->actingAs($this->landlord)->get(route('landlord.properties'));
        $landlordProps->assertStatus(200);
        $landlordProps->assertSee('Delete Room Permanently');
        $landlordProps->assertSee('Restore Room');
        $landlordProps->assertSee('Archived Room');

        $this->actingAs($this->landlord)->get(route('landlord.applications'))->assertStatus(200);
        $this->actingAs($this->admin)->get(route('admin.properties'))->assertStatus(200);
        $this->actingAs($this->admin)->get(route('admin.properties.all'))->assertStatus(200);

        // Housemates matching excludes archived rooms
        LifestyleProfile::create([
            'user_id' => $this->student->id,
            'gender' => 'Male',
            'course_code' => 'CS266',
            'part_number' => 4,
            'sleeping_routine' => 'early_bird',
            'cleanliness_level' => 'strict',
            'smoking_vaping' => 'strictly_no',
            'guest_policy' => 'same_gender',
            'study_environment' => 'silent',
            'transport_mode' => 'own_transport',
            'cooking_habit' => 'light_dining_out',
            'ac_usage' => 'fan_minimal',
        ]);
        $this->actingAs($this->student)->get(route('housemates.index'))->assertStatus(200);
        $this->actingAs($this->student)->get(route('student.accommodation'))->assertStatus(200);
    }

    public function test_c1_01_competing_archive_blocks_pending_application_and_stale_edit(): void
    {
        $property = $this->createProperty();
        $room = $this->createRoom($property, ['capacity' => 2]);

        // Simulate an intervening archive immediately before application insert
        $hookFired = false;
        RentalApplication::creating(function () use (&$hookFired, $room) {
            if (!$hookFired) {
                $hookFired = true;
                $this->actingAs($this->landlord)->post(route('rooms.archive', $room->id));
                $this->actingAs($this->student);
            }
        });

        try {
            $this->actingAs($this->student)->post(route('rental.applications.store'), [
                'room_id' => $room->id,
                'check_in_date' => now()->addDays(5)->toDateString(),
                'term_months' => 6,
            ]);
        } finally {
            RentalApplication::flushEventListeners();
        }

        // Either archive blocked it or store saw archived room: cannot have both archived room AND pending application
        $isArchived = $room->fresh()->isArchived();
        $hasPending = RentalApplication::where('room_id', $room->id)->where('status', 'pending')->exists();
        $this->assertFalse($isArchived && $hasPending, 'Room cannot be both archived and have a pending application.');

        // Stale capacity edit on an already-archived room must not mutate capacity
        $room->update(['archived_at' => now()]);
        $this->actingAs($this->landlord)->patch(route('rooms.update', $room->id), [
            'capacity' => 5,
        ])->assertRedirect()->assertSessionHas('error');
        $this->assertSame(2, $room->fresh()->capacity);

        // Stale batch capacity edit containing an archived room must fail atomically with zero partial writes
        $activeSibling = $this->createRoom($property, ['room_name' => 'Active Sibling', 'capacity' => 2]);
        $this->actingAs($this->landlord)->patch(route('rooms.update_capacities', $property->id), [
            'capacities' => [
                $activeSibling->id => 4,
                $room->id => 5,
            ],
        ])->assertRedirect()->assertSessionHas('error');
        $this->assertSame(2, $activeSibling->fresh()->capacity);
        $this->assertSame(2, $room->fresh()->capacity);

        // Parent delete with lifestyle-only dependency must archive instead of deleting
        $lifestyleOnlyProp = $this->createProperty(['title' => 'Lifestyle Dependency Villa']);
        $lifestyleRoom = $this->createRoom($lifestyleOnlyProp, ['room_name' => 'Lifestyle Room']);
        LifestyleProfile::create([
            'user_id' => $this->student->id,
            'property_room_id' => $lifestyleRoom->id,
            'gender' => 'Male',
            'course_code' => 'CS266',
            'part_number' => 4,
            'sleeping_routine' => 'early_bird',
            'cleanliness_level' => 'strict',
            'smoking_vaping' => 'strictly_no',
            'guest_policy' => 'same_gender',
            'study_environment' => 'silent',
            'transport_mode' => 'own_transport',
            'cooking_habit' => 'frequent',
            'ac_usage' => 'fan_minimal',
        ]);
        $this->actingAs($this->landlord)->delete(route('landlord.properties.destroy', $lifestyleOnlyProp->id))
            ->assertRedirect();
        $this->assertNotNull($lifestyleOnlyProp->fresh()->archived_at);
        $this->assertDatabaseHas('property_rooms', ['id' => $lifestyleRoom->id]);
    }

    public function test_c1_02_unmatched_approved_application_blocks_archive_even_with_other_concluded_tenancy(): void
    {
        $property = $this->createProperty();
        $room = $this->createRoom($property);

        $studentB = User::factory()->create(['role' => 'student', 'gender' => 'Male', 'status' => 'active']);

        // Concluded tenancy for Student A
        RoomTenant::create([
            'property_room_id' => $room->id,
            'user_id' => $this->student->id,
            'share_count' => 1,
            'status' => 'concluded',
            'term_months' => 6,
            'start_date' => now()->subMonths(6)->toDateString(),
            'end_date' => now()->subDay()->toDateString(),
            'concluded_at' => now()->subDay(),
            'joined_at' => now()->subMonths(6),
        ]);

        // Unmatched approved application for Student B
        RentalApplication::create([
            'room_id' => $room->id,
            'student_id' => $studentB->id,
            'check_in_date' => now()->subMonths(3)->toDateString(),
            'check_out_date' => now()->addMonths(3)->toDateString(),
            'term_months' => 6,
            'status' => 'approved',
            'deposit_status' => 'verified',
        ]);

        $this->actingAs($this->landlord)->post(route('rooms.archive', $room->id))
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertNull($room->fresh()->archived_at);

        // Reused match: 2 approved apps for Student A, only 1 concluded tenancy for Student A -> blocked
        $reuseRoom = $this->createRoom($property, ['room_name' => 'Reuse Match Room']);
        RoomTenant::create([
            'property_room_id' => $reuseRoom->id,
            'user_id' => $this->student->id,
            'share_count' => 1,
            'status' => 'concluded',
            'term_months' => 6,
            'start_date' => '2026-01-01',
            'end_date' => '2026-06-30',
            'concluded_at' => now()->subDay(),
            'joined_at' => now()->subMonths(6),
        ]);
        RentalApplication::create([
            'room_id' => $reuseRoom->id,
            'student_id' => $this->student->id,
            'check_in_date' => '2026-01-01',
            'check_out_date' => '2026-06-30',
            'term_months' => 6,
            'status' => 'approved',
            'deposit_status' => 'verified',
        ]);
        RentalApplication::create([
            'room_id' => $reuseRoom->id,
            'student_id' => $this->student->id,
            'check_in_date' => '2026-01-01',
            'check_out_date' => '2026-06-30',
            'term_months' => 6,
            'status' => 'approved',
            'deposit_status' => 'verified',
        ]);
        $this->actingAs($this->landlord)->post(route('rooms.archive', $reuseRoom->id))
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertNull($reuseRoom->fresh()->archived_at);

        // Repeated stays: 2 distinct concluded tenancies matching 2 approved apps -> allowed
        $repeatRoom = $this->createRoom($property, ['room_name' => 'Repeat Stay Room']);
        foreach ([['2025-01-01', '2025-06-30'], ['2025-07-01', '2025-12-31']] as [$start, $end]) {
            RoomTenant::create([
                'property_room_id' => $repeatRoom->id,
                'user_id' => $this->student->id,
                'share_count' => 1,
                'status' => 'concluded',
                'term_months' => 6,
                'start_date' => $start,
                'end_date' => $end,
                'concluded_at' => now()->subDay(),
                'joined_at' => now()->subMonths(6),
            ]);
            RentalApplication::create([
                'room_id' => $repeatRoom->id,
                'student_id' => $this->student->id,
                'check_in_date' => $start,
                'check_out_date' => $end,
                'term_months' => 6,
                'status' => 'approved',
                'deposit_status' => 'verified',
            ]);
        }
        $this->actingAs($this->landlord)->post(route('rooms.archive', $repeatRoom->id))
            ->assertRedirect()
            ->assertSessionHas('success');
        $this->assertNotNull($repeatRoom->fresh()->archived_at);

        // Lifestyle-only dependency: DELETE blocked, landlord view shows Archive Room, archive succeeds
        $lifestyleRoom = $this->createRoom($property, ['room_name' => 'Lifestyle Linked Room']);
        LifestyleProfile::create([
            'user_id' => $this->student->id,
            'property_room_id' => $lifestyleRoom->id,
            'gender' => 'Male',
            'course_code' => 'CS266',
            'part_number' => 4,
            'sleeping_routine' => 'early_bird',
            'cleanliness_level' => 'strict',
            'smoking_vaping' => 'strictly_no',
            'guest_policy' => 'same_gender',
            'study_environment' => 'silent',
            'transport_mode' => 'own_transport',
            'cooking_habit' => 'frequent',
            'ac_usage' => 'fan_minimal',
        ]);
        $this->actingAs($this->landlord)->get(route('landlord.properties'))
            ->assertStatus(200)
            ->assertSee('Archive Room');
        $this->actingAs($this->landlord)->delete(route('rooms.destroy', $lifestyleRoom->id))
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->actingAs($this->landlord)->post(route('rooms.archive', $lifestyleRoom->id))
            ->assertRedirect()
            ->assertSessionHas('success');
        $this->assertNotNull($lifestyleRoom->fresh()->archived_at);
    }

    public function test_c1_03_matching_payload_excludes_archived_sibling_rooms_and_uses_active_capacity(): void
    {
        $property = $this->createProperty(['title' => 'Matching Villa', 'monthly_rent' => 500, 'room_count' => 2]);
        $activeRoom = $this->createRoom($property, ['room_name' => 'Active Host Room', 'capacity' => 2]);
        $archivedRoom = $this->createRoom($property, ['room_name' => 'Archived Sibling Room', 'capacity' => 3, 'archived_at' => now()]);

        $host = User::factory()->create(['role' => 'student', 'gender' => 'Male', 'status' => 'active']);
        RoomTenant::create([
            'property_room_id' => $activeRoom->id,
            'user_id' => $host->id,
            'share_count' => 1,
            'status' => 'active',
            'term_months' => 6,
            'start_date' => now()->toDateString(),
            'end_date' => now()->addMonths(6)->toDateString(),
            'joined_at' => now(),
        ]);

        $profileAttrs = [
            'gender' => 'Male',
            'course_code' => 'CS266',
            'part_number' => 4,
            'sleeping_routine' => 'early_bird',
            'cleanliness_level' => 'strict',
            'smoking_vaping' => 'strictly_no',
            'guest_policy' => 'same_gender',
            'study_environment' => 'silent',
            'transport_mode' => 'own_transport',
            'cooking_habit' => 'frequent',
            'ac_usage' => 'fan_minimal',
        ];

        LifestyleProfile::create(array_merge($profileAttrs, ['user_id' => $host->id, 'property_room_id' => $activeRoom->id]));
        LifestyleProfile::create(array_merge($profileAttrs, ['user_id' => $this->student->id]));

        $res = $this->actingAs($this->student)->get(route('housemates.index'));
        $res->assertStatus(200);
        $candidates = $res->viewData('candidates');
        $this->assertCount(1, $candidates);

        $payload = $candidates->first()->property_payload;
        $summary = collect($payload['room_list'])->first();
        $this->assertSame(1, $summary['occupied_count']);
        $this->assertArrayNotHasKey('tenants', $summary);
        $this->assertArrayNotHasKey('user_id', $summary);
        $this->assertSame(250.0, $payload['est_share']);
        $roomIds = collect($payload['room_list'])->pluck('id')->all();
        $this->assertSame([$activeRoom->id], $roomIds);
        $this->assertNotContains($archivedRoom->id, $roomIds);

        // After restoring the archived sibling room, matching payload includes both rooms and updates est_share to 100
        $this->actingAs($this->landlord)->post(route('rooms.restore', $archivedRoom->id))
            ->assertRedirect()
            ->assertSessionHas('success');

        $afterRes = $this->actingAs($this->student)->get(route('housemates.index'));
        $afterRes->assertStatus(200);
        $afterPayload = $afterRes->viewData('candidates')->first()->property_payload;
        $this->assertSame(100.0, $afterPayload['est_share']);
        $afterRoomIds = collect($afterPayload['room_list'])->pluck('id')->all();
        $this->assertEqualsCanonicalizing([$activeRoom->id, $archivedRoom->id], $afterRoomIds);
    }

    public function test_c1_04_zero_active_capacity_has_no_invented_estimate_or_budget_match(): void
    {
        $zeroCapProp = $this->createProperty([
            'title' => 'All Archived Public Villa',
            'monthly_rent' => 1000,
            'room_count' => 2,
        ]);
        $this->createRoom($zeroCapProp, ['room_name' => 'Archived Only', 'capacity' => 2, 'archived_at' => now()]);

        // max_budget=250 must NOT match zero-active-capacity property (would be 250 if room_count*2=4 used!)
        $budgetRes = $this->actingAs($this->student)->get(route('properties.directory', ['max_budget' => 250]));
        $budgetRes->assertStatus(200);
        $budgetRes->assertDontSee('All Archived Public Villa');

        // Default directory must not invent ~RM 250 / room pax
        $dirRes = $this->actingAs($this->student)->get(route('properties.directory'));
        $dirRes->assertStatus(200);
        $dirRes->assertSee('All Archived Public Villa');
        $dirRes->assertDontSee('~RM 250');

        // Competing active listing (900 / 3 = 300/pax) must rank ahead of zero-active-capacity listing in lowest_price and most_vacancies
        $competingProp = $this->createProperty([
            'title' => 'Active Competing Villa',
            'monthly_rent' => 900,
            'room_count' => 1,
        ]);
        $this->createRoom($competingProp, ['room_name' => 'Active Competing Room', 'capacity' => 3]);

        $lowestPriceRes = $this->actingAs($this->student)->get(route('properties.directory', ['sort' => 'lowest_price']));
        $lowestPriceRes->assertStatus(200);
        $orderedIds = $lowestPriceRes->viewData('properties')->pluck('id')->all();
        $this->assertSame([$competingProp->id, $zeroCapProp->id], $orderedIds);

        $vacanciesRes = $this->actingAs($this->student)->get(route('properties.directory', ['sort' => 'most_vacancies']));
        $vacanciesRes->assertStatus(200);
        $vacOrderedIds = $vacanciesRes->viewData('properties')->pluck('id')->all();
        $this->assertSame([$competingProp->id, $zeroCapProp->id], $vacOrderedIds);

        // Zero-room property (never had rooms) also excluded from budget match and has no invented estimate
        $zeroRoomProp = $this->createProperty([
            'title' => 'Zero Rooms Villa',
            'monthly_rent' => 800,
            'room_count' => 4,
        ]);
        $zeroBudgetRes = $this->actingAs($this->student)->get(route('properties.directory', ['max_budget' => 150]));
        $zeroBudgetRes->assertStatus(200);
        $zeroBudgetRes->assertDontSee('Zero Rooms Villa');

        // Restore the archived room once: inventory and est_share return
        $archivedOnlyRoom = $zeroCapProp->rooms()->first();
        $this->actingAs($this->landlord)->post(route('rooms.restore', $archivedOnlyRoom->id))
            ->assertRedirect()
            ->assertSessionHas('success');
        $restoredRes = $this->actingAs($this->student)->get(route('properties.directory'));
        $restoredRes->assertStatus(200);
        $restoredRes->assertSee('~RM 500'); // 1000 / 2 active capacity
    }

    public function test_c2_01_batch_capacity_update_rejects_deleted_foreign_or_malformed_ids_without_partial_writes(): void
    {
        $property = $this->createProperty();
        $roomA = $this->createRoom($property, ['room_name' => 'Room A', 'capacity' => 2]);
        $roomB = $this->createRoom($property, ['room_name' => 'Room B', 'capacity' => 2]);

        // Delete Room B after loading form, then submit both IDs
        $this->actingAs($this->landlord)->delete(route('rooms.destroy', $roomB->id))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->actingAs($this->landlord)->patch(route('rooms.update_capacities', $property->id), [
            'capacities' => [
                $roomA->id => 4,
                $roomB->id => 3,
            ],
        ])->assertRedirect()->assertSessionHas('error');

        $this->assertSame(2, $roomA->fresh()->capacity);

        // Foreign room ID from another property
        $otherProp = $this->createProperty(['title' => 'Other Prop']);
        $foreignRoom = $this->createRoom($otherProp, ['room_name' => 'Foreign Room', 'capacity' => 2]);

        $this->actingAs($this->landlord)->patch(route('rooms.update_capacities', $property->id), [
            'capacities' => [
                $roomA->id => 4,
                $foreignRoom->id => 3,
            ],
        ])->assertRedirect()->assertSessionHas('error');

        $this->assertSame(2, $roomA->fresh()->capacity);
        $this->assertSame(2, $foreignRoom->fresh()->capacity);

        // Malformed non-numeric key
        $this->actingAs($this->landlord)->patch(route('rooms.update_capacities', $property->id), [
            'capacities' => [
                $roomA->id => 4,
                'not_an_id' => 3,
            ],
        ])->assertRedirect()->assertSessionHas('error');

        $this->assertSame(2, $roomA->fresh()->capacity);

        // Valid subset still works
        $roomC = $this->createRoom($property, ['room_name' => 'Room C', 'capacity' => 2]);
        $this->actingAs($this->landlord)->patch(route('rooms.update_capacities', $property->id), [
            'capacities' => [
                $roomA->id => 4,
            ],
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertSame(4, $roomA->fresh()->capacity);
        $this->assertSame(2, $roomC->fresh()->capacity);
    }

    public function test_c2_02_archive_blocks_duplicate_or_undated_concluded_tenancy_matches(): void
    {
        $property = $this->createProperty();

        // 1. One approved stay with two identical concluded records -> ambiguous, must block
        $dupRoom = $this->createRoom($property, ['room_name' => 'Duplicate Match Room']);
        RentalApplication::create([
            'room_id' => $dupRoom->id,
            'student_id' => $this->student->id,
            'check_in_date' => '2026-01-01',
            'check_out_date' => '2026-06-30',
            'term_months' => 6,
            'status' => 'approved',
            'deposit_status' => 'verified',
        ]);
        for ($i = 0; $i < 2; $i++) {
            RoomTenant::create([
                'property_room_id' => $dupRoom->id,
                'user_id' => $this->student->id,
                'share_count' => 1,
                'status' => 'concluded',
                'term_months' => 6,
                'start_date' => '2026-01-01',
                'end_date' => '2026-06-30',
                'concluded_at' => now()->subDay(),
                'joined_at' => now()->subMonths(6),
            ]);
        }

        $this->actingAs($this->landlord)->post(route('rooms.archive', $dupRoom->id))
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertNull($dupRoom->fresh()->archived_at);

        // 2. One approved stay with a concluded record missing start_date and end_date -> incomplete, must block
        $nullDateRoom = $this->createRoom($property, ['room_name' => 'Null Date Room']);
        RentalApplication::create([
            'room_id' => $nullDateRoom->id,
            'student_id' => $this->student->id,
            'check_in_date' => '2026-01-01',
            'check_out_date' => '2026-06-30',
            'term_months' => 6,
            'status' => 'approved',
            'deposit_status' => 'verified',
        ]);
        RoomTenant::create([
            'property_room_id' => $nullDateRoom->id,
            'user_id' => $this->student->id,
            'share_count' => 1,
            'status' => 'concluded',
            'term_months' => 6,
            'start_date' => null,
            'end_date' => null,
            'concluded_at' => now()->subDay(),
            'joined_at' => now()->subMonths(6),
        ]);

        $this->actingAs($this->landlord)->post(route('rooms.archive', $nullDateRoom->id))
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertNull($nullDateRoom->fresh()->archived_at);

        // 3. Single missing boundary (only start_date present, end_date null) -> must block
        $partialDateRoom = $this->createRoom($property, ['room_name' => 'Partial Date Room']);
        RentalApplication::create([
            'room_id' => $partialDateRoom->id,
            'student_id' => $this->student->id,
            'check_in_date' => '2026-01-01',
            'check_out_date' => '2026-06-30',
            'term_months' => 6,
            'status' => 'approved',
            'deposit_status' => 'verified',
        ]);
        RoomTenant::create([
            'property_room_id' => $partialDateRoom->id,
            'user_id' => $this->student->id,
            'share_count' => 1,
            'status' => 'concluded',
            'term_months' => 6,
            'start_date' => '2026-01-01',
            'end_date' => null,
            'concluded_at' => now()->subDay(),
            'joined_at' => now()->subMonths(6),
        ]);

        $this->actingAs($this->landlord)->post(route('rooms.archive', $partialDateRoom->id))
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertNull($partialDateRoom->fresh()->archived_at);
    }

    public function test_c2_03_creating_hook_archive_conflict_preserves_outer_transaction_depth_and_rolls_back_safely(): void
    {
        $property = $this->createProperty();
        $room = $this->createRoom($property, ['capacity' => 2]);

        $depthBefore = \Illuminate\Support\Facades\DB::transactionLevel();
        $hookFired = false;
        RentalApplication::creating(function () use (&$hookFired, $room) {
            if (!$hookFired) {
                $hookFired = true;
                $this->actingAs($this->landlord)->post(route('rooms.archive', $room->id));
                $this->actingAs($this->student);
            }
        });

        try {
            $response = $this->actingAs($this->student)->post(route('rental.applications.store'), [
                'room_id' => $room->id,
                'check_in_date' => now()->addDays(5)->toDateString(),
                'term_months' => 6,
            ]);
            $response->assertRedirect()->assertSessionHas('error');
        } finally {
            RentalApplication::flushEventListeners();
        }

        $this->assertSame($depthBefore, \Illuminate\Support\Facades\DB::transactionLevel(), 'Outer managed transaction depth must be preserved.');
        $this->assertSame(0, RentalApplication::where('room_id', $room->id)->count());
        \Illuminate\Support\Facades\Notification::assertNothingSent();

        // Reverse ordering & normal successful submission: restore room, submit app, then archive must block
        $this->actingAs($this->landlord)->post(route('rooms.restore', $room->id))->assertRedirect()->assertSessionHas('success');

        $okResponse = $this->actingAs($this->student)->post(route('rental.applications.store'), [
            'room_id' => $room->id,
            'check_in_date' => now()->addDays(5)->toDateString(),
            'term_months' => 6,
        ]);
        $okResponse->assertRedirect()->assertSessionHas('success');
        $this->assertSame($depthBefore, \Illuminate\Support\Facades\DB::transactionLevel());
        $this->assertSame(1, RentalApplication::where('room_id', $room->id)->where('status', 'pending')->count());
        \Illuminate\Support\Facades\Notification::assertSentTo($this->landlord, \App\Notifications\RoomApplicationNotification::class);

        $this->actingAs($this->landlord)->post(route('rooms.archive', $room->id))
            ->assertRedirect()
            ->assertSessionHas('error');
        $this->assertNull($room->fresh()->archived_at);
    }

    public function test_c3_01_batch_capacity_update_rejects_padded_and_conflicting_keys_in_both_orders(): void
    {
        $property = $this->createProperty();
        $room1 = $this->createRoom($property, ['room_name' => 'Room 1', 'capacity' => 2]);
        $room2 = $this->createRoom($property, ['room_name' => 'Room 2', 'capacity' => 2]);
        $paddedKey = '0' . $room1->id;

        // Order A: [room2 => 3, room1 => 4, '0<room1>' => 5]
        $resA = $this->actingAs($this->landlord)->patch(route('rooms.update_capacities', $property->id), [
            'capacities' => [
                $room2->id => 3,
                $room1->id => 4,
                $paddedKey => 5,
            ],
        ]);
        $resA->assertRedirect()->assertSessionHas('error')->assertSessionMissing('success');
        $this->assertSame(2, $room1->fresh()->capacity);
        $this->assertSame(2, $room2->fresh()->capacity);

        // Order B: [room2 => 3, '0<room1>' => 5, room1 => 4]
        $resB = $this->actingAs($this->landlord)->patch(route('rooms.update_capacities', $property->id), [
            'capacities' => [
                $room2->id => 3,
                $paddedKey => 5,
                $room1->id => 4,
            ],
        ]);
        $resB->assertRedirect()->assertSessionHas('error')->assertSessionMissing('success');
        $this->assertSame(2, $room1->fresh()->capacity);
        $this->assertSame(2, $room2->fresh()->capacity);

        // Out-of-range / zero / negative keys rejected
        $resZero = $this->actingAs($this->landlord)->patch(route('rooms.update_capacities', $property->id), [
            'capacities' => [
                $room2->id => 3,
                0 => 4,
            ],
        ]);
        $resZero->assertRedirect()->assertSessionHas('error')->assertSessionMissing('success');
        $this->assertSame(2, $room2->fresh()->capacity);

        // Valid control succeeds
        $resOk = $this->actingAs($this->landlord)->patch(route('rooms.update_capacities', $property->id), [
            'capacities' => [
                $room1->id => 4,
                $room2->id => 3,
            ],
        ]);
        $resOk->assertRedirect()->assertSessionHas('success')->assertSessionMissing('error');
        $this->assertSame(4, $room1->fresh()->capacity);
        $this->assertSame(3, $room2->fresh()->capacity);
    }
}
