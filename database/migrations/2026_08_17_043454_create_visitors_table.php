<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visitors', function (Blueprint $table) {
            $table->id();                                              // Primary key (auto-increment)
            $table->string('session_id', 64)->unique();                // Unique browser/session token identifying this visitor
            $table->string('name')->nullable();                        // Visitor-provided name (from chat or contact form)
            $table->string('email')->nullable();                       // Visitor-provided email address
            $table->string('phone', 50)->nullable();                   // Visitor-provided phone number
            $table->string('ip_address', 45)->nullable();              // IP address of the visitor
            $table->string('country', 100)->nullable();                // Approx. country (geo-IP) — "Unknown" if not resolved
            $table->string('city', 100)->nullable();                   // Approx. city (geo-IP)
            $table->string('browser', 255)->nullable();                // Browser name/version, e.g. "Chrome 151.0.0.0"
            $table->string('device', 100)->nullable();                 // Device class, e.g. "Desktop", "Mobile", "Tablet"
            $table->string('os', 100)->nullable();                     // Operating system, e.g. "Windows 10"
            $table->string('language', 50)->nullable();                // Browser language(s), e.g. "en-US,en;q=0.9"
            $table->string('screen_resolution', 20)->nullable();       // Viewport/screen size, e.g. "1920x1080"
            $table->text('referrer')->nullable();                      // Page URL the visitor came from
            $table->text('user_agent')->nullable();                    // Full raw User-Agent header string
            $table->timestamp('first_visit')->useCurrent();            // When the visitor was first seen
            $table->timestamp('last_visit')->useCurrent()->useCurrentOnUpdate(); // Most recent visit time
            $table->unsignedInteger('total_conversations')->default(0); // Total chat conversations the visitor has had
            $table->unsignedInteger('total_messages')->default(0);     // Total messages exchanged with this visitor
            $table->timestamps();                                      // created_at / updated_at

            $table->index(['session_id']);   // Fast lookup by session token
            $table->index(['ip_address']);   // Fast lookup/filtering by IP
            $table->index(['last_visit']);   // Fast "recent visitors" sorting
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitors');
    }
};
