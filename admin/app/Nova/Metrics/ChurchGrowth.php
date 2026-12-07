<?php

namespace App\Nova\Metrics;

use App\Models\ChurchStatistic;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Metrics\Partition;

class ChurchGrowth extends Partition
{
    public $name = 'Reported additions · 2026';

    public function calculate(NovaRequest $request)
    {
        $row = ChurchStatistic::query()->where('year', 2026)->selectRaw(
            "sum(json_extract(numbers, '$.baptisms')) as baptized, sum(json_extract(numbers, '$.transfers')) as transferred"
        )->first();

        return $this->result(['Baptized' => (int) $row->baptized, 'Transferred in' => (int) $row->transferred]);
    }
}
