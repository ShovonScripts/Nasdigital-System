<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_links', function (Blueprint $table) {
            $table->id();                                                        // Primary key (auto-increment)
            $table->string('title', 200);                                        // Display name of the link card (e.g. "NasHub")
            $table->string('sub', 200)->nullable();                              // Short subtitle/tagline shown under the title
            $table->string('url', 500);                                          // Destination URL (http/https, relative path, or mailto:)
            $table->text('about')->nullable();                                   // Longer description / hover tooltip text for the card
            $table->string('icon', 100)->nullable();                             // Font Awesome icon class, e.g. "fa-solid fa-house"
            $table->unsignedInteger('sort_order')->default(0);                   // Manual ordering position; lower appears first
            $table->timestamps();                                                // created_at / updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_links');
    }
};
