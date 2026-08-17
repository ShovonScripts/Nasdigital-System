<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('human_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visitor_id')->constrained()->cascadeOnDelete();
            $table->foreignId('conversation_id')->constrained()->cascadeOnDelete();
            $table->string('session_id', 64);
            $table->enum('status', ['pending', 'contacted', 'resolved'])->default('pending');
            $table->text('latest_message')->nullable();
            $table->text('current_page')->nullable();
            $table->string('caller_name')->nullable();
            $table->string('telegram')->nullable();
            $table->timestamp('requested_at')->useCurrent();
            $table->timestamp('contacted_at')->nullable();
            $table->boolean('telegram_sent')->default(false);
            $table->timestamps();

            $table->index(['status']);
            $table->index(['session_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('human_requests');
    }
};
