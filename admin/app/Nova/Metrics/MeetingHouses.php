<?php

namespace App\Nova\Metrics;

use App\Models\ChurchStatistic;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Metrics\Partition;

class MeetingHouses extends Partition
{
    public $name = 'Own house of prayer · 2026 reports';

    public function calculate(NovaRequest $request)
    {
        return $this->count($request, ChurchStatistic::query()->where('year', 2026), 'meeting_house')
            ->label(fn ($value) => $value ? 'Yes' : 'No');
    }
}
