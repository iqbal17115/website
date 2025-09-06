<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create a default user for login
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'], // condition
            [
                'name' => 'Admin User',
                'password' => Hash::make('123456789'), // change it later
            ]
        );
    }
}
