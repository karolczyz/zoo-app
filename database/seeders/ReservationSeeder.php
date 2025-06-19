<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Reservation;

class ReservationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $reservation = Reservation::factory()->create();

        $reservations = Reservation::factory()->pending()->count(5)->create();

        $reservation = Reservation::factory()->withGuide()->create();

        $reservation = Reservation::factory()
            ->confirmed()
            ->withoutGuide()
            ->create();
    }
}
