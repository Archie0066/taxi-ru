<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tariff extends Model
{
    protected $fillable = ['class', 'price_per_km', 'price_per_min'];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
