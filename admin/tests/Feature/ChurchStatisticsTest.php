<?php

namespace Tests\Feature;

use App\Models\ChurchStatistic;
use App\Models\User;
use App\Nova\ChurchStatistic as StatisticsResource;
use App\Nova\Metrics\ChurchGrowth;
use App\Nova\Metrics\MeetingHouses;
use Illuminate\Support\Facades\DB;
use Laravel\Nova\Http\Requests\NovaRequest;
use Mockery;
use Tests\TestCase;

class ChurchStatisticsTest extends TestCase
{
    public function test_reports_feed_charts_and_export_without_disclosing_contacts(): void
    {
        config(['database.connections.d1' => ['driver' => 'sqlite', 'database' => ':memory:']]);
        DB::purge('d1');
        DB::forgetExtension('d1');
        $db = DB::connection('d1');
        $db->unprepared(file_get_contents(base_path('../app/drizzle/0010_church_statistics.sql')));
        $db->table('church_statistics')->insert([
            'year' => 2026, 'city' => 'Tacoma', 'state' => 'WA', 'leader' => 'Leader',
            'email' => 'private@example.org', 'numbers' => '{"members":40,"baptisms":2,"transfers":1}',
            'candidates' => 0, 'meeting_house' => 1,
        ]);
        $request = NovaRequest::create('/');
        $user = Mockery::mock(User::class)->makePartial();
        $user->shouldReceive('hasPermissionTo')->with('view church_statistics_contacts')->andReturn(false);
        $request->setUserResolver(fn () => $user);
        $report = ChurchStatistic::firstOrFail();
        $resource = new StatisticsResource($report);
        foreach ($resource->fields($request) as $field) {
            if (in_array($field->attribute, ['name', 'email', 'phone', 'leader'], true)) {
                $this->assertFalse($field->authorizedToSee($request));
            }
        }
        $export = ($resource->actions($request)[0]->withFormatCallback)($report);
        $this->assertSame(40, $export['members']);
        $this->assertNotContains('private@example.org', $export);
        $this->assertNotContains('Leader', $export);
        $this->assertEquals(['Baptized' => 2, 'Transferred in' => 1], (new ChurchGrowth)->calculate($request)->value);
        $this->assertEquals([1 => 1], (new MeetingHouses)->calculate($request)->value);
    }
}
