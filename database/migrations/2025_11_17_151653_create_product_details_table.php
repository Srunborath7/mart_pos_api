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
        Schema::create('product_details', function (Blueprint $collection) {
            $collection->id();
            $collection->string("sku");
            $collection->string("barcode");
            $collection->string("unit");
            $collection->string("made_in");
            $collection->date("exp_date");
            $collection->ObjectId("product_id");
            $collection->index("product_id");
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
        Schema::dropIfExists('product_details');
    }
};
