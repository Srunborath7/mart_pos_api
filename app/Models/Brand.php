<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Brand extends Model
{
    protected $collection = "brands";
    protected $fillable = ["name","description","create_by"];

    public function user(){
        return $this->belongsTo(User::class, 'create_by', '_id');
    }
    public function products(){
        return $this->hasMany(Product::class, 'brand_id', '_id');
    }
}
