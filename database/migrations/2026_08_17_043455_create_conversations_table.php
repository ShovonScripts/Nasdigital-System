<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('visitor_id')->constrained()->cascadeOnDelete();
            $table->string('session_id', 64);
            $table->enum('status', ['active', 'waiting', 'resolved', 'human_requested'])->default('active');
            $table->text('current_page')->nullable();
            $table->string('page_title')->nullable();
            $table->unsignedInteger('message_count')->default(0);
            $table->timestamp('started_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->timestamp('ended_at')->nullable();
            $table->timestamp('human_requested_at')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('country', 100)->nullable();
            $table->string('city', 100)->nullable();
            $table->string('device', 100)->nullable();
            $table->string('browser', 255)->nullable();

            $table->index(['session_id']);
            $table->index(['visitor_id']);
            $table->index(['status']);
            $table->index(['started_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('conversations');
    }
};
