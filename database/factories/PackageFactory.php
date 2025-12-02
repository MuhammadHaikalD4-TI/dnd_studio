<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Package>
 */
class PackageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $possibleFacilities = ['WiFi', 'AC', 'Full Mirror', 'Sound System', 'Changing Room', 'Projector', 'Green Screen'];

        return [
            'name' => fake()->company() . ' Studio',
            'description' => fake()->paragraph(),
            'rental_per_hour' => fake()->numberBetween(50, 500) * 1000, // 50k to 500k IDR

            // This array will automatically be cast to JSON by your Model
            'facilities' => fake()->randomElements($possibleFacilities, rand(2, 5)),
        ];
    }
}
