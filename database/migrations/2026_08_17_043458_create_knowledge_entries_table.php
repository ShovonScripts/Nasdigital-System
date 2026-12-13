<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('knowledge_entries', function (Blueprint $table) {
            $table->id();                          // Primary key (auto-increment)
            $table->string('category', 100);       // Topic/category grouping, e.g. "about_founder", "services", "contact", "pricing"
            $table->text('content');               // The knowledge/answer text the chatbot uses for this category
            $table->text('keywords')->nullable();  // Comma-separated search keywords that match visitor questions
            $table->boolean('active')->default(true); // Whether this knowledge entry is active/usable by the bot
            $table->timestamps();                  // created_at / updated_at

            $table->index(['category']);           // Speeds up queries filtered by category
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('knowledge_entries');
    }
};
