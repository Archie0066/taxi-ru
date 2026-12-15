<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Driver extends Model
{
    protected $fillable = ['name', 'phone', 'experience', 'status', 'auto_accept'];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function car()
    {
        return $this->hasOne(Car::class);
    }
}
