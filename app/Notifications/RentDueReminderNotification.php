<?php

namespace App\Notifications;

use App\Models\MonthlyRentRecord;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RentDueReminderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;
    public int $backoff = 10;

    public MonthlyRentRecord $record;

    public function __construct(MonthlyRentRecord $record)
    {
        $this->record = $record;
    }

    public function via(object $notifiable): array
    {
        $channels = ['database'];

        if (method_exists($notifiable, 'wantsEmailFor') && $notifiable->wantsEmailFor('email_application_status')) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    public function toMail(object $notifiable): MailMessage
    {
        $propertyTitle = $this->record->roomTenant?->room?->property?->title ?? 'your rental accommodation';
        $month = $this->record->formatted_month;
        $amount = number_format((float) $this->record->amount, 2);

        return (new MailMessage)
            ->subject("Monthly Rent Payment Reminder - {$month} ({$propertyTitle})")
            ->greeting("Hello {$notifiable->name},")
            ->line("This is a friendly reminder that your monthly rent for **{$month}** at **{$propertyTitle}** is currently unpaid.")
            ->line("**Amount Due:** RM {$amount}")
            ->action('Upload Payment Slip', route('student.accommodation'))
            ->line('Please submit your bank transfer receipt slip in your My Accommodation portal once payment is made.');
    }

    public function toArray(object $notifiable): array
    {
        $propertyTitle = $this->record->roomTenant?->room?->property?->title ?? 'Accommodation';
        $month = $this->record->formatted_month;
        $amount = number_format((float) $this->record->amount, 2);

        return [
            'type' => 'rent_due_reminder',
            'billing_month' => $this->record->billing_month,
            'record_id' => $this->record->id,
            'title' => "Rent Due Reminder: {$month}",
            'message' => "Your rent of RM {$amount} for {$month} at {$propertyTitle} is due. Please upload your payment slip.",
            'action_url' => route('student.accommodation'),
        ];
    }
}
