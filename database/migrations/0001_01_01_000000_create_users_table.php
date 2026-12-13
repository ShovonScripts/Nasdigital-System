<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();                       // Primary key (auto-increment)
            $table->string('name');             // Admin/user's display name (e.g. "Nasir Uddin")
            $table->string('email')->unique();  // Login email address (used as credential)
            $table->timestamp('email_verified_at')->nullable(); // When the email was verified (null = unverified)
            $table->string('password');         // Hashed login password (bcrypt via "hashed" cast)
            $table->rememberToken();            // "remember me" authentication token
            $table->timestamps();               // created_at / updated_at
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary(); // Email address requesting the reset
            $table->string('token');            // Hashed password-reset token
            $table->timestamp('created_at')->nullable(); // When the reset token was issued
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();                 // Session ID
            $table->foreignId('user_id')->nullable()->index(); // ID of the logged-in user (null for guests)
            $table->string('ip_address', 45)->nullable();    // IP address the session was used from
            $table->text('user_agent')->nullable();          // Browser user-agent string
            $table->longText('payload');                     // Serialized session data
            $table->integer('last_activity')->index();       // Unix timestamp of last activity (garbage-collection)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
