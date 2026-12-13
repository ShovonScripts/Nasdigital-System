<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HumanRequest extends Model
{
    protected $fillable = [
        'visitor_id',      // Visitor who asked for a human (FK → visitors.id)
        'conversation_id', // Chat they asked from (FK → conversations.id)
        'session_id',      // Session token of the requester
        'status',          // Request lifecycle state: pending | contacted | resolved
        'latest_message',  // The visitor's last message sent before/with the request
        'current_page',    // URL the visitor was on when requesting a human
        'caller_name',     // Name the visitor provided for contact
        'contact_info',    // Contact handle the visitor provided (e.g. WhatsApp number / Telegram)
        'contact_platform',// Which channel they want contact on (whatsapp/telegram/email/…)
        'contacted_at',    // When a staff member contacted them (null = not yet)
        'telegram_sent',   // Whether a Telegram notification was sent about this request
    ];

    protected function casts(): array
    {
        return [
            'requested_at' => 'datetime',
            'contacted_at' => 'datetime',
            'telegram_sent' => 'boolean',
        ];
    }

    public function visitor(): BelongsTo
    {
        return $this->belongsTo(Visitor::class);
    }

    public function conversation(): BelongsTo
    {
        return $this->belongsTo(Conversation::class);
    }
}
