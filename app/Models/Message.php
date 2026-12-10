<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'conversation_id',
        'user_id',
        'body',
        'attachment_path',
        'is_read',
    ];

    protected $appends = [
        'attachment_url',
    ];

    public function getAttachmentUrlAttribute(): ?string
    {
        if (empty($this->attachment_path)) {
            return null;
        }

        return route('chat.attachment', [
            'conversationId' => $this->conversation_id,
            'messageId' => $this->id,
        ]);
    }

    /**
     * Get the conversation that this message belongs to.
     */
    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    /**
     * The author/sender of this message.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
