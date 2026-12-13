<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('knowledge_entries', function (Blueprint $table) {
            $table->unsignedInteger('sort_order')->nullable()->after('active'); // Manual ordering position (null until seeded)
        });

        $i = 0;
        foreach (DB::table('knowledge_entries')->orderBy('category')->orderBy('id')->get() as $entry) {
            DB::table('knowledge_entries')->where('id', $entry->id)->update(['sort_order' => ++$i]);
        }
    }

    public function down(): void
    {
        Schema::table('knowledge_entries', function (Blueprint $table) {
            $table->dropColumn('sort_order');
        });
    }
};
