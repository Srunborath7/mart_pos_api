<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class OrderDetail extends Model
{
    protected $collection = 'order_details';
    protected $fillable = [
        'price',
        'qty',
        'discount',
        'total',
        'product_id',
        'order_id',
        'create_by'
    ];
    public function product(){
        return $this->belongsTo(Product::class,'product_id','_id');
    }
    public function order(){
        return $this->belongsTo(Order::class,'order_id','_id');
    }
    public function user(){
        return $this->belongsTo(User::class,'create_by','_id');
    }
}