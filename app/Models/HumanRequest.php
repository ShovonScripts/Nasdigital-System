<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HumanRequest extends Model
{
    protected $fillable = [
        'visitor_id', 'conversation_id', 'session_id', 'status',
        'latest_message', 'current_page', 'caller_name', 'telegram',
        'contacted_at', 'telegram_sent',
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