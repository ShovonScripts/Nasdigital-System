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
        Schema::create('contact_submissions', function (Blueprint $table) {
            $table->id();                        // Primary key (auto-increment)
            $table->string('name', 100);         // Name entered in the contact form
            $table->string('email', 150);        // Email address entered in the contact form
            $table->string('subject', 200);      // Subject line of the message
            $table->text('message');             // The message body
            $table->string('ip_address', 45)->nullable(); // IP address of the submitter
            $table->text('user_agent')->nullable();       // Browser user-agent of the submitter
            $table->boolean('is_read')->default(false);   // Whether an admin has read this submission
            $table->timestamps();                // created_at / updated_at
            $table->index('is_read');            // Fast filtering of unread/read submissions
            $table->index('created_at');         // Fast time-ordered listing
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contact_submissions');
    }
};
