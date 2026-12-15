<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
    'passenger_id', 'driver_id', 'tariff_id',
    'pickup_address', 'destination_address',
    'class', 'price', 'status', 'guest_phone'
];

    public function passenger()
    {
        return $this->belongsTo(Passenger::class);
    }

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }

    public function tariff()
    {
        return $this->belongsTo(Tariff::class);
    }

    public function logs()
    {
        return $this->hasMany(DistributionLog::class);
    }
}
