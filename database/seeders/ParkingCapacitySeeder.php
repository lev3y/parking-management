<?php

namespace Database\Seeders;

use App\Models\ParkingCapacity;
use App\Models\User;
use Illuminate\Database\Seeder;

class ParkingCapacitySeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'Admin')->firstOrFail();

        ParkingCapacity::firstOrCreate(
            ['id' => 1],
            [
                'total_spaces' => 80,
                'unavailable_spaces' => 2,
                'updated_by' => $admin->id,
            ]
        );
    }
}
