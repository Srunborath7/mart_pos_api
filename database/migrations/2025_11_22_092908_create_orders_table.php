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
        Schema::create('orders', function (Blueprint $collection) {
            $collection->id();
            $collection->string('invoice_number');
            $collection->double("cash_received");
            $collection->double("change_amount");
            $collection->double("total_amount");
            $collection->string("payment_method");
            $collection->ObjectId("customer_id");
            $collection->index("customer_id");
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
        Schema::dropIfExists('orders');
    }
};
