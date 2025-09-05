<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\OrderItem;

class Order extends Model
{
    protected $fillable = ['customer_name', 'table_number', 'total_price'];

    protected $casts = [
        'total_price' => 'decimal:3',
    ];

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
