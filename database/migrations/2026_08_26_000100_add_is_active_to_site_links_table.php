<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('site_links', function (Blueprint $table) {
            $table->boolean('is_active')->default(true)->after('sort_order'); // Whether this link card is published/visible on the page
        });
    }

    public function down(): void
    {
        Schema::table('site_links', function (Blueprint $table) {
            $table->dropColumn('is_active');
        });
    }
};
