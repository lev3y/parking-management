<?php

namespace Database\Seeders;

use App\Models\PricingRule;
use App\Models\PricingVersion;
use App\Models\PricingVersionRule;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PricingVersionSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $admin = User::where('role', 'Admin')->firstOrFail();

            $version = PricingVersion::firstOrCreate(
                ['version_name' => 'Initial Version'],
                [
                    'change_summary' => 'Initial pricing configuration',
                    'is_current' => true,
                    'created_by' => $admin->id,
                ]
            );

            $rules = PricingRule::where('is_deleted', false)->get();

            foreach ($rules as $rule) {
                PricingVersionRule::firstOrCreate(
                    [
                        'pricing_version_id' => $version->id,
                        'category' => $rule->category,
                    ],
                    [
                        'first_two_hours_rate' => $rule->first_two_hours_rate,
                        'subsequent_hour_rate' => $rule->subsequent_hour_rate,
                        'max_daily_rate' => $rule->max_daily_rate,
                    ]
                );
            }
        });
    }
}
