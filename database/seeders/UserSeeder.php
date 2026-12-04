<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Check whether the search condition existed (email), creates if not
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Mary',
                'password' => 'admin123',
                'role' => 'Admin',
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'operator1@example.com'],
            [
                'name' => 'John',
                'password' => 'operator123',
                'role' => 'Operator',
                'is_active' => true,
            ]
        );

        User::firstOrCreate(
            ['email' => 'operator2@example.com'],
            [
                'name' => 'Daniel',
                'password' => 'operator123',
                'role' => 'Operator',
                'is_active' => false,
            ]
        );
    }
}
