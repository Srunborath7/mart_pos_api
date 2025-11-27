<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;
use App\Models\User;

class Category extends Model
{
    protected $collection = 'categories';

    protected $fillable = ['name', 'description', 'create_by'];

    public function user()
    {
        return $this->belongsTo(User::class, 'create_by', '_id');
    }
    public function products(){
        return $this->hasMany(Product::class, 'category_id', '_id');
    }
}
