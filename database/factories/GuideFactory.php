<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Guide>
 */
class GuideFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'firstname' => $this->faker->firstName(),
            'lastname' => $this->faker->lastName(),
            'available_from' => $this->faker->dateTimeBetween('08:00:00', '08:00:00')->format('H:i:s'),
            'available_to' => $this->faker->dateTimeBetween('18:00:00', '18:00:00')->format('H:i:s'),
            'updated_at' => now(),
        ];
    }
}
