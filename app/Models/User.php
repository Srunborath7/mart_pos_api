<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use MongoDB\Laravel\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use App\Models\Category;
class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable,HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
    public function category()
    {
        return $this->hasMany(Category::class, 'create_by', '_id');
    }
    public function brand()
    {
        return $this->hasMany(Brand::class, 'create_by', '_id');
    }
    public function product()
    {
        return $this->hasMany(Product::class, 'create_by', '_id');
    }
    public function productDetail()
    {
        return $this->hasMany(ProductDetail::class, 'create_by', '_id');
    }
    public function customer()
    {
        return $this->hasMany(Customer::class, 'create_by', '_id');
    }
    public function orderDetails()
    {
        return $this->hasMany(OrderDetail::class, 'create_by', '_id');
    }
    public function order()
    {
        return $this->hasMany(Order::class, 'create_by', '_id');
    }
    public function purchase()
    {
        return $this->hasMany(Purchase::class, 'create_by', '_id');
    }
    public function supplier()
    {
        return $this->hasMany(Supplier::class, 'create_by', '_id');
    }
    
}
