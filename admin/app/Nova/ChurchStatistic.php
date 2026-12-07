<?php

namespace App\Nova;

use App\Models\ChurchStatistic as Report;
use App\Nova\Metrics\ChurchGrowth;
use App\Nova\Metrics\MeetingHouses;
use Laravel\Nova\Actions\ExportAsCsv;
use Laravel\Nova\Fields\Boolean;
use Laravel\Nova\Fields\DateTime;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\KeyValue;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\NovaRequest;

class ChurchStatistic extends Resource
{
    public static $model = Report::class;

    public static $title = 'city';

    public static $search = ['city', 'state'];

    public static $globallySearchable = false;

    public static function label()
    {
        return 'Statistics';
    }

    public function fields(NovaRequest $request)
    {
        $private = fn ($request) => $request->user()->hasPermissionTo('view church_statistics_contacts');

        return [
            ID::make()->sortable(),
            Number::make('Year')->sortable(),
            Text::make('City')->sortable(),
            Text::make('State')->sortable(),
            Number::make('Members', fn () => $this->numbers['members']),
            KeyValue::make('Reported counts', 'numbers')->onlyOnDetail(),
            Text::make('Candidates for ministry', fn () => $this->resource->candidateCountLabel()),
            Boolean::make('Own house of prayer', 'meeting_house'),
            DateTime::make('Submitted', 'created_at')->sortable(),
            Text::make('Church leader', 'leader')->onlyOnDetail()->canSee($private),
            Text::make('Submitter', 'name')->onlyOnDetail()->canSee($private),
            Text::make('Email')->onlyOnDetail()->canSee($private),
            Text::make('Phone')->onlyOnDetail()->canSee($private),
        ];
    }

    public function cards(NovaRequest $request)
    {
        $allowed = fn ($request) => static::authorizedToViewAny($request);

        return [ChurchGrowth::make()->canSee($allowed), MeetingHouses::make()->canSee($allowed)];
    }

    public function actions(NovaRequest $request)
    {
        $allowed = fn ($request) => static::authorizedToViewAny($request);

        return [ExportAsCsv::make('Download statistics')->canSee($allowed)->canRun($allowed)
            ->withFormat(function (Report $report) {
                $cell = fn ($value) => preg_match('/^\s*[=+@-]/u', $value) ? "'".$value : $value;

                return [
                    'Report ID' => $report->id, 'Year' => $report->year,
                    'City' => $cell($report->city), 'State' => $cell($report->state),
                    ...\Illuminate\Support\Arr::except($report->numbers, ['candidates']),
                    'Candidates for ministry' => $report->candidateCountLabel(),
                    'Own house of prayer' => $report->meeting_house ? 'Yes' : 'No',
                    'Submitted' => $report->created_at->toIso8601String(),
                ];
            })];
    }
}
