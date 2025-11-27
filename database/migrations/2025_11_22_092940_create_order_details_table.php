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
        Schema::create('order_details', function (Blueprint $collection) {
            $collection->id();
            $collection->double("price");
            $collection->integer("qty");
            $collection->float("discount");
            $collection->double("total");
            $collection->ObjectId("product_id");
            $collection->index("product_id");
            $collection->ObjectId("order_id");
            $collection->index("order_id");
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
        Schema::dropIfExists('order_details');
    }
};
