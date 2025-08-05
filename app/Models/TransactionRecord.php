<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Model;

class TransactionRecord extends Model
{
    protected $fillable = [
        'transaction_id', 'customer_id', 'product_id',
        'price', 'size', 'quantity', 'total',
        'status', 'method', 'nota', 'synced_at', 'deleted_at'
    ];

    protected function casts(): array
    {
        return [
            'synced_at' => 'date',
            'deleted_at' => 'date'
        ];
    }

    public function customer()
    {
        return $this->belongsTo(CustomerRecord::class, 'customer_id', 'customer_id');
    }

    public function product()
    {
        return $this->belongsTo(ProductRecord::class, 'product_id', 'product_id');
    }
}
