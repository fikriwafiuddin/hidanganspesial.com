<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\OrderItem;

class Order extends Model
{
    protected $fillable = ['total_amount'];

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
