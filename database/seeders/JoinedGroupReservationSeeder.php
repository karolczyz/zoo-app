<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\JoinedGroupReservation;

class JoinedGroupReservationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        JoinedGroupReservation::factory()->withoutReservation()->count(20)->create();
    }
}
