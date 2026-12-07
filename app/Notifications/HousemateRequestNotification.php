<?php

namespace App\Notifications;

use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class HousemateRequestNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;
    public int $backoff = 10;

    public User $requester;
    public ?string $inquiryContext;
    public ?int $conversationId;

    /**
     * Create a new notification instance.
     */
    public function __construct(User $requester, ?string $inquiryContext = null, ?int $conversationId = null)
    {
        $this->requester = $requester;
        $this->inquiryContext = $inquiryContext;
        $this->conversationId = $conversationId;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        $channels = ['database'];

        if (method_exists($notifiable, 'wantsEmailFor') && $notifiable->wantsEmailFor('email_housemate_request')) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $requesterName = $this->requester->name ?? 'A student';
        $chatUrl = $this->conversationId ? route('chat.show', ['conversationId' => $this->conversationId]) : route('chat.index');

        return (new MailMessage)
            ->subject("New Housemate Connection Invitation from {$requesterName}")
            ->greeting("Hello {$notifiable->name},")
            ->line("**{$requesterName}** is interested in connecting with you as a potential housemate on the UiTM NR Portal.")
            ->line('Review their lifestyle habits and reach back out to discuss potential room sharing.')
            ->action('View Housemate Message', $chatUrl)
            ->line('You can manage your notification preferences anytime in your settings.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $requesterName = $this->requester->name ?? 'A student';
        $actionUrl = $this->conversationId ? route('chat.show', ['conversationId' => $this->conversationId]) : route('chat.index');

        return [
            'type' => 'housemate_request',
            'title' => 'Housemate Invitation',
            'message' => "{$requesterName} wants to connect with you regarding shared accommodation.",
            'requester_id' => $this->requester->id,
            'requester_name' => $requesterName,
            'action_url' => $actionUrl,
            'icon' => 'user-group',
        ];
    }
}
