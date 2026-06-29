<?php

namespace App\Filament\Widgets;

use App\Models\HasilSaw;
use Filament\Tables\Columns\TextColumn;
use Filament\Widgets\TableWidget as BaseTableWidget;
use Illuminate\Database\Eloquent\Builder;

class HasilTerbaikWidget extends BaseTableWidget
{
    protected static ?string $heading = 'Top 5 Penerima Bantuan';

    protected int | string | array $columnSpan = 'full';

    protected static ?int $sort = 2;

    protected function getTableQuery(): Builder
    {
        return HasilSaw::query()
            ->with('masyarakat')
            ->orderBy('ranking')
            ->limit(5);
    }

    protected function isTablePaginationEnabled(): bool
    {
        return false;
    }

    protected function getTableColumns(): array
    {
        return [
            TextColumn::make('ranking')
                ->label('Ranking')
                ->formatStateUsing(fn ($state): string => (string) $state)
                ->badge()
                ->color(fn ($state): string => match ((int) $state) {
                    1 => 'warning',
                    2 => 'gray',
                    3 => 'orange',
                    default => 'primary',
                }),

            TextColumn::make('masyarakat.nama_lengkap')
                ->label('Nama')
                ->searchable()
                ->sortable(),

            TextColumn::make('masyarakat.nik')
                ->label('NIK')
                ->searchable()
                ->toggleable(),

            TextColumn::make('nilai_akhir')
                ->label('Nilai SAW')
                ->formatStateUsing(fn ($state): string => number_format((float) $state, 4))
                ->sortable(),

            TextColumn::make('status_layak')
                ->label('Status')
                ->formatStateUsing(fn ($state): string => $state ? 'Layak' : 'Tidak Layak')
                ->badge()
                ->color(fn ($state): string => $state ? 'success' : 'danger'),
        ];
    }
}
