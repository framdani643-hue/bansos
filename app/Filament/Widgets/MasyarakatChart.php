<?php

namespace App\Filament\Widgets;

use App\Models\Masyarakat;
use Filament\Widgets\ChartWidget;
use Flowframe\Trend\Trend;
use Flowframe\Trend\TrendValue;

class MasyarakatChart extends ChartWidget
{
    protected static ?string $heading = 'Pendaftaran Masyarakat Baru';

    protected static ?int $sort = 2; // Urutan widget di dashboard

    protected function getData(): array
    {
        $data = Trend::model(Masyarakat::class)
            ->between(
                start: now()->subYear(),
                end: now(),
            )
            ->perMonth()
            ->count();

        return [
            'datasets' => [
                [
                    'label' => 'Masyarakat Baru',
                    'data' => $data->map(fn (TrendValue $value) => $value->aggregate),
                ],
            ],
            'labels' => $data->map(fn (TrendValue $value) => $value->date),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
