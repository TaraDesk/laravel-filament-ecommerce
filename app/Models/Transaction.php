<?php

namespace App\Models;

use App\Observers\TransactionObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy([TransactionObserver::class])]
class Transaction extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'customer_id', 'product_id',
        'price', 'size', 'quantity', 'total',
        'status', 'method', 'nota'
    ];

    public function customer()
    {
        return $this->belongsTo(CustomerRecord::class, 'customer_id', 'customer_id');
    }

    public function customerLive()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }

    public function product()
    {
        return $this->belongsTo(ProductRecord::class, 'product_id', 'product_id');
    }

    public function rating()
    {
        return $this->hasOne(Rating::class);
    }

    public function productLive()
    {
        return $this->belongsTo(Product::class, 'product_id', 'id'); 
    }
}
