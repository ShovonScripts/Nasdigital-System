<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FeatureCard extends Model
{
    protected $fillable = [
        'type',       // Card variant: promo | carousel | youtube | quote
        'title',      // Card heading text
        'image',      // Image URL/path shown on promo/carousel cards
        'link',       // Destination URL the card links to
        'cta_label',  // Call-to-action button text (e.g. "Learn more")
        'options',    // Type-specific config JSON (e.g. {"youtube":"https://…"})
        'is_active',  // Whether the card is published/visible
        'sort_order', // Manual ordering position; lower appears first
    ];

    protected $casts = [
        'options' => 'array',
        'is_active' => 'boolean',
    ];

    public function typeLabel(): string
    {
        return match ($this->type) {
            'promo' => 'Promotional',
            'carousel' => 'Carousel',
            'youtube' => 'YouTube',
            'quote' => 'Quote',
            default => ucfirst($this->type),
        };
    }
}
