<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();                        // Primary key (auto-increment)
            $table->string('key', 100)->unique();// Unique setting identifier, e.g. "hero_title", "site_name", "social_links"
            $table->text('value')->nullable();   // Stored value; plain string for single fields, JSON string for arrays (e.g. slides/pills)
            $table->timestamps();                // created_at / updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('site_settings');
    }
};
