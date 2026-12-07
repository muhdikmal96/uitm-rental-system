<?php

namespace Tests\Feature;

use App\Models\MonthlyRentRecord;
use App\Models\Property;
use App\Models\PropertyRoom;
use App\Models\RoomTenant;
use App\Models\User;
use App\Notifications\RentDueReminderNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class RentDueReminderTest extends TestCase
{
    use RefreshDatabase;

    public function test_rent_send_reminders_notifies_unpaid_active_tenants_and_is_idempotent(): void
    {
        $currentMonth = now('Asia/Kuala_Lumpur')->format('Y-m');

        $landlord = User::factory()->create(['role' => 'landlord']);
        $unpaidStudent = User::factory()->create(['role' => 'student', 'gender' => 'Male']);
        $paidStudent = User::factory()->create(['role' => 'student', 'gender' => 'Male']);
        $concludedStudent = User::factory()->create(['role' => 'student', 'gender' => 'Male']);

        $property = Property::create([
            'user_id' => $landlord->id,
            'title' => 'Taman Jasin Permai',
            'address' => 'No 5 Jalan Permai',
            'monthly_rent' => 900,
            'distance_km' => 1.5,
            'room_count' => 3,
            'furnishing' => 'Fully Furnished',
            'status' => 'verified',
        ]);

        $room = PropertyRoom::create([
            'property_id' => $property->id,
            'room_name' => 'Room A',
            'capacity' => 3,
            'is_private' => false,
        ]);

        $unpaidTenant = RoomTenant::create([
            'property_room_id' => $room->id,
            'user_id' => $unpaidStudent->id,
            'share_count' => 1,
            'status' => 'active',
        ]);

        $paidTenant = RoomTenant::create([
            'property_room_id' => $room->id,
            'user_id' => $paidStudent->id,
            'share_count' => 1,
            'status' => 'active',
        ]);

        $concludedTenant = RoomTenant::create([
            'property_room_id' => $room->id,
            'user_id' => $concludedStudent->id,
            'share_count' => 1,
            'status' => 'concluded',
        ]);

        MonthlyRentRecord::create([
            'room_tenant_id' => $unpaidTenant->id,
            'billing_month' => $currentMonth,
            'amount' => 300.00,
            'status' => 'unpaid',
        ]);

        MonthlyRentRecord::create([
            'room_tenant_id' => $paidTenant->id,
            'billing_month' => $currentMonth,
            'amount' => 300.00,
            'status' => 'paid',
            'verified_at' => now(),
        ]);

        MonthlyRentRecord::create([
            'room_tenant_id' => $concludedTenant->id,
            'billing_month' => $currentMonth,
            'amount' => 300.00,
            'status' => 'unpaid',
        ]);

        // First run sends exactly 1 database notification to the unpaid active student
        $this->artisan('rent:send-reminders')
            ->expectsOutput("Sent 1 rent due reminder(s) for {$currentMonth}.")
            ->assertExitCode(0);

        $this->assertSame(1, $unpaidStudent->notifications()->where('type', RentDueReminderNotification::class)->count());
        $this->assertSame(0, $paidStudent->notifications()->where('type', RentDueReminderNotification::class)->count());
        $this->assertSame(0, $concludedStudent->notifications()->where('type', RentDueReminderNotification::class)->count());

        // Second run must be idempotent (0 duplicates)
        $this->artisan('rent:send-reminders')
            ->expectsOutput("Sent 0 rent due reminder(s) for {$currentMonth}.")
            ->assertExitCode(0);

        $this->assertSame(1, $unpaidStudent->notifications()->where('type', RentDueReminderNotification::class)->count());
    }

    public function test_cron_webhook_rejects_missing_or_invalid_secret_and_accepts_valid_secret(): void
    {
        Notification::fake();

        // 1. Secret unset -> 403
        config(['services.cron.secret' => '']);
        $this->postJson(route('cron.rent_reminders'), [], ['X-Cron-Secret' => 'anything'])
            ->assertForbidden();

        // 2. Wrong secret -> 403
        config(['services.cron.secret' => 'super-secret-cron-token']);
        $this->postJson(route('cron.rent_reminders'), [], ['X-Cron-Secret' => 'wrong-token'])
            ->assertForbidden();

        // 3. Valid secret -> 200
        $this->postJson(route('cron.rent_reminders'), [], ['X-Cron-Secret' => 'super-secret-cron-token'])
            ->assertOk()
            ->assertJson(['success' => true]);
    }
}
