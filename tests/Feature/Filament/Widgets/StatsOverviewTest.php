<?php

namespace Tests\Feature\Filament\Widgets;

use App\Filament\Widgets\StatsOverview;
use Illuminate\Database\Events\QueryExecuted;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Livewire\Livewire;
use Tests\TestCase;

class StatsOverviewTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_stats_use_one_aggregate_query_per_data_table(): void
    {
        $aggregateQueries = 0;

        DB::listen(function (QueryExecuted $query) use (&$aggregateQueries): void {
            if (str_contains(strtolower($query->sql), 'count(case when')) {
                $aggregateQueries++;
            }
        });

        Livewire::test(StatsOverview::class)
            ->assertSee('Total Dosen')
            ->assertSee('Publikasi')
            ->assertSee('Penelitian');

        $this->assertSame(3, $aggregateQueries);
    }
}
