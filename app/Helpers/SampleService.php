<?php

namespace App\Services\V1;

use App\Helpers\StatsHelper;
use App\Repositories\V1\SampleModelRepository;
use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class SampleService extends BaseService
{
    /**
     * We inject the repository specifically here so we 
     * know which table we are counting for the stats.
     */
    public function __construct(SampleModelRepository $repository)
    {
        parent::__construct($repository);
    }

    public function getDashboardStats(string $period = 'month'): array
    {
        $dates = StatsHelper::getComparisonPeriods($period);

        // 1. Get count for current period
        $currentCount = $this->repository->countBetween(
            $dates['current']['start'],
            $dates['current']['end']
        );

        // 2. Get count for previous period
        $previousCount = $this->repository->countBetween(
            $dates['previous']['start'],
            $dates['previous']['end']
        );

        return [
            'total'  => $currentCount,
            'growth' => StatsHelper::calculateGrowth($currentCount, $previousCount),
            'period' => $period,
            'range'  => [
                'from' => $dates['current']['start'],
                'to'   => $dates['current']['end'],
            ]
        ];
    }



    public function getChartData(string $period = 'month'): array
    {
        $dates = StatsHelper::getComparisonPeriods($period);

        // Logic: Year -> month | Month -> week | Otherwise -> day
        $groupType = match ($period) {
            'year'  => 'year', // Repository will format as %Y-%m (monthly)
            'month' => 'month', // Repository will format as %Y-%v (weekly)
            default => 'day'
        };

        $trend = $this->repository->getTrend($dates['current']['start'], $dates['current']['end'], $groupType);

        $startDate = Carbon::parse($dates['current']['start']);
        $endDate = Carbon::parse($dates['current']['end']);
        $allData = collect();

        while ($startDate->lte($endDate)) {
            // Define Lookup Key (to match DB result) and Display Label
            if ($period === 'year') {
                $lookup  = $startDate->format('Y-m');
                $display = $startDate->format('M Y');
                $step    = 'addMonth';
            } elseif ($period === 'month') {
                $lookup  = $startDate->format('Y-W'); // ISO Week
                $display = 'Week ' . $startDate->weekOfYear;
                $step    = 'addWeek';
            } else {
                $lookup  = $startDate->format('Y-m-d');
                $display = $startDate->format('M d');
                $step    = 'addDay';
            }

            $match = $trend->firstWhere('period', $lookup);

            $allData->push([
                'label' => $display,
                'value' => $match ? $match->count : 0
            ]);

            $startDate->$step();
        }

        return [
            'labels' => $allData->pluck('label'),
            'values' => $allData->pluck('value'),
        ];
    }
}
