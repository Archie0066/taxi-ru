<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    protected $fillable = ['driver_id', 'brand', 'model', 'plate_number', 'class', 'status'];

    public function driver()
    {
        return $this->belongsTo(Driver::class);
    }
}
