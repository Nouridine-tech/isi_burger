<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Burger;
use App\Models\Order;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'burger_id',
        'quantity',
        'price',
    ];
    //Relation avec la commande
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
    //Relations avec le burger
    public function burger(): BelongsTo
    {
        return $this->belongsTo(Burger::class);
    }
}
