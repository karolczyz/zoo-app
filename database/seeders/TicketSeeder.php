<?php

namespace Database\Seeders;

use App\Models\Ticket;
use App\Models\Order;
use App\Models\User;
use App\Models\Reservation;
use App\Models\TicketType;
use Illuminate\Database\Seeder;

class TicketSeeder extends Seeder
{
    public function run(): void
    {
        $orders = Order::all();
        $users = User::all();
        $reservations = Reservation::all();
        $ticketTypes = TicketType::all();

        if ($orders->isNotEmpty()) {
            $this->createTicketsForOrders($orders, $ticketTypes, 60);
        }

        $this->createTodayTickets($users, $ticketTypes, 15);

        $this->createUsedTickets($users, $ticketTypes, 10);

        $this->createExpiredTickets($users, $ticketTypes, 5);

        $this->createFutureTickets($users, $ticketTypes, 8);

        $this->createGuestTickets($ticketTypes, 2);

    }

    private function createTicketsForOrders($orders, $ticketTypes, int $percentage): void
    {
        $count = intval($percentage * 2);

        foreach ($orders->take(40) as $order) {
            $ticketsCount = rand(1, 4);

            for ($i = 0; $i < $ticketsCount; $i++) {
                $ticketType = $ticketTypes->random();

                Ticket::factory()
                    ->forOrder($order)
                    ->create([
                        'ticket_type_id' => $ticketType->id,
                        'price' => $ticketType->price,
                        'quantity' => rand(1, 2),
                        'valid_from' => $order->visit_date ?? now()->addDays(rand(1, 30)),
                        'valid_until' => ($order->visit_date ?? now()->addDays(rand(1, 30)))->addDay(),
                    ]);
            }
        }
    }

    private function createTodayTickets($users, $ticketTypes, int $count): void
    {
        Ticket::factory()
            ->count($count)
            ->validToday()
            ->create()
            ->each(function ($ticket) use ($users, $ticketTypes) {
                if ($users->isNotEmpty()) {
                    $user = $users->random();
                    $ticket->update([
                        'user_id' => $user->id,
                        'firstname' => $user->firstname,
                        'lastname' => $user->lastname,
                        'email' => $user->email,
                    ]);
                }

                $ticketType = $ticketTypes->random();
                $ticket->update([
                    'ticket_type_id' => $ticketType->id,
                    'price' => $ticketType->price,
                ]);
            });
    }

    private function createUsedTickets($users, $ticketTypes, int $count): void
    {
        Ticket::factory()
            ->count($count)
            ->used()
            ->create()
            ->each(function ($ticket) use ($users, $ticketTypes) {
                if ($users->isNotEmpty()) {
                    $user = $users->random();
                    $ticket->update([
                        'user_id' => $user->id,
                        'firstname' => $user->firstname,
                        'lastname' => $user->lastname,
                        'email' => $user->email,
                    ]);
                }

                $ticketType = $ticketTypes->random();
                $ticket->update([
                    'ticket_type_id' => $ticketType->id,
                    'price' => $ticketType->price,
                    'quantity' => rand(1, 2),
                ]);
            });
    }

    private function createExpiredTickets($users, $ticketTypes, int $count): void
    {
        Ticket::factory()
            ->count($count)
            ->expired()
            ->create()
            ->each(function ($ticket) use ($users, $ticketTypes) {
                if ($users->isNotEmpty()) {
                    $user = $users->random();
                    $ticket->update([
                        'user_id' => $user->id,
                        'firstname' => $user->firstname,
                        'lastname' => $user->lastname,
                        'email' => $user->email,
                    ]);
                }

                $ticketType = $ticketTypes->random();
                $ticket->update([
                    'ticket_type_id' => $ticketType->id,
                    'price' => $ticketType->price,
                ]);
            });
    }

    private function createFutureTickets($users, $ticketTypes, int $count): void
    {
        Ticket::factory()
            ->count($count)
            ->future()
            ->create()
            ->each(function ($ticket) use ($users, $ticketTypes) {
                if ($users->isNotEmpty()) {
                    $user = $users->random();
                    $ticket->update([
                        'user_id' => $user->id,
                        'firstname' => $user->firstname,
                        'lastname' => $user->lastname,
                        'email' => $user->email,
                    ]);
                }

                $ticketType = $ticketTypes->random();
                $ticket->update([
                    'ticket_type_id' => $ticketType->id,
                    'price' => $ticketType->price,
                    'quantity' => rand(1, 3),
                ]);
            });
    }

    private function createGuestTickets($ticketTypes, int $count): void
    {
        Ticket::factory()
            ->count($count)
            ->guest()
            ->validToday()
            ->create()
            ->each(function ($ticket) use ($ticketTypes) {
                $ticketType = $ticketTypes->random();
                $ticket->update([
                    'ticket_type_id' => $ticketType->id,
                    'price' => $ticketType->price,
                ]);
            });
    }

    private function createReservationTickets($reservations, $ticketTypes, int $count): void
    {
        Ticket::factory()
            ->count($count)
            ->create()
            ->each(function ($ticket) use ($reservations, $ticketTypes) {
                $reservation = $reservations->random();
                $ticketType = $ticketTypes->random();

                $ticket->update([
                    'reservation_id' => $reservation->id,
                    'user_id' => $reservation->user_id,
                    'firstname' => $reservation->user->firstname ?? $reservation->firstname,
                    'lastname' => $reservation->user->lastname ?? $reservation->lastname,
                    'email' => $reservation->user->email ?? $reservation->email,
                    'ticket_type_id' => $ticketType->id,
                    'price' => $ticketType->price,
                    'valid_from' => $reservation->visit_date,
                    'valid_until' => $reservation->visit_date->addDay(),
                ]);
            });
    }
}
