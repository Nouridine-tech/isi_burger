<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Burger extends Model
{
    //Relation aves les items de commende
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}
