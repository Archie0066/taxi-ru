<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tariff;

class TariffSeeder extends Seeder
{
    public function run(): void
    {
        Tariff::create(['class' => 'Эконом', 'price_per_km' => 25, 'price_per_min' => 5]);
        Tariff::create(['class' => 'Комфорт', 'price_per_km' => 35, 'price_per_min' => 7]);
        Tariff::create(['class' => 'Бизнес', 'price_per_km' => 50, 'price_per_min' => 10]);
        Tariff::create(['class' => 'Доставка', 'price_per_km' => 30, 'price_per_min' => 6]);
    }
}
