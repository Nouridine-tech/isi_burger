<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Order;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    //Champs autorisés
    protected $fillable = [
        'order_id',
        'amount',
        'paid_at',
    ];
    //Relation avec la commande
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }
}
