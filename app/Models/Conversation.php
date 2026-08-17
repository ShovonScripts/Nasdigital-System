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
        'visitor_id', 'session_id', 'status', 'current_page', 'page_title',
        'message_count', 'started_at', 'ended_at', 'human_requested_at',
        'ip_address', 'country', 'city', 'device', 'browser',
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
