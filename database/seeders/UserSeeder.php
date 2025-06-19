<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::factory(10)->create([
            'role' => 'user',
        ]);

        User::factory(1)->create([
            'role' => 'admin',
            'firstname' => 'Admin',
            'lastname' => 'User',
            'email' => 'admin@admin.pl',
            'password' => bcrypt('admin'),
            'phone' => '123456789',
        ]);
    }
}
