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
        Schema::create('jobs', function (Blueprint $table) {
            $table->id();                                   // Primary key (auto-increment)
            $table->string('queue')->index();               // Queue name the job is assigned to
            $table->longText('payload');                    // Serialized job class + data
            $table->unsignedTinyInteger('attempts');        // How many times the job has been attempted
            $table->unsignedInteger('reserved_at')->nullable(); // Unix timestamp when a worker reserved the job
            $table->unsignedInteger('available_at');        // Earliest Unix timestamp the job can run
            $table->unsignedInteger('created_at');          // Unix timestamp when the job was created
        });

        Schema::create('job_batches', function (Blueprint $table) {
            $table->string('id')->primary();     // Batch ID (UUID)
            $table->string('name');              // Batch name/label
            $table->integer('total_jobs');       // Number of jobs in the batch
            $table->integer('pending_jobs');     // Number of jobs still pending
            $table->integer('failed_jobs');      // Number of failed jobs
            $table->longText('failed_job_ids');  // JSON list of failed job IDs
            $table->mediumText('options')->nullable(); // Optional batch metadata (JSON)
            $table->integer('cancelled_at')->nullable(); // Unix timestamp if the batch was cancelled
            $table->integer('created_at');       // Unix timestamp when the batch was created
            $table->integer('finished_at')->nullable(); // Unix timestamp when the batch finished
        });

        Schema::create('failed_jobs', function (Blueprint $table) {
            $table->id();                              // Primary key (auto-increment)
            $table->string('uuid')->unique();          // Unique UUID for the failed job
            $table->text('connection');                // Queue connection name
            $table->text('queue');                     // Queue name
            $table->longText('payload');               // Serialized job data
            $table->longText('exception');             // Serialized exception that caused the failure
            $table->timestamp('failed_at')->useCurrent(); // When the job failed
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jobs');
        Schema::dropIfExists('job_batches');
        Schema::dropIfExists('failed_jobs');
    }
};
