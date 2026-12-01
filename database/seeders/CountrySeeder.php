<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    public function run(): void
    {
        foreach ([
            'Кыргызстан',
            'Казахстан',
            'Узбекистан',
            'Таджикистан',
            'Россия',
            'США',
            'Южная Корея',
            'Новая Зеландия',
        ] as $name) {
            Country::firstOrCreate(['name' => $name]);
        }
    }
}
