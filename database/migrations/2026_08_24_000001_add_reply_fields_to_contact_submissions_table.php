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
        Schema::table('contact_submissions', function (Blueprint $table) {
            $table->string('reply_subject', 200)->nullable()->after('is_read');  // Subject used for the admin reply email (null = not replied yet)
            $table->text('reply_message')->nullable()->after('reply_subject');   // Body of the admin reply email
            $table->timestamp('replied_at')->nullable()->after('reply_message'); // When the reply was sent (null = not replied yet)
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('contact_submissions', function (Blueprint $table) {
            $table->dropColumn(['reply_subject', 'reply_message', 'replied_at']);
        });
    }
};
