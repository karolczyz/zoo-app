<?php

namespace Database\Seeders;

use App\Models\JoinedGroupReservation;
use App\Models\Order;
use App\Models\Ticket;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AnimalSeeder::class,
            TicketTypeSeeder::class,
            GuideSeeder::class,
            UserSeeder::class,
            ReservationSeeder::class,
            JoinedGroupReservationSeeder::class,
            OrderSeeder::class,
            OrderItemSeeder::class,
            TicketSeeder::class,
        ]);
    }
}
