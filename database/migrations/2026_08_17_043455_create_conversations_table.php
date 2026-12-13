<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();                                                       // Primary key (auto-increment)
            $table->foreignId('visitor_id')->constrained()->cascadeOnDelete();  // Owner visitor (FK → visitors.id); deleting the visitor removes the chat
            $table->string('session_id', 64);                                   // Session/client token the chat belongs to
            $table->enum('status', ['active', 'waiting', 'resolved', 'human_requested'])->default('active'); // Current chat state
            $table->text('current_page')->nullable();                           // URL the visitor was viewing when chatting
            $table->string('page_title')->nullable();                           // Page title at the time of chatting
            $table->unsignedInteger('message_count')->default(0);               // Number of messages in this conversation
            $table->timestamp('started_at')->useCurrent();                      // When the conversation began (acts as created_at)
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate(); // Last update time
            $table->timestamp('ended_at')->nullable();                          // When the chat was resolved/closed (null = still open)
            $table->timestamp('human_requested_at')->nullable();                // When the visitor asked to speak to a human
            $table->string('ip_address', 45)->nullable();                       // IP address (snapshot for the chat)
            $table->string('country', 100)->nullable();                         // Approx. country (geo-IP)
            $table->string('city', 100)->nullable();                            // Approx. city (geo-IP)
            $table->string('device', 100)->nullable();                          // Device class, e.g. "Desktop"/"Mobile"
            $table->string('browser', 255)->nullable();                         // Browser name/version

            $table->index(['session_id']);   // Fast lookup by session
            $table->index(['visitor_id']);   // Fast listing of a visitor's chats
            $table->index(['status']);       // Fast filtering by chat state
            $table->index(['started_at']);   // Fast sorting by start time
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conversations');
    }
};
