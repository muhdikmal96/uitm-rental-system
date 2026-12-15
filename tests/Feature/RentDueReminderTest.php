<?php

namespace Tests\Feature;

use App\Models\MonthlyRentRecord;
use App\Models\Property;
use App\Models\PropertyRoom;
use App\Models\RoomTenant;
use App\Models\User;
use App\Notifications\RentDueReminderNotification;
use App\Notifications\RentPaymentNotification;
use Illuminate\Console\Scheduling\Schedule;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Notifications\SendQueuedNotifications;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;
use Tests\TestCase;

class RentDueReminderTest extends TestCase
{
    use RefreshDatabase;

    public function test_rent_reminder_command_schedule_and_cron_webhook_are_retired(): void
    {
        // 1. Artisan command rent:send-reminders is absent
        $this->assertArrayNotHasKey('rent:send-reminders', Artisan::all());

        // 2. Schedule does not register rent:send-reminders
        $scheduleEvents = collect(app(Schedule::class)->events())->map(
            fn ($event) => (string) ($event->command ?? $event->getSummaryForDisplay())
        );
        $this->assertFalse(
            $scheduleEvents->contains(fn (string $cmd) => str_contains($cmd, 'rent:send-reminders')),
            'rent:send-reminders must not remain scheduled.'
        );

        // 3. Cron webhook route is absent and HTTP POST returns 404 even with a secret header
        $this->assertFalse(Route::has('cron.rent_reminders'));
        config(['services.cron.secret' => 'super-secret-cron-token']);

        $this->postJson('/cron/rent-reminders', [], ['X-Cron-Secret' => 'super-secret-cron-token'])
            ->assertNotFound();
    }

    public function test_retired_rent_notifications_remain_compatible_for_history_and_stop_new_dispatches(): void
    {
        $landlord = User::factory()->create(['role' => 'landlord']);
        $student = User::factory()->create(['role' => 'student', 'gender' => 'Male']);

        $property = Property::create([
            'user_id' => $landlord->id,
            'title' => 'Historical Residence',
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

        $tenant = RoomTenant::create([
            'property_room_id' => $room->id,
            'user_id' => $student->id,
            'share_count' => 1,
            'status' => 'active',
        ]);

        $record = MonthlyRentRecord::create([
            'room_tenant_id' => $tenant->id,
            'billing_month' => '2026-10',
            'amount' => 300.00,
            'status' => 'unpaid',
        ]);

        $reminder = new RentDueReminderNotification($record);
        $payment = new RentPaymentNotification($record, 'payment_verified');

        $this->assertTrue(is_subclass_of(RentDueReminderNotification::class, ShouldQueue::class));
        $this->assertTrue(is_subclass_of(RentPaymentNotification::class, ShouldQueue::class));

        // Serialization round-trip succeeds for any legacy queued jobs
        $unserializedReminder = unserialize(serialize($reminder));
        $unserializedPayment = unserialize(serialize($payment));
        $this->assertSame($record->id, $unserializedReminder->record->id);
        $this->assertSame($record->id, $unserializedPayment->record->id);

        // No channels are returned, preventing any new database or mail dispatches
        $this->assertSame([], $unserializedReminder->via($student));
        $this->assertSame([], $unserializedPayment->via($student));

        $student->notify($reminder);
        $student->notify($payment);
        $this->assertSame(0, $student->notifications()->count());
    }

    public function test_serialized_queued_jobs_with_explicit_channels_do_not_deliver_and_preserve_history(): void
    {
        $landlord = User::factory()->create(['role' => 'landlord', 'email' => 'landlord-hist@test.com']);
        $student = User::factory()->create([
            'role' => 'student',
            'gender' => 'Male',
            'email' => 'student-hist@student.uitm.edu.my',
            'notification_preferences' => ['email_application_status' => true],
        ]);

        $property = Property::create([
            'user_id' => $landlord->id,
            'title' => 'Historical Queue Test House',
            'address' => 'No 10 Jalan Permai',
            'monthly_rent' => 800,
            'distance_km' => 1.5,
            'room_count' => 2,
            'furnishing' => 'Fully Furnished',
            'status' => 'verified',
        ]);

        $room = PropertyRoom::create([
            'property_id' => $property->id,
            'room_name' => 'Room 1',
            'capacity' => 2,
            'is_private' => false,
        ]);

        $tenant = RoomTenant::create([
            'property_room_id' => $room->id,
            'user_id' => $student->id,
            'share_count' => 1,
            'status' => 'active',
        ]);

        $record = MonthlyRentRecord::create([
            'room_tenant_id' => $tenant->id,
            'billing_month' => '2026-10',
            'amount' => 400.00,
            'status' => 'unpaid',
        ]);

        // Seed an existing historical database notification row to prove history is preserved
        $historicalId = (string) Str::uuid();
        DB::table('notifications')->insert([
            'id' => $historicalId,
            'type' => RentDueReminderNotification::class,
            'notifiable_type' => User::class,
            'notifiable_id' => $student->id,
            'data' => json_encode(['type' => 'rent_due_reminder', 'billing_month' => '2026-09']),
            'created_at' => now()->subMonth(),
            'updated_at' => now()->subMonth(),
        ]);

        $transport = app('mailer')->getSymfonyTransport();
        if (method_exists($transport, 'flush')) {
            $transport->flush();
        }

        $jobs = [
            new SendQueuedNotifications($student, new RentDueReminderNotification($record), ['database']),
            new SendQueuedNotifications($student, new RentDueReminderNotification($record), ['mail']),
            new SendQueuedNotifications($student, new RentPaymentNotification($record, 'payment_verified'), ['database']),
            new SendQueuedNotifications($student, new RentPaymentNotification($record, 'payment_verified'), ['mail']),
        ];

        foreach ($jobs as $job) {
            $restored = unserialize(serialize($job));
            app()->call([$restored, 'handle']);
        }

        // Only the 1 pre-existing historical notification row exists; zero new rows or array-mail messages
        $this->assertSame(1, $student->notifications()->count());
        $this->assertDatabaseHas('notifications', ['id' => $historicalId]);
        $this->assertCount(0, $transport->messages());
    }
}
