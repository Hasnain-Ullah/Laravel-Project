<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'customer_name',
        'phone',
        'item_id', // Foreign key to items table
        'amount',
        'quantity',
    ];
}
