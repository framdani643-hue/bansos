<?php

namespace App\Filament\Widgets;

use App\Models\HasilSaw;
use App\Models\Masyarakat;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Flowframe\Trend\Trend;

class MasyarakatStatsOverview extends BaseWidget
{
    protected function getStats(): array
    {
        // Mengambil tren pendaftaran masyarakat untuk 15 hari terakhir
        $masyarakatTrend = Trend::model(Masyarakat::class)
            ->between(
                start: now()->subDays(14),
                end: now(),
            )
            ->perDay()
            ->count();

        return [
            Stat::make('Total Masyarakat', Masyarakat::count())
                ->description('Jumlah total masyarakat terdaftar')
                ->descriptionIcon('heroicon-o-users')
                ->chart($masyarakatTrend->map(fn ($value) => $value->aggregate)->all())
                ->color('success'),
            Stat::make('Peringkat Dihasilkan', HasilSaw::where('periode', date('Y'))->count())
                ->description('Total peringkat pada periode ini')
                ->descriptionIcon('heroicon-o-table-cells')
                ->color('info'),
        ];
    }
}
