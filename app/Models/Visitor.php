<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Visitor extends Model
{
    protected $fillable = [
        'session_id', 'name', 'email', 'phone', 'ip_address', 'country', 'city',
        'browser', 'device', 'os', 'language', 'screen_resolution', 'referrer', 'user_agent',
        'total_conversations', 'total_messages',
    ];

    protected function casts(): array
    {
        return [
            'first_visit' => 'datetime',
            'last_visit' => 'datetime',
        ];
    }

    public function conversations(): HasMany
    {
        return $this->hasMany(Conversation::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(Message::class);
    }
}
