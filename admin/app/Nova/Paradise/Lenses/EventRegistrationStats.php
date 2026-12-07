<?php

namespace App\Nova\Paradise\Lenses;

use App\Models\Paradise\Cot;
use Illuminate\Contracts\Database\Eloquent\Builder;
use Laravel\Nova\Fields\ID;
use Laravel\Nova\Fields\Number;
use Laravel\Nova\Fields\Text;
use Laravel\Nova\Http\Requests\LensRequest;
use Laravel\Nova\Http\Requests\NovaRequest;
use Laravel\Nova\Lenses\Lens;

class EventRegistrationStats extends Lens
{
    public static $search = ['id', 'name'];

    public static function query(LensRequest $request, Builder $query): Builder
    {
        $confirmed = fn ($query) => $query->whereNull('deleted_at')->where('status', 'confirmed');

        $query->withCount([
            'reservations as total_registered' => $confirmed,
            'reservations as female_reservations' => fn ($query) => $confirmed($query)->where('sex', 'f'),
            'reservations as male_reservations' => fn ($query) => $confirmed($query)->where('sex', 'm'),
            'reservations as active_holds' => fn ($query) => $query
                ->whereNull('deleted_at')
                ->where('status', 'held')
                ->where('held_until', '>', now('UTC')->toDateTimeString()),
        ])->selectSub(
            Cot::query()
                ->selectRaw('COUNT(DISTINCT paradise_cots.id)')
                ->join('paradise_rooms', 'paradise_rooms.id', '=', 'paradise_cots.room_id')
                ->join('paradise_event_rooms', 'paradise_event_rooms.room_id', '=', 'paradise_rooms.id')
                ->whereColumn('paradise_event_rooms.event_id', 'paradise_events.id')
                ->whereNull('paradise_rooms.deleted_at'),
            'total_beds'
        );

        return $request->withoutTableOrderPrefix()->withOrdering($request->withFilters($query));
    }

    public function fields(NovaRequest $request): array
    {
        return [
            ID::make()->sortable(),
            Text::make('Event', 'name')->sortable(),
            Number::make('Total Registered', 'total_registered')->sortable()
                ->help('Confirmed reservations only; cancelled, refunded, and deleted reservations are excluded.'),
            Number::make('Female Reservations', 'female_reservations')->sortable(),
            Number::make('Male Reservations', 'male_reservations')->sortable(),
            Number::make('Active Holds', 'active_holds')->sortable(),
            Number::make('Total Beds', 'total_beds')->sortable(),
            Number::make('Available Spots', fn () => max(
                0,
                $this->total_beds - $this->total_registered - $this->active_holds
            ))->help('Beds in rooms offered for this event, minus confirmed reservations and unexpired holds.'),
        ];
    }

    public function uriKey(): string
    {
        return 'event-registration-stats';
    }
}
