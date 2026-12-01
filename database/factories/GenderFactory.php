<?php

namespace Database\Factories;

use App\Models\Gender;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Gender> */
class GenderFactory extends Factory
{
    protected $model = Gender::class;

    public function definition(): array
    {
        return ['name' => fake()->randomElement(['Мужской', 'Женский', 'Другое', 'Не указано'])];
    }
}
