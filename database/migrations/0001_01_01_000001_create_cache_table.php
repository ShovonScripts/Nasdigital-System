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
        Schema::create('cache', function (Blueprint $table) {
            $table->string('key')->primary();        // Cache key (unique identifier)
            $table->mediumText('value');             // Serialized cached value
            $table->integer('expiration')->index();  // Unix timestamp when the entry expires
        });

        Schema::create('cache_locks', function (Blueprint $table) {
            $table->string('key')->primary();        // Lock key (unique identifier)
            $table->string('owner');                 // Token of the process holding the lock
            $table->integer('expiration')->index();  // Unix timestamp when the lock expires
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cache');
        Schema::dropIfExists('cache_locks');
    }
};
