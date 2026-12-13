<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Message extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'conversation_id', // Parent chat (FK → conversations.id)
        'visitor_id',      // Sender visitor (FK → visitors.id)
        'session_id',      // Session token of the sender
        'role',            // Who sent it: user=visitor, assistant=AI, human=staff, system=internal
        'message',         // The message body text
        'message_type',    // Message kind (e.g. "text", "image", "file")
        'ai_model',        // AI model used to generate an assistant reply (e.g. "openai/gpt-oss-120b")
        'ai_latency_ms',   // How long the AI took to reply, in milliseconds
        'telegram_sent',   // Whether this message was forwarded to Telegram
    ];

    protected function casts(): array
    {
        return [
            'telegram_sent' => 'boolean',
        ];
    }

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }

    public function visitor(): BelongsTo
    {
        return $this->belongsTo(Visitor::class);
    }
}
