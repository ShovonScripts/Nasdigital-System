<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KnowledgeEntry extends Model
{
    protected $fillable = [
        'category',   // Topic/category grouping, e.g. "about_founder", "services", "contact"
        'content',    // The knowledge/answer text the chatbot uses for this category
        'keywords',   // Comma-separated search keywords matching visitor questions
        'active',     // Whether this knowledge entry is active/usable by the bot
        'sort_order', // Manual ordering position; lower appears first
    ];

    protected function casts(): array
    {
        return [
            'active' => 'boolean',
        ];
    }
}
