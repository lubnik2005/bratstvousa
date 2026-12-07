<?php

namespace Tests\Feature;

use App\Models\Paradise\Event;
use App\Nova\Paradise\Lenses\EventRegistrationStats;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Laravel\Nova\Http\Requests\LensRequest;
use Mockery;
use Tests\TestCase;

class ParadiseEventRegistrationStatsTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->travelTo(now('UTC')->setDate(2026, 11, 25)->setTime(12, 0));
        config(['database.connections.d1_paradise' => ['driver' => 'sqlite', 'database' => ':memory:']]);
        DB::purge('d1_paradise');
        DB::forgetExtension('d1_paradise');

        $schema = Schema::connection('d1_paradise');
        $schema->create('paradise_events', function (Blueprint $table) {
            $table->id();
            $table->string('name');
        });
        $schema->create('paradise_rooms', function (Blueprint $table) {
            $table->id();
            $table->timestamp('deleted_at')->nullable();
        });
        $schema->create('paradise_event_rooms', function (Blueprint $table) {
            $table->id();
            $table->integer('event_id');
            $table->integer('room_id');
        });
        $schema->create('paradise_cots', function (Blueprint $table) {
            $table->id();
            $table->integer('room_id');
        });
        $schema->create('paradise_reservations', function (Blueprint $table) {
            $table->id();
            $table->integer('event_id');
            $table->string('status');
            $table->string('sex');
            $table->timestamp('held_until')->nullable();
            $table->timestamp('deleted_at')->nullable();
        });
    }

    public function test_stats_count_confirmed_reservations_and_only_unexpired_holds_per_event(): void
    {
        $db = DB::connection('d1_paradise');
        $db->table('paradise_events')->insert([
            ['id' => 1, 'name' => 'Summer'],
            ['id' => 2, 'name' => 'Winter'],
            ['id' => 3, 'name' => 'Empty'],
        ]);
        $db->table('paradise_rooms')->insert([
            ['id' => 1, 'deleted_at' => null],
            ['id' => 2, 'deleted_at' => '2026-11-24 12:00:00'],
            ['id' => 3, 'deleted_at' => null],
        ]);
        $db->table('paradise_event_rooms')->insert([
            ['event_id' => 1, 'room_id' => 1],
            ['event_id' => 1, 'room_id' => 1],
            ['event_id' => 1, 'room_id' => 2],
            ['event_id' => 2, 'room_id' => 1],
        ]);
        $db->table('paradise_cots')->insert([
            ['room_id' => 1], ['room_id' => 1], ['room_id' => 1], ['room_id' => 1],
            ['room_id' => 2], ['room_id' => 3],
        ]);

        $reservations = [
            ['status' => 'confirmed', 'sex' => 'f'],
            ['status' => 'confirmed', 'sex' => 'm'],
            ['status' => 'held', 'held_until' => '2026-11-25 12:05:00'],
            ['status' => 'held', 'held_until' => '2026-11-25 11:59:59'],
            ['status' => 'held', 'held_until' => '2026-11-25 12:00:00'],
            ['status' => 'held'],
            ['status' => 'cancelled'],
            ['status' => 'refunded'],
            ['status' => 'confirmed', 'deleted_at' => '2026-11-24 12:00:00'],
            ['status' => 'held', 'held_until' => '2026-11-25 12:05:00', 'deleted_at' => '2026-11-24 12:00:00'],
            ['event_id' => 2, 'status' => 'confirmed'],
        ];
        foreach ($reservations as $reservation) {
            $db->table('paradise_reservations')->insert(array_merge([
                'event_id' => 1, 'sex' => 'f', 'held_until' => null, 'deleted_at' => null,
            ], $reservation));
        }

        $request = $this->lensRequest();
        $request->merge(['orderBy' => 'total_registered', 'orderByDirection' => 'desc']);
        $events = EventRegistrationStats::query($request, Event::query())->get();

        $this->assertSame([1, 2, 3], $events->pluck('id')->all());
        $summer = $events[0];
        $this->assertSame(2, $summer->total_registered);
        $this->assertSame(1, $summer->female_reservations);
        $this->assertSame(1, $summer->male_reservations);
        $this->assertSame(1, $summer->active_holds);
        $this->assertSame(4, $summer->total_beds);
        $this->assertSame(1, $this->availableSpots($summer));
        $this->assertSame(3, $this->availableSpots($events[1]));
        $this->assertSame(0, $events[2]->total_registered);
        $this->assertSame(0, $events[2]->total_beds);
        $this->assertSame(0, $this->availableSpots($events[2]));
    }

    public function test_available_spots_never_become_negative(): void
    {
        $db = DB::connection('d1_paradise');
        $db->table('paradise_events')->insert(['id' => 1, 'name' => 'No rooms']);
        $db->table('paradise_reservations')->insert([
            'event_id' => 1, 'sex' => 'f', 'status' => 'confirmed',
        ]);

        $event = EventRegistrationStats::query($this->lensRequest(), Event::query())->firstOrFail();

        $this->assertSame(1, $event->total_registered);
        $this->assertSame(0, $this->availableSpots($event));
    }

    private function lensRequest(): LensRequest
    {
        $request = Mockery::mock(LensRequest::class)->makePartial();
        $request->initialize();
        $request->shouldReceive('lens')->andReturn(new EventRegistrationStats);
        $request->shouldReceive('model')->andReturn(new Event);

        return $request;
    }

    private function availableSpots(Event $event): int
    {
        $lens = new EventRegistrationStats($event);
        $field = collect($lens->fields($this->lensRequest()))->firstWhere('name', 'Available Spots');
        $field->resolve($event);

        return $field->value;
    }
}
