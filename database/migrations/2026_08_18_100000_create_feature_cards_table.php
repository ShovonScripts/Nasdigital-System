<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('feature_cards', function (Blueprint $table) {
            $table->id();                                             // Primary key (auto-increment)
            $table->string('type', 30);                               // Card variant: promo | carousel | youtube | quote
            $table->string('title', 200)->nullable();                 // Card heading text
            $table->string('image', 255)->nullable();                 // Image URL/path shown on promo/carousel cards
            $table->string('link', 2048)->nullable();                 // Destination URL the card links to
            $table->string('cta_label', 60)->nullable();              // Call-to-action button text (e.g. "Learn more")
            $table->json('options')->nullable();                      // Type-specific config JSON (e.g. {"youtube":"https://…"})
            $table->boolean('is_active')->default(true);              // Whether the card is published/visible
            $table->unsignedInteger('sort_order')->default(0);        // Manual ordering position; lower appears first
            $table->timestamps();                                     // created_at / updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('feature_cards');
    }
};
