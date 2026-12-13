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
        Schema::table('human_requests', function (Blueprint $table) {
            $table->renameColumn('telegram', 'contact_info'); // Renamed: now stores whatever contact handle the visitor provided
            $table->string('contact_platform')->default('whatsapp')->after('caller_name'); // Which channel they want contact on (whatsapp/telegram/email/…)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('human_requests', function (Blueprint $table) {
            $table->renameColumn('contact_info', 'telegram');
            $table->dropColumn('contact_platform');
        });
    }
};
