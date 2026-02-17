<?php

namespace App\Helpers;

use Illuminate\Support\Carbon;

class StatsHelper
{
    /**
     * Get start/end dates for the chosen period vs the previous equivalent period.
     * Supported: 'day', 'week', 'month', 'year'
     */
    public static function getComparisonPeriods(string $period = 'month'): array
    {
        $period = strtolower($period);
        
        // Define the start and end of the current period
        $currentStart = Carbon::now()->startOf($period);
        $currentEnd   = Carbon::now(); // Up to now

        // Define the previous period by subtracting 1 unit of the chosen period
        $previousStart = (clone $currentStart)->sub($period)->startOf($period);
        $previousEnd   = (clone $currentStart)->sub($period)->endOf($period);

        return [
            'current' => [
                'start' => $currentStart->toDateTimeString(),
                'end'   => $currentEnd->toDateTimeString(),
            ],
            'previous' => [
                'start' => $previousStart->toDateTimeString(),
                'end'   => $previousEnd->toDateTimeString(),
            ],
        ];
    }

    /**
     * A simple growth calculator that returns a percentage and a direction
     */
    public static function calculateGrowth(float $current, float $previous): array
    {
        if ($previous <= 0) {
            return ['percentage' => $current > 0 ? 100 : 0, 'direction' => $current === 0 ? "static" : ($current > 0 ? "up" : "down"), 'is_growth' => $current > 0];
        }

        $change = (($current - $previous) / $previous) * 100;

        return [
            'percentage' => round(abs($change), 2),
            'direction'  => $change >= 0 ? 'up' : 'down',
            'is_growth'  => $change >= 0
        ];
    }
}