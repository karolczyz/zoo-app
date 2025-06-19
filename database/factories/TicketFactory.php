<?php

namespace Database\Factories;

use App\Models\Ticket;
use App\Models\Order;
use App\Models\User;
use App\Models\Reservation;
use App\Models\TicketType;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class TicketFactory extends Factory
{
    protected $model = Ticket::class;

    public function definition(): array
    {
        $validFrom = $this->faker->dateTimeBetween('now', '+30 days');
        $validUntil = (clone $validFrom)->modify('+1 day');

        return [
            'order_id' => $this->faker->optional()->randomElement(Order::pluck('id')->toArray()),
            'user_id' => $this->faker->randomElement(User::pluck('id')->toArray()),
            'reservation_id' => null,
            'ticket_type_id' => $this->faker->randomElement(TicketType::pluck('id')->toArray()),
            'firstname' => $this->faker->firstName(),
            'lastname' => $this->faker->lastName(),
            'email' => $this->faker->safeEmail(),
            'valid_from' => $validFrom,
            'valid_until' => $validUntil,
            'quantity' => $this->faker->numberBetween(1, 4),
            'price' => $this->faker->randomFloat(2, 15, 100),
            'qr_code' => $this->generateQrCode(),
            'used' => false,
        ];
    }

    public function withReservation(): static
    {
        return $this->state(fn (array $attributes) => [
            'reservation_id' => Reservation::factory(),
        ]);
    }

    public function forOrder(Order $order): static
    {
        return $this->state(fn (array $attributes) => [
            'order_id' => $order->id,
            'user_id' => $order->user_id,
            'firstname' => $order->firstname,
            'lastname' => $order->lastname,
            'email' => $order->email,
        ]);
    }

    public function forUser(User $user): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => $user->id,
            'firstname' => $user->firstname,
            'lastname' => $user->lastname,
            'email' => $user->email,
        ]);
    }

    public function forTicketType(TicketType $ticketType): static
    {
        return $this->state(fn (array $attributes) => [
            'ticket_type_id' => $ticketType->id,
            'price' => $ticketType->price,
        ]);
    }

    public function guest(): static
    {
        return $this->state(fn (array $attributes) => [
            'user_id' => null,
        ]);
    }

    public function used(): static
    {
        return $this->state(fn (array $attributes) => [
            'used' => true,
            'valid_from' => $this->faker->dateTimeBetween('-30 days', '-1 day'),
            'valid_until' => $this->faker->dateTimeBetween('-1 day', 'now'),
        ]);
    }

    public function validToday(): static
    {
        $today = now()->startOfDay();
        $tomorrow = now()->endOfDay();

        return $this->state(fn (array $attributes) => [
            'valid_from' => $today,
            'valid_until' => $tomorrow,
            'used' => false,
        ]);
    }

    public function expired(): static
    {
        return $this->state(fn (array $attributes) => [
            'valid_from' => $this->faker->dateTimeBetween('-60 days', '-30 days'),
            'valid_until' => $this->faker->dateTimeBetween('-30 days', '-1 day'),
            'used' => false,
        ]);
    }

    public function future(): static
    {
        $validFrom = $this->faker->dateTimeBetween('+1 day', '+60 days');
        $validUntil = (clone $validFrom)->modify('+1 day');

        return $this->state(fn (array $attributes) => [
            'valid_from' => $validFrom,
            'valid_until' => $validUntil,
            'used' => false,
        ]);
    }

    public function single(): static
    {
        return $this->state(fn (array $attributes) => [
            'quantity' => 1,
        ]);
    }

    public function group(): static
    {
        return $this->state(fn (array $attributes) => [
            'quantity' => $this->faker->numberBetween(5, 15),
        ]);
    }

    public function adult(): static
    {
        return $this->state(fn (array $attributes) => [
            'price' => $this->faker->randomFloat(2, 40, 80),
        ]);
    }

    public function child(): static
    {
        return $this->state(fn (array $attributes) => [
            'price' => $this->faker->randomFloat(2, 15, 35),
        ]);
    }

    public function free(): static
    {
        return $this->state(fn (array $attributes) => [
            'price' => 0.00,
        ]);
    }

    public function withoutQrCode(): static
    {
        return $this->state(fn (array $attributes) => [
            'qr_code' => null,
        ]);
    }

    private function generateQrCode(): string
    {
        return 'TICKET-' . strtoupper(Str::random(12)) . '-' . time();
    }
}
