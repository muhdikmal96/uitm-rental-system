<?php

namespace App\Notifications;

use App\Models\Conversation;
use App\Models\Message;
use App\Models\User;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use Illuminate\Support\Str;

class NewMessageReceivedNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;
    public int $backoff = 10;

    public User $sender;
    public Message $message;
    public Conversation $conversation;

    /**
     * Create a new notification instance.
     */
    public function __construct(User $sender, Message $message, Conversation $conversation)
    {
        $this->sender = $sender;
        $this->message = $message;
        $this->conversation = $conversation;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        $channels = ['database'];

        if (method_exists($notifiable, 'wantsEmailFor') && $notifiable->wantsEmailFor('email_chat_message')) {
            $channels[] = 'mail';
        }

        return $channels;
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $senderName = $this->sender->name ?? 'A user';
        $preview = Str::limit($this->message->body ?? '', 120);
        $convId = $this->conversation->id ?? null;
        $chatUrl = $convId ? route('chat.show', ['conversationId' => $convId]) : route('chat.index');

        return (new MailMessage)
            ->subject("New Message from {$senderName} - UiTM NR Accommodation Portal")
            ->greeting("Hello {$notifiable->name},")
            ->line("You received a new direct message from **{$senderName}**:")
            ->line("\"{$preview}\"")
            ->action('View & Reply in Chat', $chatUrl)
            ->line('You can customize your notification preferences anytime in your account settings.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        $senderName = $this->sender->name ?? 'A user';
        $convId = $this->conversation->id ?? null;
        $chatUrl = $convId ? route('chat.show', ['conversationId' => $convId]) : route('chat.index');

        return [
            'type' => 'chat_message',
            'title' => 'New Message',
            'message' => "{$senderName}: " . Str::limit($this->message->body ?? '', 60),
            'sender_id' => $this->sender->id ?? null,
            'sender_name' => $senderName,
            'conversation_id' => $convId,
            'action_url' => $chatUrl,
            'icon' => 'chat',
        ];
    }
}
