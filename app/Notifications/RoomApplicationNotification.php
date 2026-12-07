<?php

namespace App\Notifications;

use App\Models\RentalApplication;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class RoomApplicationNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;
    public int $backoff = 10;

    public RentalApplication $application;
    public string $type; // 'new_application', 'approved', 'rejected'
    public ?string $notes;

    /**
     * Create a new notification instance.
     */
    public function __construct(RentalApplication $application, string $type = 'new_application', ?string $notes = null)
    {
        $this->application = $application;
        $this->type = $type;
        $this->notes = $notes;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        $channels = ['database'];

        // Determine relevant email preference key based on notification recipient/type
        $prefKey = in_array($this->type, ['new_application', 'withdrawn'], true)
            ? 'email_rental_application'   // For Landlords receiving new/withdrawn application updates
            : 'email_application_status';  // For Students receiving approval/rejection/expiry updates

        if (method_exists($notifiable, 'wantsEmailFor') && $notifiable->wantsEmailFor($prefKey)) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $room = $this->application->room;
        $roomName = $room->room_name ?? 'Room';
        $propertyTitle = $room?->property?->title ?? 'Accommodation';
        $studentName = $this->application->student->name ?? 'A student';

        if ($this->type === 'new_application') {
            return (new MailMessage)
                ->subject("New Room Application: {$roomName} - {$propertyTitle}")
                ->greeting("Hello {$notifiable->name},")
                ->line("You received a new room tenancy application from **{$studentName}**.")
                ->line("**Room:** {$roomName} at {$propertyTitle}")
                ->line("**Stay Period:** {$this->application->check_in_date?->format('d M Y')} until {$this->application->check_out_date?->format('d M Y')}")
                ->action('Review Application', route('landlord.properties'))
                ->line('Please log in to your landlord dashboard to approve or decline this request.');
        }

        if ($this->type === 'contract_offered') {
            return (new MailMessage)
                ->subject("Tenancy Contract Offered: {$roomName} - {$propertyTitle}")
                ->greeting("Hello {$notifiable->name},")
                ->line("Great news! The landlord has pre-approved your application and issued a **Digital Tenancy Agreement** for **{$roomName}** at **{$propertyTitle}**.")
                ->line("Please review the contract terms, house rules, and sign the digital agreement to proceed with your booking.")
                ->action('Review & Sign Agreement', route('student.accommodation'))
                ->line('Please sign the agreement promptly to secure your room allocation.');
        }

        if ($this->type === 'agreement_signed') {
            return (new MailMessage)
                ->subject("Agreement Signed by Student: {$roomName}")
                ->greeting("Hello {$notifiable->name},")
                ->line("**{$studentName}** has read and electronically signed the Tenancy Agreement for **{$roomName}** at **{$propertyTitle}**.")
                ->line("The student has now been directed to transfer the required security deposit.")
                ->action('View Applications', route('landlord.properties'))
                ->line('You will be notified as soon as the deposit payment receipt is submitted.');
        }

        if ($this->type === 'deposit_submitted') {
            return (new MailMessage)
                ->subject("Deposit Receipt Uploaded: {$roomName}")
                ->greeting("Hello {$notifiable->name},")
                ->line("**{$studentName}** has submitted proof of deposit payment for **{$roomName}** at **{$propertyTitle}**.")
                ->line("Please inspect the receipt and confirm the funds in your bank account to finalize room allocation.")
                ->action('Verify Deposit Receipt', route('landlord.properties'))
                ->line('Confirming the deposit will officially assign the room to this student.');
        }

        if ($this->type === 'deposit_rejected') {
            return (new MailMessage)
                ->subject("Deposit Receipt Requires Re-upload: {$roomName}")
                ->greeting("Hello {$notifiable->name},")
                ->line("Your deposit payment slip for **{$roomName}** at **{$propertyTitle}** could not be verified by the landlord.")
                ->line("**Note from Landlord:** " . ($this->notes ?: 'Please provide a clear and valid transaction slip.'))
                ->action('Re-upload Transfer Receipt', route('student.accommodation'))
                ->line('Please submit a valid receipt to complete your room booking.');
        }

        if ($this->type === 'approved') {
            return (new MailMessage)
                ->subject("Tenancy Application Approved! - {$roomName}")
                ->greeting("Congratulations {$notifiable->name}!")
                ->line("Your rental application for **{$roomName}** at **{$propertyTitle}** has been approved by the landlord.")
                ->line("You are now officially listed as a verified tenant for this accommodation unit.")
                ->action('View My Accommodation', route('student.accommodation'))
                ->line('Welcome to your new home! Please check your dashboard for further details.');
        }

        if ($this->type === 'withdrawn') {
            return (new MailMessage)
                ->subject("Application Withdrawn by Student: {$roomName}")
                ->greeting("Hello {$notifiable->name},")
                ->line("**{$studentName}** has withdrawn their tenancy application for **{$roomName}** at **{$propertyTitle}**.")
                ->line("**Reason:** " . ($this->notes ?: 'Withdrawn by student.'))
                ->action('View Properties', route('landlord.properties'))
                ->line('The room remains open for other prospective UiTM student applicants.');
        }

        if ($this->type === 'expired') {
            return (new MailMessage)
                ->subject("Tenancy Application Expired: {$roomName} - {$propertyTitle}")
                ->greeting("Hello {$notifiable->name},")
                ->line("The tenancy application for **{$roomName}** at **{$propertyTitle}** has expired automatically.")
                ->line("**Details:** " . ($this->notes ?: 'Action deadline elapsed without completion.'))
                ->action(
                    $notifiable->role === 'landlord' ? 'View Properties' : 'Browse Listings',
                    $notifiable->role === 'landlord' ? route('landlord.properties') : route('properties.directory')
                )
                ->line('You may submit or review other available accommodation options in the portal.');
        }

        // Rejected
        return (new MailMessage)
            ->subject("Update on your Rental Application - {$roomName}")
            ->greeting("Hello {$notifiable->name},")
            ->line("Your application for **{$roomName}** at **{$propertyTitle}** could not be accepted at this time.")
            ->line("**Landlord note:** " . ($this->notes ?: ($this->application->landlord_notes ?? 'Room slot is no longer available.')))
            ->action('Browse Other Listings', route('properties.directory'))
            ->line('Do not worry, there are many other verified student listings available in our directory.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $room = $this->application->room;
        $roomName = $room->room_name ?? 'Room';
        $propertyTitle = $room?->property?->title ?? 'Accommodation';
        $studentName = $this->application->student->name ?? 'A student';

        $title = match ($this->type) {
            'new_application' => 'New Rental Application',
            'contract_offered' => 'Tenancy Agreement Offered',
            'agreement_signed' => 'Tenancy Agreement Signed',
            'deposit_submitted' => 'Deposit Payment Submitted',
            'deposit_rejected' => 'Deposit Receipt Rejected',
            'approved' => 'Tenancy Active & Room Assigned',
            'rejected' => 'Application Declined',
            'withdrawn' => 'Application Withdrawn',
            'expired' => 'Application Expired',
            default => 'Rental Application Update',
        };

        $message = match ($this->type) {
            'new_application' => "{$studentName} applied for {$roomName} at {$propertyTitle}.",
            'contract_offered' => "Landlord offered a Tenancy Contract for {$roomName} at {$propertyTitle}. Please review and sign within 48 hours.",
            'agreement_signed' => "{$studentName} signed the Tenancy Agreement for {$roomName}. Awaiting deposit payment within 48 hours.",
            'deposit_submitted' => "{$studentName} uploaded a deposit payment slip for {$roomName}. Please verify.",
            'deposit_rejected' => "Your deposit receipt for {$roomName} was rejected. Please re-upload within 48 hours.",
            'approved' => "Deposit verified! Your tenancy for {$roomName} at {$propertyTitle} is now officially active.",
            'rejected' => "Your application for {$roomName} was declined.",
            'withdrawn' => "{$studentName} withdrew their application for {$roomName} at {$propertyTitle}.",
            'expired' => $this->notes ?: "The application for {$roomName} at {$propertyTitle} has expired automatically.",
            default => "Update regarding {$roomName} application.",
        };

        $actionUrl = ($notifiable->role === 'landlord')
            ? route('landlord.properties')
            : route('student.accommodation');

        $icon = match ($this->type) {
            'new_application' => 'clipboard-document-check',
            'contract_offered' => 'document-text',
            'agreement_signed' => 'pencil-square',
            'deposit_submitted' => 'banknotes',
            'deposit_rejected' => 'exclamation-circle',
            'approved' => 'check-circle',
            'rejected' => 'x-circle',
            'withdrawn' => 'arrow-uturn-left',
            'expired' => 'clock',
            default => 'bell',
        };

        return [
            'type' => 'room_application',
            'application_type' => $this->type,
            'title' => $title,
            'message' => $message,
            'application_id' => $this->application->id,
            'action_url' => $actionUrl,
            'icon' => $icon,
        ];
    }
}
