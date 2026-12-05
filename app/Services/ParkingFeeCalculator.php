<?php

namespace App\Services;

use App\Models\PricingVersionRule;

class ParkingFeeCalculator
{
    public function calculate(int $totalMinutes, PricingVersionRule $rule): int
    {
        if ($totalMinutes <= 0) {
            return 0;
        }

        // Convert rate to cents to avoid floating calculation issue
        $firstTwoHoursRate = (int) round((float) $rule->first_two_hours_rate * 100);
        $subsequentHourRate = (int) round((float) $rule->subsequent_hour_rate * 100);
        $maxDailyRate = (int) round((float) $rule->max_daily_rate * 100);

        $totalCharges = 0;
        $timesReached24Hours = intdiv($totalMinutes, 1440);

        if ($totalMinutes <= 120) {
            // If stay within 2 hour
            $totalCharges = $firstTwoHoursRate;
        }
        elseif ($totalMinutes > 120 && $timesReached24Hours === 0)
        {
            // Stay longer than 2 hour but not exceed 24 hours
            $totalCharges += $firstTwoHoursRate;
            $totalMinutes -= 120;
            $billableHours = ceil($totalMinutes / 60);
            $totalCharges += ($billableHours * $subsequentHourRate);

            // If exceed daily rate, cap the amount
            if ($totalCharges > $maxDailyRate) {
                $totalCharges = $maxDailyRate;
            }
        }
        else if ($timesReached24Hours > 0)
        {
            // Stay more than a day, charge by max daily rate with days first
            // Before charge, make sure find the min value
            $firstDayDailyCharge = min(
                ($firstTwoHoursRate + (22 * $subsequentHourRate)),
                $maxDailyRate
            );
            $onwardDayDailyCharge = min(
                24 * $subsequentHourRate,
                $maxDailyRate
            );

            // Settle first day
            $totalCharges += $firstDayDailyCharge;
            $totalMinutes -= 1440;
            $timesReached24Hours--;

            // Settle remaining full day (24 hours)
            $totalCharges += $onwardDayDailyCharge * $timesReached24Hours;
            $totalMinutes -= 1440 * $timesReached24Hours;

            $billableHours = ceil($totalMinutes / 60);
            $remainingCharges = $billableHours * $subsequentHourRate;

            // If exceed daily rate, cap the amount
            if ($remainingCharges > $maxDailyRate) {
                $remainingCharges = $maxDailyRate;
            }
            $totalCharges += $remainingCharges;
        }

        return $totalCharges;
    }
}
