<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Passenger;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        Passenger::updateOrCreate(
            ['email' => 'admin@taxipark.ru'],
            [
                'name' => 'Артур Александрович',
                'phone' => '+79990000000',
                'password' => Hash::make('admin123'),
                'rating' => 5.00,
            ]
        );
    }
}
