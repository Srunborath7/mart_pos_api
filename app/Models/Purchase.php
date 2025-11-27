<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Purchase extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'purchases';
    protected $fillable = ["supplier_id","shipping_cost","paid","paid_date","create_by"];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class, 'supplier_id', '_id');
    }

    public function productPurchases()
    {
        return $this->hasMany(ProductPurchase::class, 'purchase_id', '_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'create_by', '_id');
    }
}
