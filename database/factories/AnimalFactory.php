<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Animal;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Animal>
 */
class AnimalFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

    protected $model = Animal::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->firstName,
            'species' => $this->faker->word,
            'description' => $this->faker->sentence,
            'image_path' => 'animals/' . rand(1, 3) . '.jpg',
        ];
    }
}
