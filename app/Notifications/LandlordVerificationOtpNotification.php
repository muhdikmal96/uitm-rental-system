<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class LandlordVerificationOtpNotification extends Notification
{
    use Queueable;

    public string $code;
    public ?string $name;

    /**
     * Create a new notification instance.
     */
    public function __construct(string $code, ?string $name = null)
    {
        $this->code = $code;
        $this->name = $name;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $name = $this->name ?? ($notifiable->name ?? 'Landlord');
        $email = $notifiable->email ?? ($notifiable->routes['mail'] ?? '');

        return (new MailMessage)
            ->subject("URHP UiTM Jasin — 6-Digit Verification Code: {$this->code}")
            ->view('emails.landlord-otp', [
                'user' => (object)[
                    'name' => $name,
                    'email' => $email,
                ],
                'code' => $this->code,
            ]);
    }
}
