<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Supplier extends Model
{
    protected $connection = 'mongodb';
    protected $collection = 'suppliers';
    protected $fillable = ['name', 'email', 'phone', 'address', 'website', 'remarks', 'create_by'];

    public function purchases()
    {
        return $this->hasMany(Purchase::class, 'supplier_id', '_id');
    }

    public function user(){
        return $this->belongsTo(User::class, 'create_by', '_id');
    }
}
