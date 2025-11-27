<?php

use Illuminate\Database\Migrations\Migration;
use MongoDB\Laravel\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('jobs', function (Blueprint $collection) {
            $collection->id();
            $collection->string('queue')->index();
            $collection->longText('payload');
            $collection->unsignedTinyInteger('attempts');
            $collection->unsignedInteger('reserved_at')->nulcollection();
            $collection->unsignedInteger('avaicollection_at');
            $collection->unsignedInteger('created_at');
        });

        Schema::create('job_batches', function (Blueprint $collection) {
            $collection->string('id');
            $collection->string('name');
            $collection->integer('total_jobs');
            $collection->integer('pending_jobs');
            $collection->integer('failed_jobs');
            $collection->longText('failed_job_ids');
            $collection->mediumText('options')->nulcollection();
            $collection->integer('cancelled_at')->nulcollection();
            $collection->integer('created_at');
            $collection->integer('finished_at')->nulcollection();
        });

        Schema::create('failed_jobs', function (Blueprint $collection) {
            $collection->id();
            $collection->string('uuid')->unique();
            $collection->text('connection');
            $collection->text('queue');
            $collection->longText('payload');
            $collection->longText('exception');
            $collection->timestamp('failed_at')->useCurrent();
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
