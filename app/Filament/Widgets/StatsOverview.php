<?php

namespace App\Filament\Widgets;

use App\Models\Lecturer;
use App\Models\Publication;
use App\Models\Research;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    /**
     * @return int | array<string, ?int>
     */
    protected function getColumns(): int | array | null
    {
        return [
            'default' => 1,
            'sm' => 2,
            'xl' => 4,
        ];
    }

    protected function getStats(): array
    {
        $years = range(now()->year - 5, now()->year);

        $lecturerGrowth = collect($years)
            ->map(fn (int $year): int => Lecturer::published()
                ->whereYear('tanggal_bergabung', '<=', $year)
                ->count())
            ->all();

        $publicationGrowth = collect($years)
            ->map(fn (int $year): int => Publication::query()
                ->where('tahun', '<=', $year)
                ->count())
            ->all();

        $researchGrowth = collect($years)
            ->map(fn (int $year): int => Research::query()
                ->where('tahun', '<=', $year)
                ->count())
            ->all();

        return [
            Stat::make('Total Dosen', (string) Lecturer::published()->count())
                ->description('Dosen aktif di situs publik')
                ->descriptionIcon('heroicon-m-users')
                ->chart($lecturerGrowth)
                ->color('success'),

            Stat::make('Guru Besar', (string) Lecturer::published()->where('jabatan_fungsional', 'Guru Besar')->count())
                ->description('Jabatan fungsional tertinggi')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->chart(array_map(fn (int $value): int => (int) round($value / 4), $lecturerGrowth))
                ->color('warning'),

            Stat::make('Publikasi', (string) Publication::query()->count())
                ->description('Total publikasi tercatat')
                ->descriptionIcon('heroicon-m-book-open')
                ->chart($publicationGrowth)
                ->color('info'),

            Stat::make('Penelitian', (string) Research::query()->count())
                ->description('Total penelitian tercatat')
                ->descriptionIcon('heroicon-m-beaker')
                ->chart($researchGrowth)
                ->color('primary'),
        ];
    }
}
