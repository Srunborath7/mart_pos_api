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
        Schema::create('product_purchases', function (Blueprint $collection) {
            $collection->id();
            $collection->ObjectId('purchase_id');
            $collection->ObjectId('product_id');
            $collection->double('cost');
            $collection->integer('qty');
            $collection->double('retail_price');
            $collection->string('ref')->nullable();
            $collection->string('remark')->nullable();
            $collection->index('purchase_id');
            $collection->index('product_id');
            $collection->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_purchases');
    }
};
