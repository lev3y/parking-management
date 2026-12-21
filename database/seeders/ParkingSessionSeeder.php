<?php

namespace Database\Seeders;

use App\Models\ParkingSession;
use App\Models\PricingVersion;
use App\Models\PricingVersionRule;
use App\Models\User;
use App\Services\ParkingFeeCalculator;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ParkingSessionSeeder extends Seeder
{
    public function run(ParkingFeeCalculator $calculator): void
    {
        // Prevent duplicate sample records
        if (ParkingSession::exists()) {
            return;
        }

        DB::transaction(function () use ($calculator) {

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

            // Active sessions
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
                    'entry_time' => $entryTime,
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

            // Completed sessions
            $completedSessions = [
                [
                    'plate' => 'ABC8888',
                    'category' => 'Public',
                    'entry_hours_ago' => 5,
                    'exit_hours_ago' => 1,
                    'payment_method' => 'Cash',
                ],
                [
                    'plate' => 'XYZ1111',
                    'category' => 'Hotel Guest',
                    'entry_hours_ago' => 4,
                    'exit_hours_ago' => 2,
                    'payment_method' => 'Card',
                ],
                [
                    'plate' => 'DEF2222',
                    'category' => 'Public',
                    'entry_hours_ago' => 6,
                    'exit_hours_ago' => 3,
                    'payment_method' => 'E-wallet',
                ],
                [
                    'plate' => 'GHI3333',
                    'category' => 'Hotel Guest',
                    'entry_hours_ago' => 5,
                    'exit_hours_ago' => 4,
                    'payment_method' => 'Cash',
                ],
                [
                    'plate' => 'MNO4444',
                    'category' => 'Public',
                    'entry_hours_ago' => 7,
                    'exit_hours_ago' => 5,
                    'payment_method' => 'Card',
                ],
            ];

            foreach ($completedSessions as $session) {

                $rule = $session['category'] === 'Public'
                    ? $publicRule
                    : $hotelRule;

                $entryTime = now()->subHours($session['entry_hours_ago']);
                $exitTime = now()->subHours($session['exit_hours_ago']);

                // Calculate charges using the actual pricing calculator
                $totalMinutes = (int) $entryTime->diffInMinutes($exitTime);

                $chargesInCents = $calculator->calculate(
                    $totalMinutes,
                    $rule
                );

                ParkingSession::create([
                    'plate_number' => $session['plate'],
                    'pricing_version_id' => $version->id,
                    'pricing_version_rule_id' => $rule->id,
                    'entry_time' => $entryTime,
                    'exit_time' => $exitTime,
                    'entry_handle_by' => $operator->id,
                    'exit_handle_by' => $admin->id,
                    'total_charges' => $chargesInCents / 100,
                    'payment_method' => $session['payment_method'],
                    'payment_status' => 'Paid',
                    'note' => null,
                    'created_at' => $entryTime,
                    'updated_at' => $exitTime,
                ]);
            }

            // Older completed sessions
            $olderSessions = [
                ['OLD1111', 1, 'Public'],
                ['OLD2222', 2, 'Hotel Guest'],
                ['OLD3333', 3, 'Public'],
            ];

            foreach ($olderSessions as [$plate, $daysAgo, $category]) {

                $rule = $category === 'Public'
                    ? $publicRule
                    : $hotelRule;

                $exitTime = now()->subDays($daysAgo)->setTime(18, 0);
                $entryTime = $exitTime->copy()->subHours(4);

                // Calculate charges using the actual pricing calculator
                $totalMinutes = (int) $entryTime->diffInMinutes($exitTime);

                $chargesInCents = $calculator->calculate(
                    $totalMinutes,
                    $rule
                );

                ParkingSession::create([
                    'plate_number' => $plate,
                    'pricing_version_id' => $version->id,
                    'pricing_version_rule_id' => $rule->id,
                    'entry_time' => $entryTime,
                    'exit_time' => $exitTime,
                    'entry_handle_by' => $operator->id,
                    'exit_handle_by' => $admin->id,
                    'total_charges' => $chargesInCents / 100,
                    'payment_method' => 'Cash',
                    'payment_status' => 'Paid',
                    'note' => null,
                    'created_at' => $entryTime,
                    'updated_at' => $exitTime,
                ]);
            }

        });
    }
}
