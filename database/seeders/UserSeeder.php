<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Admin user
        User::create([
            'name' => 'Ganapathy',
            'email' => 'spganapathy2901@gmail.com',
            'password' => Hash::make('12345'),
            'is_admin' => true,
        ]);

        // Normal user
        User::create([
            'name' => 'Subramanian',
            'email' => 'ganapathy2901@gmail.com',
            'password' => Hash::make('12345'),
            'is_admin' => false,
        ]);
    }
}
