<?php

namespace App\Models;

use App\Observers\CustomerObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;

#[ObservedBy([CustomerObserver::class])]
class Customer extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'name', 'email', 'password',
        'address', 'phone', 'avatar', 'is_admin'
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function carts()
    {
        return $this->hasMany(Cart::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function toggleWishlist($productId)
    {
        $this->wishlists()->toggle($productId);
    }

    public function wishlists()
    {
        return $this->belongsToMany(Product::class, 'wishlists', 'customer_id', 'product_id');
    }

    public function hasWishlist($productId)
    {
        return $this->wishlists()->where('product_id', $productId)->exists();
    }
}
