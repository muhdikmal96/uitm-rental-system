<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class IdentityVerificationStatusNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;
    public int $backoff = 10;

    public string $status;
    public ?string $reason;
    public ?string $landlordName;

    public function __construct(string $status, ?string $reason = null, ?string $landlordName = null)
    {
        $this->status = $status;
        $this->reason = $reason;
        $this->landlordName = $landlordName;
    }

    /**
     * Deliver via both in-app database notification and email (SMTP).
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['database', 'mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        if ($this->status === 'submitted') {
            $name = $this->landlordName ?: 'A landlord';
            return (new MailMessage)
                ->subject("Action Required: Manual e-KYC Review Request — {$name}")
                ->greeting("Hello {$notifiable->name},")
                ->line("**{$name}** has submitted a manual identity verification photo (holding their physical MyKad) for Admin review.")
                ->line('Please inspect the protected watermarked verification photo in the Landlords Directory and approve or reject the request. All verification photos are permanently deleted immediately after your decision.')
                ->action('Review Manual e-KYC', route('admin.landlords'))
                ->line('Thank you.');
        }

        if ($this->status === 'verified') {
            return (new MailMessage)
                ->subject('Identity Verification Approved — UiTM NR Housing Portal')
                ->greeting("Hello {$notifiable->name},")
                ->line('Great news! Your manual e-KYC identity verification has been **approved** by Admin.')
                ->line('Your verification photos have been permanently deleted for your privacy, and you now have full access to publish and manage rental listings.')
                ->action('Go to Landlord Dashboard', route('landlord.properties'))
                ->line('Thank you for verifying your identity.');
        }

        $reasonText = $this->reason
            ? trim($this->reason)
            : 'The submitted photo did not clearly show both your face and physical MyKad details.';

        return (new MailMessage)
            ->subject('Action Required: Manual e-KYC Verification Not Approved')
            ->greeting("Hello {$notifiable->name},")
            ->line('Your recent manual e-KYC identity verification request was reviewed by Admin and **could not be approved**.')
            ->line("**Reason stated:** {$reasonText}")
            ->line('For your privacy, your previous verification photos have been permanently deleted. Please submit a clearer live photo holding your physical MyKad.')
            ->action('Retry Identity Verification', route('landlord.ekyc'))
            ->line('Thank you for your cooperation.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        if ($this->status === 'submitted') {
            $name = $this->landlordName ?: 'A landlord';
            return [
                'type' => 'identity_verification',
                'status' => 'pending_manual_review',
                'title' => 'Manual e-KYC Pending Review',
                'message' => "{$name} submitted a manual identity verification photo for Admin review.",
                'action_url' => route('admin.landlords'),
                'icon' => 'exclamation-circle',
            ];
        }

        if ($this->status === 'verified') {
            return [
                'type' => 'identity_verification',
                'status' => 'verified',
                'title' => 'Identity Verified',
                'message' => 'Your manual e-KYC verification was approved by Admin. You can now publish rental listings.',
                'action_url' => route('landlord.properties'),
                'icon' => 'check-circle',
            ];
        }

        $reasonText = $this->reason
            ? 'Reason: ' . Str::limit(trim($this->reason), 90)
            : 'Please resubmit a clearer live photo holding your physical MyKad.';

        return [
            'type' => 'identity_verification',
            'status' => 'rejected',
            'title' => 'Identity Verification Rejected',
            'message' => "Your manual e-KYC verification was not approved. {$reasonText}",
            'action_url' => route('landlord.ekyc'),
            'icon' => 'exclamation-circle',
        ];
    }
}
