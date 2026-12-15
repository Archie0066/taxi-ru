<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class Passenger extends Authenticatable
{
    protected $fillable = ['name', 'phone', 'email', 'password', 'rating'];

    protected $hidden = ['password'];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
