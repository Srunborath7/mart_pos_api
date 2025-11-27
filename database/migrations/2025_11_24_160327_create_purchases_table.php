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
        Schema::create('purchases', function (Blueprint $collection) {
            $collection->id();
            $collection->ObjectId('supplier_id');
            $collection->double('shipping_cost')->default(0);
            $collection->double('paid')->default(0);
            $collection->date('paid_date')->nullable();
            $collection->ObjectId('create_by');
            $collection->index('supplier_id');
            $collection->index('create_by');
            $collection->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchases');
    }
};
