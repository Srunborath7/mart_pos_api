<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Order extends Model
{
    protected $collection = "orders";
    protected $fillable = [
        "invoice_number",
        "cash_received",
        "change_amount",
        "total_amount",
        "payment_method",
        "customer_id",
        "create_by",
    ];
    public function customer(){
        return $this->belongsTo(Customer::class, 'customer_id', '_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'create_by', '_id');
    }
    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class, 'order_id', '_id');
    }
}
