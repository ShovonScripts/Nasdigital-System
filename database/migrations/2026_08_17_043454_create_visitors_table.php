<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visitors', function (Blueprint $table) {
            $table->id();
            $table->string('session_id', 64)->unique();
            $table->string('name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 50)->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('country', 100)->nullable();
            $table->string('city', 100)->nullable();
            $table->string('browser', 255)->nullable();
            $table->string('device', 100)->nullable();
            $table->string('os', 100)->nullable();
            $table->string('language', 50)->nullable();
            $table->string('screen_resolution', 20)->nullable();
            $table->text('referrer')->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamp('first_visit')->useCurrent();
            $table->timestamp('last_visit')->useCurrent()->useCurrentOnUpdate();
            $table->unsignedInteger('total_conversations')->default(0);
            $table->unsignedInteger('total_messages')->default(0);
            $table->timestamps();

            $table->index(['session_id']);
            $table->index(['ip_address']);
            $table->index(['last_visit']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visitors');
    }
};
