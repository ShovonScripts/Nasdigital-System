<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('conversation_id')->constrained()->cascadeOnDelete();
            $table->foreignId('visitor_id')->constrained()->cascadeOnDelete();
            $table->string('session_id', 64);
            $table->enum('role', ['user', 'assistant', 'system', 'human'])->default('user');
            $table->text('message');
            $table->string('message_type', 50)->default('text');
            $table->string('ai_model', 100)->nullable();
            $table->unsignedInteger('ai_latency_ms')->nullable();
            $table->boolean('telegram_sent')->default(false);
            $table->timestamp('created_at')->useCurrent();

            $table->index(['conversation_id']);
            $table->index(['session_id']);
            $table->index(['created_at']);
            $table->index(['role']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
