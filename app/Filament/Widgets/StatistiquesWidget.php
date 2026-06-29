<?php

namespace App\Filament\Widgets;

use App\Models\Masyarakat;
use App\Models\Penilaian;
use App\Models\HasilSaw;
use App\Models\Bantuan;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatistiquesWidget extends StatsOverviewWidget
{

    protected function getStats(): array
    {
        $totalMasyarakat = Masyarakat::count();
        $totalPenilaian = Penilaian::where('status', 'selesai')->count();
        $totalLayak = HasilSaw::where('status_layak', true)->count();
        $totalBantuan = Bantuan::count();

        return [
            Stat::make('Total Masyarakat', number_format($totalMasyarakat))
                ->description('Terdaftar dalam sistem')
                ->descriptionIcon('heroicon-m-users')
                ->color('primary'),

            Stat::make('Penilaian Selesai', number_format($totalPenilaian))
                ->description('Survey telah dilakukan')
                ->descriptionIcon('heroicon-m-clipboard-document-check')
                ->color('success'),

            Stat::make('Penerima Bantuan', number_format($totalLayak))
                ->description('Status layak terima')
                ->descriptionIcon('heroicon-m-gift')
                ->color('warning'),

            Stat::make('Program Bantuan', number_format($totalBantuan))
                ->description('Bantuan tersedia')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('purple'),
        ];
    }
}