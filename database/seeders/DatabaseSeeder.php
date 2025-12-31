<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Booking;
use App\Models\Car;
use App\Models\ComfortCategory;
use App\Models\Position;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $economy  = ComfortCategory::create(['name' => 'Эконом', 'level' => 1]);
        $comfort  = ComfortCategory::create(['name' => 'Комфорт', 'level' => 2]);
        $business = ComfortCategory::create(['name' => 'Бизнес', 'level' => 3]);

        $devPos = Position::create(['name' => 'Разработчик']);
        $managerPos = Position::create(['name' => 'Менеджер']);
        $directorPos = Position::create(['name' => 'Директор']);

        $devPos->allowedCategories()->attach($economy);
        $managerPos->allowedCategories()->attach([$economy->id, $comfort->id]);
        $directorPos->allowedCategories()->attach([$economy->id, $comfort->id, $business->id]);

        Car::factory()->count(5)->create([
            'comfort_category_id' => $economy->id,
            'model' => 'Kia Rio'
        ]);

        Car::factory()->count(3)->create([
            'comfort_category_id' => $comfort->id,
            'model' => 'Toyota Camry'
        ]);

        $businessCars = Car::factory()->count(2)->create([
            'comfort_category_id' => $business->id,
            'model' => 'Mercedes S-Class'
        ]);
        $busyCar = $businessCars->first();

        User::factory()->create([
            'name' => 'Dev User',
            'email' => 'dev@test.com',
            'password' => Hash::make('password'),
            'position_id' => $devPos->id,
        ]);

        $director = User::factory()->create([
            'name' => 'Boss User',
            'email' => 'boss@test.com',
            'password' => Hash::make('password'),
            'position_id' => $directorPos->id,
        ]);

        Booking::create([
            'user_id' => $director->id,
            'car_id' => $busyCar->id,
            'start_time' => now()->addDays(7)->setTime(14, 0, 0),
            'end_time' => now()->addDays(7)->setTime(16, 0, 0),
        ]);
    }
}
