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

        if ($this->status === 'verified') {
            return (new MailMessage)
                ->subject("Property Listing Approved: {$title}")
                ->greeting("Hello {$notifiable->name},")
                ->line("Great news! Your property listing **{$title}** has been officially verified by UiTM URHP Administration.")
                ->line("Your listing is now live and visible to all registered UiTM students.")
                ->action('View My Properties', route('landlord.properties'))
                ->line('Thank you for providing quality accommodation for UiTM students.');
        }

        return (new MailMessage)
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
        $isVerified = $this->status === 'verified';
        $title = $this->property->title ?? 'Your Property';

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
