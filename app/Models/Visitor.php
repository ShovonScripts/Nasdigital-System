<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Visitor extends Model
{
    protected $fillable = [
        'session_id',        // Unique browser/session token identifying this visitor
        'name',              // Visitor-provided name (from chat or contact form)
        'email',             // Visitor-provided email address
        'phone',             // Visitor-provided phone number
        'ip_address',        // IP address of the visitor
        'country',           // Approx. country (geo-IP) — "Unknown" if not resolved
        'city',              // Approx. city (geo-IP)
        'browser',           // Browser name/version, e.g. "Chrome 151.0.0.0"
        'device',            // Device class, e.g. "Desktop", "Mobile", "Tablet"
        'os',                // Operating system, e.g. "Windows 10"
        'language',          // Browser language(s), e.g. "en-US,en;q=0.9"
        'screen_resolution', // Viewport/screen size, e.g. "1920x1080"
        'referrer',          // Page URL the visitor came from
        'user_agent',        // Full raw User-Agent header string
        'total_conversations', // Total chat conversations the visitor has had
        'total_messages',    // Total messages exchanged with this visitor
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
