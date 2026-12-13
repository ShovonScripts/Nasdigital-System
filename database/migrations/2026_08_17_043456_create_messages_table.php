<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();                                                     // Primary key (auto-increment)
            $table->foreignId('conversation_id')->constrained()->cascadeOnDelete(); // Parent chat (FK → conversations.id); deleting the chat deletes its messages
            $table->foreignId('visitor_id')->constrained()->cascadeOnDelete();// Sender visitor (FK → visitors.id)
            $table->string('session_id', 64);                                 // Session token of the sender
            $table->enum('role', ['user', 'assistant', 'system', 'human'])->default('user'); // Who sent it: user=visitor, assistant=AI, human=staff, system=internal
            $table->text('message');                                          // The message body text
            $table->string('message_type', 50)->default('text');              // Message kind (e.g. "text", "image", "file")
            $table->string('ai_model', 100)->nullable();                      // AI model used to generate an assistant reply (e.g. "openai/gpt-oss-120b")
            $table->unsignedInteger('ai_latency_ms')->nullable();             // How long the AI took to reply, in milliseconds
            $table->boolean('telegram_sent')->default(false);                 // Whether this message was forwarded to Telegram
            $table->timestamp('created_at')->useCurrent();                    // When the message was created (no updated_at — messages are immutable)

            $table->index(['conversation_id']); // Fast loading of a chat's messages
            $table->index(['session_id']);      // Fast lookup by session
            $table->index(['created_at']);      // Fast time-ordered queries
            $table->index(['role']);            // Fast filtering by sender role
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
