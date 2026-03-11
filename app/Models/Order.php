<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\OrderItem;

class Order extends Model
{
    //Relation avec les produits de la commande
    protected $fillable = [
        'client_name',
        'client_phone',
        'status',
        'total_amount',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
    //Rélation avec les paiements
    public function payments(){
        return $this->hasMany(Payment::class);
    }
}
