<?php

namespace App\Filament\Widgets;

use App\Models\Lecturer;
use Filament\Widgets\DoughnutChartWidget;

class LecturerCompositionChart extends DoughnutChartWidget
{
    protected static ?int $sort = 3;

    /**
     * @var int | string | array<string, int | string | null>
     */
    protected int|string|array $columnSpan = [
        'default' => 'full',
        'lg' => 1,
    ];

    protected ?string $maxHeight = '260px';

    public function getHeading(): ?string
    {
        return 'Komposisi Jabatan Fungsional';
    }

    public function getDescription(): ?string
    {
        return 'Distribusi dosen berdasarkan jabatan fungsional.';
    }

    protected function getData(): array
    {
        $rows = Lecturer::published()
            ->whereNotNull('jabatan_fungsional')
            ->selectRaw('jabatan_fungsional, count(*) as total')
            ->groupBy('jabatan_fungsional')
            ->orderByDesc('total')
            ->pluck('total', 'jabatan_fungsional');

        $colors = [
            '#00BFA5',
            '#FFB300',
            '#22D3EE',
            '#94A3B8',
            '#F472B6',
        ];

        return [
            'datasets' => [
                [
                    'data' => $rows->values()->all(),
                    'backgroundColor' => array_slice($colors, 0, $rows->count()),
                    'borderColor' => '#1D2939',
                    'borderWidth' => 2,
                    'hoverOffset' => 4,
                ],
            ],
            'labels' => $rows->keys()->all(),
        ];
    }

    protected function getOptions(): array
    {
        return [
            'cutout' => '62%',
            'plugins' => [
                'legend' => [
                    'position' => 'bottom',
                    'labels' => [
                        'usePointStyle' => true,
                        'pointStyle' => 'rect',
                        'boxWidth' => 10,
                        'padding' => 14,
                        'color' => '#94A3B8',
                    ],
                ],
            ],
        ];
    }
}
