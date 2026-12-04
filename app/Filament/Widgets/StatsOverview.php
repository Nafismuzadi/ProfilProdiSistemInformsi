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
    protected function getColumns(): int|array|null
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

        $lecturerQuery = Lecturer::published()
            ->selectRaw('COUNT(*) as total')
            ->selectRaw('COUNT(CASE WHEN jabatan_fungsional = ? THEN 1 END) as professor_total', ['Guru Besar']);

        foreach ($years as $year) {
            $lecturerQuery->selectRaw(
                "COUNT(CASE WHEN tanggal_bergabung <= ? THEN 1 END) as lecturer_growth_{$year}",
                ["{$year}-12-31"],
            );
        }

        $lecturerStats = $lecturerQuery->firstOrFail();

        $publicationQuery = Publication::query()->selectRaw('COUNT(*) as total');

        foreach ($years as $year) {
            $publicationQuery->selectRaw(
                "COUNT(CASE WHEN tahun <= ? THEN 1 END) as publication_growth_{$year}",
                [$year],
            );
        }

        $publicationStats = $publicationQuery->firstOrFail();

        $researchQuery = Research::query()->selectRaw('COUNT(*) as total');

        foreach ($years as $year) {
            $researchQuery->selectRaw(
                "COUNT(CASE WHEN tahun <= ? THEN 1 END) as research_growth_{$year}",
                [$year],
            );
        }

        $researchStats = $researchQuery->firstOrFail();

        $lecturerGrowth = array_map(
            fn (int $year): int => (int) $lecturerStats->getAttribute("lecturer_growth_{$year}"),
            $years,
        );

        $publicationGrowth = array_map(
            fn (int $year): int => (int) $publicationStats->getAttribute("publication_growth_{$year}"),
            $years,
        );

        $researchGrowth = array_map(
            fn (int $year): int => (int) $researchStats->getAttribute("research_growth_{$year}"),
            $years,
        );

        return [
            Stat::make('Total Dosen', (string) $lecturerStats->getAttribute('total'))
                ->description('Dosen aktif di situs publik')
                ->descriptionIcon('heroicon-m-users')
                ->chart($lecturerGrowth)
                ->color('success'),

            Stat::make('Guru Besar', (string) $lecturerStats->getAttribute('professor_total'))
                ->description('Jabatan fungsional tertinggi')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->chart(array_map(fn (int $value): int => (int) round($value / 4), $lecturerGrowth))
                ->color('warning'),

            Stat::make('Publikasi', (string) $publicationStats->getAttribute('total'))
                ->description('Total publikasi tercatat')
                ->descriptionIcon('heroicon-m-book-open')
                ->chart($publicationGrowth)
                ->color('info'),

            Stat::make('Penelitian', (string) $researchStats->getAttribute('total'))
                ->description('Total penelitian tercatat')
                ->descriptionIcon('heroicon-m-beaker')
                ->chart($researchGrowth)
                ->color('primary'),
        ];
    }
}
