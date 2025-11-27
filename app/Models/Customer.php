<?php

namespace App\Models;

use MongoDB\Laravel\Eloquent\Model;

class Customer extends Model
{
    protected $collection = 'customers';

    protected $fillable = [
        'name',
        'phone',
        'email',
        'gender',
        'address',
        'remark',
        'create_by'
    ];
    public function order(){
        return $this->hasOne(Order::class, 'customer_id', '_id');
    }
    public function user()
    {
        return $this->belongsTo(User::class, 'create_by', '_id');
    }
}
