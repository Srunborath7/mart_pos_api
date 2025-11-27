<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use App\Traits\HashSkuTrait;
class ProductDetail extends Model
{
    use HashSkuTrait;
    protected $collection = "product_details";
    protected $fillable = ["sku","barcode","unit","made_in","exp_date","product_id","create_by"];

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', '_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'create_by', '_id');
    }

}
