<?php

namespace Database\Seeders;

use App\Models\ParkingSession;
use App\Models\PricingVersion;
use App\Models\PricingVersionRule;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ParkingSessionSeeder extends Seeder
{
    public function run(): void
    {
        // Prevent duplicate sample records
        if (ParkingSession::exists()) {
            return;
        }

        DB::transaction(function () {

            // Retrieve the current pricing version
            $version = PricingVersion::where('is_current', true)
                ->firstOrFail();

            // Retrieve pricing snapshots
            $publicRule = PricingVersionRule::where('pricing_version_id', $version->id)
                ->where('category', 'Public')
                ->firstOrFail();

            $hotelRule = PricingVersionRule::where('pricing_version_id', $version->id)
                ->where('category', 'Hotel Guest')
                ->firstOrFail();

            // Retrieve users responsible for handling sessions
            $operator = User::where('email', 'operator1@example.com')
                ->firstOrFail();

            $admin = User::where('email', 'admin@example.com')
                ->firstOrFail();

            $activeSessions = [
                ['ABC1234', 1],
                ['WXY5678', 2],
                ['VBN1234', 3],
                ['JKL5678', 5],
                ['QRS1234', 90],
            ];

            foreach ($activeSessions as [$plate, $hoursAgo]) {
                $entryTime = now()->subHours($hoursAgo);

                ParkingSession::create([
                    'plate_number' => $plate,
                    'pricing_version_id' => $version->id,
                    'pricing_version_rule_id' => null,
                    'entry_time' => now()->subHours($hoursAgo),
                    'exit_time' => null,
                    'entry_handle_by' => $operator->id,
                    'exit_handle_by' => null,
                    'total_charges' => null,
                    'payment_method' => null,
                    'payment_status' => 'Pending',
                    'note' => null,
                    'created_at' => $entryTime,
                    'updated_at' => $entryTime,
                ]);
            }

            $completedSessions = [
                [
                    'plate' => 'ABC8888',
                    'category' => 'Public',
                    'entry_hours_ago' => 5,
                    'exit_hours_ago' => 1,
                    'charges' => 12.00,
                    'payment_method' => 'Cash',
                ],
                [
                    'plate' => 'XYZ1111',
                    'category' => 'Hotel Guest',
                    'entry_hours_ago' => 4,
                    'exit_hours_ago' => 2,
                    'charges' => 8.00,
                    'payment_method' => 'Card',
                ],
                [
                    'plate' => 'DEF2222',
                    'category' => 'Public',
                    'entry_hours_ago' => 6,
                    'exit_hours_ago' => 3,
                    'charges' => 20.00,
                    'payment_method' => 'E-wallet',
                ],
                [
                    'plate' => 'GHI3333',
                    'category' => 'Hotel Guest',
                    'entry_hours_ago' => 3,
                    'exit_hours_ago' => 4,
                    'charges' => 5.00,
                    'payment_method' => 'Cash',
                ],
                [
                    'plate' => 'MNO4444',
                    'category' => 'Public',
                    'entry_hours_ago' => 7,
                    'exit_hours_ago' => 5,
                    'charges' => 15.00,
                    'payment_method' => 'Card',
                ],
            ];

            foreach ($completedSessions as $session) {

                $rule = $session['category'] === 'Public'
                    ? $publicRule
                    : $hotelRule;

                $entryTime = now()->subHours($session['entry_hours_ago']);
                $exitTime = now()->subHours($session['exit_hours_ago']);

                ParkingSession::create([
                    'plate_number' => $session['plate'],
                    'pricing_version_id' => $version->id,
                    'pricing_version_rule_id' => $rule->id,
                    'entry_time' => $entryTime,
                    'exit_time' => $exitTime,
                    'entry_handle_by' => $operator->id,
                    'exit_handle_by' => $admin->id,
                    'total_charges' => $session['charges'],
                    'payment_method' => $session['payment_method'],
                    'payment_status' => 'Paid',
                    'note' => null,
                    'created_at' => $entryTime,
                    'updated_at' => $exitTime,
                ]);
            }

            $olderSessions = [
                ['OLD1111', 1, 'Public', 18.00],
                ['OLD2222', 2, 'Hotel Guest', 10.00],
                ['OLD3333', 3, 'Public', 20.00],
            ];

            foreach ($olderSessions as [$plate, $daysAgo, $category, $charges]) {

                $rule = $category === 'Public'
                    ? $publicRule
                    : $hotelRule;

                $exitTime = now()->subDays($daysAgo)->setTime(18, 0);
                $entryTime = $exitTime->copy()->subHours(4);

                ParkingSession::create([
                    'plate_number' => $plate,
                    'pricing_version_id' => $version->id,
                    'pricing_version_rule_id' => $rule->id,
                    'entry_time' => $entryTime,
                    'exit_time' => $exitTime,
                    'entry_handle_by' => $operator->id,
                    'exit_handle_by' => $admin->id,
                    'total_charges' => $charges,
                    'payment_method' => 'Cash',
                    'payment_status' => 'Paid',
                    'note' => null,
                    'created_at' => $entryTime,
                    'updated_at' => $exitTime ?? $entryTime,
                ]);
            }

        });
    }
}
