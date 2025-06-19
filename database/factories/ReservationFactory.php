<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\User;
use App\Models\JoinedGroupReservation;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Reservation>
 */
class ReservationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $statuses = ['pending', 'confirmed', 'cancelled'];
        $guideRequested = $this->faker->boolean(60);
        $visitDate = $this->faker->dateTimeBetween('now', '+3 months');

        return [
            'user_id' => User::factory(),
            'joined_group_reservation_id' => $guideRequested ? JoinedGroupReservation::factory() : null,
            'visit_date' => $visitDate,
            'group_size' => $this->faker->numberBetween(5, 20),
            'guide_requested' => $guideRequested,
            'status' => $this->faker->randomElement($statuses),
            'qr_code' => $this->faker->uuid(),
            'created_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'updated_at' => function (array $attributes) {
                return $this->faker->dateTimeBetween($attributes['created_at'], 'now');
            },
        ];
    }

    public function pending(): self
    {
        return $this->state(function () {
            return ['status' => 'pending'];
        });
    }

    public function confirmed(): self
    {
        return $this->state(function () {
            return ['status' => 'confirmed'];
        });
    }

    public function cancelled(): self
    {
        return $this->state(function () {
            return ['status' => 'cancelled'];
        });
    }

    public function withGuide(): self
    {
        return $this->state(function () {
            return [
                'guide_requested' => true,
                'joined_group_reservation_id' => JoinedGroupReservation::factory(),
            ];
        });
    }

    public function withoutGuide(): self
    {
        return $this->state(function () {
            return [
                'guide_requested' => false,
                'joined_group_reservation_id' => null,
            ];
        });
    }
}
