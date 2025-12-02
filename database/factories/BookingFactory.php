<?php

namespace Database\Factories;

use App\Enums\BookingStatus;
use App\Models\Package;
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
        $start = fake()->dateTimeBetween('-1 month', '+1 month');
        $hours = fake()->numberBetween(1, 4);
        $end = (clone $start)->modify("+{$hours} hours");

        return [
            'user_id' => User::factory(),    // Creates a user if none provided
            'package_id' => Package::factory(), // Creates a package if none provided
            'start_time' => $start,
            'end_time' => $end,
            'total_price' => fake()->numberBetween(100000, 1000000),
            'status' => fake()->randomElement(BookingStatus::cases()),
        ];
    }
}
