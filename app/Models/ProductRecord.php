<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductRecord extends Model
{
    protected $fillable = [
        'product_id', 'name', 'description', 'category', 'synced_at'
    ];

    protected function casts(): array
    {
        return [
            'synced_at' => 'date',
        ];
    }
}
