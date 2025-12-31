<?php

namespace Database\Factories;

use App\Models\ComfortCategory;
use App\Models\Driver;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Car>
 */
class CarFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $models = ['Toyota Camry', 'BMW X5', 'Mercedes E-Class', 'Kia Rio', 'Skoda Octavia', 'Audi A6'];
        return [
            'model' => $this->faker->randomElement($models),
            'license_plate' => strtoupper($this->faker->bothify('?###??')) . ' ' . $this->faker->numberBetween(10, 999),

            'driver_id' => Driver::factory(),

            'comfort_category_id' => ComfortCategory::factory(),
        ];
    }
}
