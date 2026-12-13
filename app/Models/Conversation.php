<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Conversation extends Model
{
    public const CREATED_AT = 'started_at';

    public const UPDATED_AT = 'updated_at';

    protected $fillable = [
        'visitor_id',         // Owner visitor (FK → visitors.id)
        'session_id',         // Session/client token the chat belongs to
        'status',             // Current chat state: active | waiting | resolved | human_requested
        'current_page',       // URL the visitor was viewing when chatting
        'page_title',         // Page title at the time of chatting
        'message_count',      // Number of messages in this conversation
        'started_at',         // When the conversation began (acts as created_at)
        'ended_at',           // When the chat was resolved/closed (null = still open)
        'human_requested_at', // When the visitor asked to speak to a human
        'ip_address',         // IP address (snapshot for the chat)
        'country',            // Approx. country (geo-IP)
        'city',               // Approx. city (geo-IP)
        'device',             // Device class, e.g. "Desktop"/"Mobile"
        'browser',            // Browser name/version
    ];

    protected function casts(): array
    {
        return [
            'started_at' => 'datetime',
            'ended_at' => 'datetime',
            'human_requested_at' => 'datetime',
        ];
    }

    public function visitor(): BelongsTo
    {
        return $this->belongsTo(Visitor::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }
}
