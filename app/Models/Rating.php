<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    protected $fillable = [
        'transaction_id',
        'product_id',
        'customer_id',
        'rating',
        'comment'
    ];

    public function customer()
    {
        return $this->belongsTo(CustomerRecord::class, 'customer_id', 'customer_id');
    }

    public function customerLive()
    {
        return $this->belongsTo(Customer::class, 'customer_id', 'id');
    }
}
