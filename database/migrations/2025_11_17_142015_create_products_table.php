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
        Schema::create('products', function (Blueprint $collection) {
            $collection->id();
            $collection->string("name");
            $collection->double("price");
            $collection->int("qty");
            $collection->float("discount");
            $collection->text("image");
            $collection->text("description");
            $collection->boolean("status");
            $collection->index("create_by");
            $collection->ObjectId("create_by");
            $collection->index("brand_id");
            $collection->ObjectId("brand_id");
            $collection->index("category_id");
            $collection->ObjectId("category_id");
            $collection->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
