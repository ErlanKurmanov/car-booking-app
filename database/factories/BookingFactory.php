<?php

namespace Database\Factories;

use App\Models\Car;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $start = $this->faker->dateTimeBetween('+1 days', '+5 days');
    $end = (clone $start)->modify('+2 hours');
        return [
            'user_id' => User::factory(),
            'car_id' => Car::factory(),
            'start_time' => $start,
            'end_time' => $end,
        ];
    }
}
