<?php

namespace App\Models;

use App\Observers\ProductObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy([ProductObserver::class])]
class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'description', 'image', 'category_id'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function sizes()
    {
        return $this->hasMany(Size::class);
    }

    public function transactionRecords()
    {
        return $this->hasMany(TransactionRecord::class);
    }

    public function completedTransactions()
    {
        return $this->transactionRecords()->where('status', '!=', 'rejected');
    }

    public function wishlists()
    {
        return $this->belongsToMany(Customer::class, 'wishlists', 'product_id', 'customer_id');
    }
}
