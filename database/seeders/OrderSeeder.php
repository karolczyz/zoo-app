<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\User;
use App\Models\TicketType;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $ticketTypes = TicketType::all();

        if ($ticketTypes->isEmpty()) {
            $ticketTypes = collect([
                TicketType::create(['name' => 'Bilet normalny', 'price' => 45.00, 'description' => 'Standardowy bilet wstępu']),
                TicketType::create(['name' => 'Bilet ulgowy', 'price' => 25.00, 'description' => 'Bilet dla studentów i seniorów']),
                TicketType::create(['name' => 'Bilet dziecięcy', 'price' => 20.00, 'description' => 'Bilet dla dzieci do 16 lat']),
                TicketType::create(['name' => 'Bilet rodzinny', 'price' => 120.00, 'description' => 'Bilet dla 2 dorosłych i 2 dzieci']),
                TicketType::create(['name' => 'Bilet grupowy', 'price' => 35.00, 'description' => 'Bilet dla grup zorganizowanych']),
            ]);
        }

        $this->createPaidOrders($users, $ticketTypes, 40);
        $this->createPendingOrders($users, $ticketTypes, 8);
        $this->createCancelledOrders($users, $ticketTypes, 3);
        $this->createGuestOrders($ticketTypes, 15);
        $this->createTodayOrders($users, $ticketTypes, 5);
        $this->createExpensiveOrders($users, $ticketTypes, 3);
    }

    private function createPaidOrders($users, $ticketTypes, int $count): void
    {
        for ($orderIndex = 0; $orderIndex < $count; $orderIndex++) {
            $order = Order::factory()->paid()->create();

            $user = $users->random();
            $order->update([
                'user_id' => $user->id,
                'firstname' => $user->firstname,
                'lastname' => $user->lastname,
                'email' => $user->email,
            ]);

            $itemsCount = rand(1, 4);
            $totalAmount = 0;

            for ($i = 0; $i < $itemsCount; $i++) {
                $ticketType = $ticketTypes->random();
                $quantity = rand(1, 3);
                $price = $ticketType->price;

                OrderItem::factory()
                    ->forOrder($order)
                    ->create([
                        'ticket_type_id' => $ticketType->id,
                        'quantity' => $quantity,
                        'price' => $price,
                    ]);

                $totalAmount += $price * $quantity;
            }

            $order->update(['total_amount' => $totalAmount]);
        }
    }

    private function createPendingOrders($users, $ticketTypes, int $count): void
    {
        for ($orderIndex = 0; $orderIndex < $count; $orderIndex++) {
            $order = Order::factory()->pending()->create();

            $user = $users->random();
            $order->update([
                'user_id' => $user->id,
                'firstname' => $user->firstname,
                'lastname' => $user->lastname,
                'email' => $user->email,
            ]);

            $itemsCount = rand(1, 2);
            $totalAmount = 0;

            for ($i = 0; $i < $itemsCount; $i++) {
                $ticketType = $ticketTypes->random();
                $quantity = rand(1, 2);
                $price = $ticketType->price;

                OrderItem::factory()
                    ->forOrder($order)
                    ->create([
                        'ticket_type_id' => $ticketType->id,
                        'quantity' => $quantity,
                        'price' => $price,
                    ]);

                $totalAmount += $price * $quantity;
            }

            $order->update(['total_amount' => $totalAmount]);
        }
    }

    private function createCancelledOrders($users, $ticketTypes, int $count): void
    {
        for ($orderIndex = 0; $orderIndex < $count; $orderIndex++) {
            $order = Order::factory()->cancelled()->create();

            $user = $users->random();
            $order->update([
                'user_id' => $user->id,
                'firstname' => $user->firstname,
                'lastname' => $user->lastname,
                'email' => $user->email,
            ]);

            $ticketType = $ticketTypes->random();
            $quantity = rand(1, 2);
            $price = $ticketType->price;

            OrderItem::factory()
                ->forOrder($order)
                ->create([
                    'ticket_type_id' => $ticketType->id,
                    'quantity' => $quantity,
                    'price' => $price,
                ]);

            $order->update(['total_amount' => $price * $quantity]);
        }
    }

    private function createGuestOrders($ticketTypes, int $count): void
    {
        for ($orderIndex = 0; $orderIndex < $count; $orderIndex++) {
            $order = Order::factory()->guest()->paid()->create();

            $itemsCount = rand(1, 3);
            $totalAmount = 0;

            for ($i = 0; $i < $itemsCount; $i++) {
                $ticketType = $ticketTypes->random();
                $quantity = rand(1, 2);
                $price = $ticketType->price;

                OrderItem::factory()
                    ->forOrder($order)
                    ->create([
                        'ticket_type_id' => $ticketType->id,
                        'quantity' => $quantity,
                        'price' => $price,
                    ]);

                $totalAmount += $price * $quantity;
            }

            $order->update(['total_amount' => $totalAmount]);
        }
    }

    private function createTodayOrders($users, $ticketTypes, int $count): void
    {
        for ($orderIndex = 0; $orderIndex < $count; $orderIndex++) {
            $order = Order::factory()->today()->paid()->create();

            $user = $users->random();
            $order->update([
                'user_id' => $user->id,
                'firstname' => $user->firstname,
                'lastname' => $user->lastname,
                'email' => $user->email,
            ]);

            $ticketType = $ticketTypes->random();
            $quantity = rand(1, 4);
            $price = $ticketType->price;

            OrderItem::factory()
                ->forOrder($order)
                ->create([
                    'ticket_type_id' => $ticketType->id,
                    'quantity' => $quantity,
                    'price' => $price,
                ]);

            $order->update(['total_amount' => $price * $quantity]);
        }
    }

    private function createExpensiveOrders($users, $ticketTypes, int $count): void
    {
        for ($orderIndex = 0; $orderIndex < $count; $orderIndex++) {
            $order = Order::factory()->expensive()->paid()->create();

            $user = $users->random();
            $order->update([
                'user_id' => $user->id,
                'firstname' => $user->firstname,
                'lastname' => $user->lastname,
                'email' => $user->email,
            ]);

            $itemsCount = rand(5, 10);
            $totalAmount = 0;

            for ($i = 0; $i < $itemsCount; $i++) {
                $ticketType = $ticketTypes->random();
                $quantity = rand(2, 5);
                $price = $ticketType->price;

                OrderItem::factory()
                    ->forOrder($order)
                    ->create([
                        'ticket_type_id' => $ticketType->id,
                        'quantity' => $quantity,
                        'price' => $price,
                    ]);

                $totalAmount += $price * $quantity;
            }

            $order->update(['total_amount' => $totalAmount]);
        }
    }
}
