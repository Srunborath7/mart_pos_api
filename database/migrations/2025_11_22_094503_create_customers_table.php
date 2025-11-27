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
        Schema::create('customers', function (Blueprint $collection) {
            $collection->id();
            $collection->string('name');
            $collection->string('phone');
            $collection->string('email');
            $collection->string('gender');
            $collection->string('address');
            $collection->string('remark');
            $collection->ObjectId("create_by");
            $collection->index("create_by");
            $collection->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};
