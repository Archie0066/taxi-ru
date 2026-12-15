<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tariff;

class TariffSeeder extends Seeder
{
    public function run(): void
    {
        Tariff::updateOrCreate(['class' => 'Эконом'], ['price_per_km' => 25, 'price_per_min' => 5]);
        Tariff::updateOrCreate(['class' => 'Комфорт'], ['price_per_km' => 35, 'price_per_min' => 7]);
        Tariff::updateOrCreate(['class' => 'Бизнес'], ['price_per_km' => 50, 'price_per_min' => 10]);
        Tariff::updateOrCreate(['class' => 'Доставка'], ['price_per_km' => 30, 'price_per_min' => 6]);
    }
}
