<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CustomerRecord extends Model
{
    protected $fillable = [
        'customer_id', 'name', 'email', 'address', 'phone', 'synced_at'
    ];

    protected function casts(): array
    {
        return [
            'synced_at' => 'date',
        ];
    }
}
