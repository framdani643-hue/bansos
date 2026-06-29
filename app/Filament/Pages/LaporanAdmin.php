<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class LaporanAdmin extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'Laporan Admin';
    protected static ?string $navigationGroup = 'Laporan';
    protected static ?int $navigationSort = 10;

    protected static string $view = 'filament.pages.laporan-admin';

    protected static ?string $title = 'Laporan Admin';

    public array $state = [
        'tanggal_mulai' => null,
        'tanggal_sampai' => null,
        'periode' => null,
    ];

    public function mount(): void
    {
        $this->state = [
            'tanggal_mulai' => now()->subMonth()->toDateString(),
            'tanggal_sampai' => now()->toDateString(),
            'periode' => now()->format('Y-m'),
        ];
    }
}

