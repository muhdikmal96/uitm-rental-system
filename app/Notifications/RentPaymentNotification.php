<?php

namespace App\Notifications;

use App\Models\MonthlyRentRecord;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class RentPaymentNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;
    public int $backoff = 10;

    public MonthlyRentRecord $record;
    public string $type; // 'slip_submitted', 'payment_verified', 'payment_rejected'
    public ?string $notes;

    public function __construct(MonthlyRentRecord $record, string $type = 'slip_submitted', ?string $notes = null)
    {
        $this->record = $record;
        $this->type = $type;
        $this->notes = $notes;
    }

    public function shouldSend(object $notifiable, string $channel): bool
    {
        // Veto worker-level delivery even when serialized SendQueuedNotifications jobs retain explicit channels.
        return false;
    }

    public function via(object $notifiable): array
    {
        // Retired under deposit-only workflow: stop new dispatches while preserving class compatibility for historical/queued records.
        return [];
    }

    public function toMail(object $notifiable): MailMessage
    {
        $tenantName = $this->record->student?->name ?? 'Student';
        $propertyTitle = $this->record->roomTenant?->room?->property?->title ?? 'Accommodation';
        $month = $this->record->formatted_month;
        $amount = number_format($this->record->amount, 2);

        if ($this->type === 'slip_submitted') {
            return (new MailMessage)
                ->subject("New Rent Payment Slip Submitted - {$month} ({$propertyTitle})")
                ->greeting("Hello {$notifiable->name},")
                ->line("{$tenantName} has submitted a payment receipt slip for **{$month}** rent.")
                ->line("**Amount:** RM {$amount}")
                ->line("**Property:** {$propertyTitle}")
                ->action('Review Rent Ledger', route('landlord.properties'))
                ->line('Please check your bank account and confirm the payment in your landlord dashboard.');
        }

        if ($this->type === 'payment_verified') {
            return (new MailMessage)
                ->subject("Rent Payment Confirmed - {$month} ({$propertyTitle})")
                ->greeting("Hello {$notifiable->name},")
                ->line("Your landlord has confirmed receipt of your rent payment for **{$month}** as **PAID**.")
                ->line("**Amount Confirmed:** RM {$amount}")
                ->action('View My Accommodation', route('student.accommodation'))
                ->line('Thank you for paying your rent on time!');
        }

        return (new MailMessage)
            ->subject("Rent Slip Requires Attention - {$month} ({$propertyTitle})")
            ->greeting("Hello {$notifiable->name},")
            ->line("Your landlord requested clarification regarding your rent payment slip for **{$month}**.")
            ->line("**Note from Landlord:** " . ($this->notes ?: 'Please re-upload a clear and valid bank transfer slip.'))
            ->action('View Accommodation Details', route('student.accommodation'))
            ->line('Please verify your payment and re-upload the receipt slip.');
    }

    public function toArray(object $notifiable): array
    {
        $tenantName = $this->record->student?->name ?? 'Student';
        $propertyTitle = $this->record->roomTenant?->room?->property?->title ?? 'Accommodation';
        $month = $this->record->formatted_month;
        $amount = number_format($this->record->amount, 2);

        if ($this->type === 'slip_submitted') {
            return [
                'type' => 'rent_slip_submitted',
                'title' => 'New Rent Payment Slip Submitted',
                'message' => "{$tenantName} uploaded a payment slip for {$month} (RM {$amount}) at {$propertyTitle}.",
                'action_url' => route('landlord.properties'),
                'record_id' => $this->record->id,
            ];
        }

        if ($this->type === 'payment_verified') {
            return [
                'type' => 'rent_payment_verified',
                'title' => 'Rent Payment Confirmed',
                'message' => "Your rent payment of RM {$amount} for {$month} has been marked as Paid.",
                'action_url' => route('student.accommodation'),
                'record_id' => $this->record->id,
            ];
        }

        return [
            'type' => 'rent_payment_rejected',
            'title' => 'Rent Payment Slip Rejected',
            'message' => "Your payment slip for {$month} was not accepted: " . ($this->notes ?: 'Invalid proof slip.'),
            'action_url' => route('student.accommodation'),
            'record_id' => $this->record->id,
        ];
    }
}
