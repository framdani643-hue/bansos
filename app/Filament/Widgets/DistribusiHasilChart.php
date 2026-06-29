<?php

namespace App\Filament\Widgets;

use App\Models\HasilSaw;
use Filament\Widgets\ChartWidget;

class DistribusiHasilChart extends ChartWidget
{
    protected static ?string $heading = 'Distribusi Hasil Peringkat';

    protected static ?int $sort = 3;

    protected static ?string $pollingInterval = null;

    protected function getData(): array
    {
        $results = HasilSaw::where('periode', date('Y'))->get();

        if ($results->isEmpty()) {
            return [
                'datasets' => [],
                'labels' => [],
            ];
        }

        $distribution = [
            'Sangat Baik' => 0, // >= 0.75
            'Baik' => 0,        // >= 0.5
            'Cukup' => 0,       // >= 0.25
            'Kurang' => 0,      // < 0.25
        ];

        foreach ($results as $result) {
            $score = $result->nilai_akhir;
            if ($score >= 0.75) {
                $distribution['Sangat Baik']++;
            } elseif ($score >= 0.5) {
                $distribution['Baik']++;
            } elseif ($score >= 0.25) {
                $distribution['Cukup']++;
            } else {
                $distribution['Kurang']++;
            }
        }

        return [
            'datasets' => [
                [
                    'label' => 'Distribusi Hasil',
                    'data' => array_values($distribution),
                    'backgroundColor' => ['#16a34a', '#2563eb', '#f97316', '#dc2626'],
                ],
            ],
            'labels' => array_keys($distribution),
        ];
    }

    protected function getType(): string
    {
        return 'pie';
    }
}
