<?php

namespace Database\Seeders;

use App\Models\TicketType;
use Illuminate\Database\Seeder;

class TicketTypeSeeder extends Seeder
{
    public function run(): void
    {
        $ticketTypes = [
            [
                'name' => 'Bilet normalny',
                'description' => 'Standardowy bilet wstępu do zoo',
                'price' => 45.00,
            ],
            [
                'name' => 'Bilet ulgowy',
                'description' => 'Bilet dla studentów, uczniów i seniorów',
                'price' => 25.00,
            ],
            [
                'name' => 'Bilet dziecięcy',
                'description' => 'Bilet dla dzieci do 16 lat',
                'price' => 20.00,
            ],
            [
                'name' => 'Bilet rodzinny 2+2',
                'description' => 'Bilet dla 2 dorosłych i 2 dzieci',
                'price' => 120.00,
            ],
            [
                'name' => 'Bilet grupowy',
                'description' => 'Bilet dla grup zorganizowanych (min. 10 osób)',
                'price' => 35.00,
            ],
            [
                'name' => 'Bilet VIP',
                'description' => 'Bilet z przewodnikiem i dodatkowymi atrakcjami',
                'price' => 85.00,
            ],
        ];
    }
}
