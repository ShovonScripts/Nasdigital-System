<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('human_requests', function (Blueprint $table) {
            $table->id();                                                       // Primary key (auto-increment)
            $table->foreignId('visitor_id')->constrained()->cascadeOnDelete();  // Visitor who asked for a human (FK → visitors.id)
            $table->foreignId('conversation_id')->constrained()->cascadeOnDelete(); // Chat they asked from (FK → conversations.id)
            $table->string('session_id', 64);                                   // Session token of the requester
            $table->enum('status', ['pending', 'contacted', 'resolved'])->default('pending'); // Request lifecycle state
            $table->text('latest_message')->nullable();                         // The visitor's last message sent before/with the request
            $table->text('current_page')->nullable();                           // URL the visitor was on when requesting a human
            $table->string('caller_name')->nullable();                          // Name the visitor provided for contact
            $table->string('telegram')->nullable();                             // (legacy, renamed to contact_info) Telegram handle — see migration below
            $table->timestamp('requested_at')->useCurrent();                    // When the human-handoff was requested
            $table->timestamp('contacted_at')->nullable();                      // When a staff member contacted them (null = not yet)
            $table->boolean('telegram_sent')->default(false);                   // Whether a Telegram notification was sent about this request
            $table->timestamps();                                               // created_at / updated_at

            $table->index(['status']);     // Fast filtering by request state
            $table->index(['session_id']); // Fast lookup by session
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('human_requests');
    }
};
