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
        $users = [
            [
                'name' => 'Admin',
                'email' => 'admin@gmail.com',
                'password' => '12345678',
            ],
            [
                'name' => 'Jukandi',
                'email' => 'jukandi@gmail.com',
                'password' => '12345678',
            ],
            [
                'name' => 'Putri',
                'email' => 'putri@gmail.com',
                'password' => '12345678',
            ],
            [
                'name' => 'Kayla',
                'email' => 'kayla@gmail.com',
                'password' => '12345678',
            ],
            [
                'name' => 'Anss',
                'email' => 'anss@gmail.com',
                'password' => '12345678',
            ],
        ];

        User::insert($users);
    }
}
