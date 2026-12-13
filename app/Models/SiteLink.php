<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteLink extends Model
{
    protected $fillable = [
        'title',    // Display name of the link card (e.g. "NasHub")
        'sub',      // Short subtitle/tagline shown under the title
        'url',      // Destination URL (http/https, relative path, or mailto:)
        'about',    // Longer description / hover tooltip text for the card
        'icon',     // Font Awesome icon class, e.g. "fa-solid fa-house"
        'sort_order', // Manual ordering position; lower appears first
        'is_active',  // Whether this link card is published/visible
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
