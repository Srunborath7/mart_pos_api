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
        Schema::create('suppliers', function (Blueprint $collection) {
            $collection->id();
            $collection->string('name');
            $collection->string('email');
            $collection->string('phone');
            $collection->string('address');
            $collection->string('website');
            $collection->string('remarks')->nullable();
            $collection->ObjectId('create_by');
            $collection->index('create_by');
            $collection->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('supplier');
    }
};
