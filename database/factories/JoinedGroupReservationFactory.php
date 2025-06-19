<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Reservation;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\JoinedGroupReservation>
 */
class JoinedGroupReservationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $visitDate = $this->faker->dateTimeBetween('now', '+3 months');

        return [
            'group_id' => $this->faker->unique()->numberBetween(1, 100),
            'reservation_id' => function () {
                return Reservation::factory()->create()->id;
            },
            'guide_id' => $this->faker->numberBetween(1, 10),
            'visit_date' => $visitDate,
            'capacity' => $this->faker->numberBetween(5, 30),
            'created_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'updated_at' => function (array $attributes) {
                return $this->faker->dateTimeBetween($attributes['created_at'], 'now');
            },
        ];
    }

    public function withoutReservation()
    {
        return $this->state(function (array $attributes) {
            return [
                'reservation_id' => 1,
            ];
        });
    }
}
