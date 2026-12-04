<?php

namespace Database\Seeders;

use App\Models\PricingRule;
use App\Models\User;
use Illuminate\Database\Seeder;

class PricingRuleSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('role', 'Admin')->firstOrFail();

        $rules = [
            [
                'category' => 'Public',
                'first_two_hours_rate' => 5.00,
                'subsequent_hour_rate' => 2.00,
                'max_daily_rate' => 20.00,
            ],
            [
                'category' => 'Hotel Guest',
                'first_two_hours_rate' => 3.00,
                'subsequent_hour_rate' => 1.00,
                'max_daily_rate' => 12.00,
            ],
        ];

        foreach ($rules as $rule) {
            PricingRule::firstOrCreate(
                ['category' => $rule['category']],
                [
                    ...$rule,
                    'is_deleted' => false,
                    'created_by' => $admin->id,
                ]
            );
        }
    }
}
