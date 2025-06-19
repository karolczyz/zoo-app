<?php

namespace Database\Seeders;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\TicketType;
use Illuminate\Database\Seeder;

class OrderItemSeeder extends Seeder
{
    public function run(): void
    {
        $ordersWithoutItems = Order::doesntHave('items')->get();

        $ticketTypes = TicketType::all();

        foreach ($ordersWithoutItems as $order) {
            $itemsCount = rand(1, 4);
            $totalAmount = 0;

            for ($i = 0; $i < $itemsCount; $i++) {
                $ticketType = $ticketTypes->random();
                $quantity = rand(1, 3);
                $price = $ticketType->price;

                OrderItem::factory()
                    ->forOrder($order)
                    ->forTicketType($ticketType)
                    ->create([
                        'quantity' => $quantity,
                        'price' => $price,
                    ]);

                $totalAmount += $price * $quantity;
            }

            $order->update(['total_amount' => $totalAmount]);
        }
    }
}
