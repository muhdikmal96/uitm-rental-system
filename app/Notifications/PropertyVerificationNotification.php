<?php

namespace App\Notifications;

use App\Models\Property;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class PropertyVerificationNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;
    public int $backoff = 10;

    public Property $property;
    public string $status;
    public ?string $rejectionReason;

    /**
     * Create a new notification instance.
     */
    public function __construct(Property $property, string $status, ?string $rejectionReason = null)
    {
        $this->property = $property;
        $this->status = $status;
        $this->rejectionReason = $rejectionReason;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        $channels = ['database'];

        if (method_exists($notifiable, 'wantsEmailFor') && $notifiable->wantsEmailFor('email_property_verification')) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $title = $this->property->title ?? 'Your Property';

        if ($this->status === 'submitted') {
            return (new MailMessage)
                ->subject("Property Listing Submitted: {$title}")
                ->greeting("Hello {$notifiable->name},")
                ->line("Your property listing **{$title}** has been submitted successfully and is now in the queue for UiTM URHP Administration verification.")
                ->line("We will notify you by email and in-portal notification as soon as our team completes the review.")
                ->action('View My Properties', route('landlord.properties'))
                ->line('Thank you for listing your accommodation on the UiTM Jasin Non-Resident Portal.');
        }

        if ($this->status === 'pending_review') {
            $landlordName = $this->property->landlord?->name ?? 'A landlord';
            return (new MailMessage)
                ->subject("New Property Pending Verification: {$title}")
                ->greeting("Hello {$notifiable->name},")
                ->line("**{$landlordName}** has submitted a new rental property listing (**{$title}**) for URHP verification.")
                ->line("Please review the submitted ownership document, property photos, and details in the Admin Verification Queue.")
                ->action('Review Property Listing', route('admin.properties'))
                ->line('Thank you.');
        }

        if ($this->status === 'verified') {
            return (new MailMessage)
                ->success()
                ->subject("Property Listing Approved: {$title}")
                ->greeting("Hello {$notifiable->name},")
                ->line("Great news! Your property listing **{$title}** has been officially verified by UiTM URHP Administration.")
                ->line("Your listing is now live and visible to all registered UiTM students.")
                ->action('View My Properties', route('landlord.properties'))
                ->line('Thank you for providing quality accommodation for UiTM students.');
        }

        return (new MailMessage)
            ->error()
            ->subject("Action Required: Property Listing Not Approved - {$title}")
            ->greeting("Hello {$notifiable->name},")
            ->line("Your property listing **{$title}** was reviewed by UiTM URHP Administration and requires revisions.")
            ->line("**Reason stated:** " . ($this->rejectionReason ?: 'Documentation did not meet verification criteria.'))
            ->line("Please re-upload clear proof of ownership (e.g. utility bill) to re-enter the verification queue.")
            ->action('Manage Listing', route('landlord.properties'))
            ->line('Thank you for your cooperation.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $title = $this->property->title ?? 'Your Property';

        if ($this->status === 'submitted') {
            return [
                'type' => 'property_verification',
                'status' => 'submitted',
                'title' => 'Listing Submitted',
                'message' => "Your listing '{$title}' was submitted and is awaiting URHP Admin verification.",
                'property_id' => $this->property->id,
                'action_url' => route('landlord.properties'),
                'icon' => 'clock',
            ];
        }

        if ($this->status === 'pending_review') {
            $landlordName = $this->property->landlord?->name ?? 'A landlord';
            return [
                'type' => 'property_verification',
                'status' => 'pending_review',
                'title' => 'New Listing Pending Review',
                'message' => "{$landlordName} submitted '{$title}' for URHP verification.",
                'property_id' => $this->property->id,
                'action_url' => route('admin.properties'),
                'icon' => 'clock',
            ];
        }

        $isVerified = $this->status === 'verified';

        return [
            'type' => 'property_verification',
            'status' => $this->status,
            'title' => $isVerified ? 'Listing Approved' : 'Listing Needs Revision',
            'message' => $isVerified
                ? "Your listing '{$title}' has been approved and is now live."
                : "Listing '{$title}' was rejected: " . Str::limit($this->rejectionReason ?? 'Needs revision', 70),
            'property_id' => $this->property->id,
            'action_url' => route('landlord.properties'),
            'icon' => $isVerified ? 'check-circle' : 'exclamation-circle',
        ];
    }
}
