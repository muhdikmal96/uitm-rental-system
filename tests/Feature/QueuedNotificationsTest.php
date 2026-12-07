<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\HousemateRequestNotification;
use App\Notifications\IdentityVerificationStatusNotification;
use App\Notifications\LandlordVerificationOtpNotification;
use App\Notifications\NewMessageReceivedNotification;
use App\Notifications\PropertyVerificationNotification;
use App\Notifications\RentDueReminderNotification;
use App\Notifications\RentPaymentNotification;
use App\Notifications\RoomApplicationNotification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class QueuedNotificationsTest extends TestCase
{
    use RefreshDatabase;

    public function test_non_blocking_notifications_implement_should_queue_and_otp_stays_sync(): void
    {
        $queuedClasses = [
            RoomApplicationNotification::class,
            NewMessageReceivedNotification::class,
            RentDueReminderNotification::class,
            RentPaymentNotification::class,
            PropertyVerificationNotification::class,
            IdentityVerificationStatusNotification::class,
            HousemateRequestNotification::class,
        ];

        foreach ($queuedClasses as $class) {
            $this->assertTrue(
                is_subclass_of($class, ShouldQueue::class),
                "{$class} should implement ShouldQueue."
            );
        }

        $this->assertFalse(
            is_subclass_of(LandlordVerificationOtpNotification::class, ShouldQueue::class),
            'LandlordVerificationOtpNotification must stay synchronous for instant OTP delivery.'
        );
    }

    public function test_queued_notification_dispatches_cleanly(): void
    {
        Notification::fake();

        $landlord = User::factory()->create(['role' => 'landlord']);
        $landlord->notify(new IdentityVerificationStatusNotification('approved', null, $landlord->name));

        Notification::assertSentTo($landlord, IdentityVerificationStatusNotification::class);
    }
}
