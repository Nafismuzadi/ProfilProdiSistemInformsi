<?php

namespace App\Filament\Widgets;

use App\Models\Publication;
use Filament\Widgets\BarChartWidget;

class PublicationsChart extends BarChartWidget
{
    protected static ?int $sort = 2;

    /**
     * @var int | string | array<string, int | string | null>
     */
    protected int|string|array $columnSpan = [
        'default' => 'full',
        'lg' => 1,
    ];

    protected ?string $maxHeight = '220px';

    public function getHeading(): ?string
    {
        return 'Publikasi per Tahun';
    }

    public function getDescription(): ?string
    {
        return 'Jumlah publikasi dosen dalam 5 tahun terakhir.';
    }

    protected function getData(): array
    {
        $rows = Publication::query()
            ->whereNotNull('tahun')
            ->where('tahun', '>=', now()->year - 5)
            ->selectRaw('tahun, count(*) as total')
            ->groupBy('tahun')
            ->orderBy('tahun')
            ->pluck('total', 'tahun');

        return [
            'datasets' => [
                [
                    'label' => 'Publikasi',
                    'data' => $rows->values()->all(),
                    'backgroundColor' => '#00BFA5',
                    'borderColor' => '#0F766E',
                    'borderWidth' => 2,
                    'borderRadius' => 0,
                    'maxBarThickness' => 42,
                ],
            ],
            'labels' => $rows->keys()->map(fn ($year): string => (string) $year)->all(),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'plugins' => [
                'legend' => ['display' => false],
            ],
            'scales' => [
                'x' => [
                    'grid' => ['display' => false],
                    'ticks' => ['color' => '#94A3B8'],
                ],
                'y' => [
                    'beginAtZero' => true,
                    'ticks' => ['precision' => 0, 'color' => '#94A3B8'],
                    'grid' => ['color' => 'rgba(148, 163, 184, 0.18)'],
                ],
            ],
        ];
    }
}
