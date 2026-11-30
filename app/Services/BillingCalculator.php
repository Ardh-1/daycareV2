<?php

namespace App\Services;

use Carbon\CarbonInterface;

class BillingCalculator
{
    /**
     * @return array{
     *     duration_minutes: int,
     *     daily_rate: float,
     *     normal_hours: int,
     *     overtime_hourly_rate: float,
     *     overtime_hours: int,
     *     overtime_amount: float,
     *     total_amount: float
     * }
     */
    public function calculate(
        CarbonInterface $checkedInAt,
        CarbonInterface $checkedOutAt,
        float $dailyRate,
        int $normalHours,
        float $overtimeHourlyRate,
    ): array {
        $durationMinutes = max(0, (int) floor($checkedInAt->diffInMinutes($checkedOutAt, false)));
        $normalMinutes = max(0, $normalHours) * 60;
        $excessMinutes = max(0, $durationMinutes - $normalMinutes);
        $overtimeHours = $excessMinutes > 0 ? (int) ceil($excessMinutes / 60) : 0;
        $overtimeAmount = round($overtimeHours * $overtimeHourlyRate, 2);
        $totalAmount = round($dailyRate + $overtimeAmount, 2);

        return [
            'duration_minutes' => $durationMinutes,
            'daily_rate' => round($dailyRate, 2),
            'normal_hours' => $normalHours,
            'overtime_hourly_rate' => round($overtimeHourlyRate, 2),
            'overtime_hours' => $overtimeHours,
            'overtime_amount' => $overtimeAmount,
            'total_amount' => $totalAmount,
        ];
    }
}
