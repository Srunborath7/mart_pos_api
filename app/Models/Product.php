<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Product extends Model
{
    protected $collection = "products";
    protected $fillable = ["name","price","qty","discount","image","image_url", "image_public_id","status","description","category_id","brand_id","create_by"];
    // protected $appends = ['image_url'];
    protected $casts = [
    'status' => 'boolean',
    ];
    // public function getImageUrlAttribute(){
    //     if(!empty($this->image)){
    //         return asset('storage/'.$this->image);
    //     }
    //     return null;
    // }
    public function category(){
        return $this->belongsTo(Category::class, 'category_id', '_id');
    }
    public function brand(){
        return $this->belongsTo(Brand::class, 'brand_id', '_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'create_by', '_id');
    }
    public function productDetail(){
        return $this->hasOne(ProductDetail::class, 'product_id', '_id');
    }
    public function orderDetail(){
        return $this->hasOne(orderDetail::class, 'product_id', '_id');
    }
    public function productPurchases()
    {
        return $this->hasMany(ProductPurchase::class, 'product_id', '_id');
    }
}
