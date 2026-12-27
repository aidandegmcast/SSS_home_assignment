<?php

namespace Database\Factories;

use App\Models\CarModel;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CarFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id'      => User::inRandomOrder()->value('id'),
            'car_model_id' => CarModel::inRandomOrder()->value('id'),
            'year'         => fake()->numberBetween(2008, (int) date('Y')),
            'price'        => fake()->numberBetween(30, 600) * 100,     // €3,000 – €60,000, in round hundreds
            'mileage'      => fake()->numberBetween(5, 220) * 1000,     // 5,000 – 220,000 km
            'fuel_type'    => fake()->randomElement(['Petrol', 'Diesel', 'Hybrid', 'Electric']),
            'transmission' => fake()->randomElement(['Manual', 'Automatic']),
            'description'  => fake()->randomElement([
                'One careful owner, full service history. Recently serviced with new tyres.',
                'Very clean inside and out. Air conditioning, Bluetooth and parking sensors.',
                'Great first car, cheap to run and insure. Viewing welcome any time.',
                'Imported and registered. Excellent condition, no accidents.',
                'Family car in good condition. Some minor scratches, priced to sell.',
                'Low mileage for its age. Comes with spare key and all documents.',
            ]),
        ];
    }
}