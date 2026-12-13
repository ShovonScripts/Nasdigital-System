<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasColumn('feature_cards', 'cta_label')) {
            Schema::table('feature_cards', function (Blueprint $table) {
                $table->string('cta_label', 60)->nullable()->after('link'); // Call-to-action button text (e.g. "Learn more")
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('feature_cards', 'cta_label')) {
            Schema::table('feature_cards', function (Blueprint $table) {
                $table->dropColumn('cta_label');
            });
        }
    }
};
