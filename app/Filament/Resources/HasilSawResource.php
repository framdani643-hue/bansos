<?php

namespace App\Filament\Resources;

use App\Filament\Resources\HasilSawResource\Pages;
use App\Models\HasilSaw;
use App\Services\SawService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;


class HasilSawResource extends Resource
{
    protected static ?string $model = HasilSaw::class;
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    protected static ?string $navigationLabel = 'Hasil Ranking SAW';
    protected static ?string $navigationGroup = 'Proses SPK';
    protected static ?int $navigationSort = 2;

    public static function canViewAny(): bool
    {
        return in_array(Auth::user()->role, ['admin', 'petugas']);
    }

    public static function canCreate(): bool { return false; }
    public static function canEdit($record): bool { return false; }

    public static function form(Form $form): Form
    {
        return $form->schema([]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('ranking')
                    ->label('Ranking')
                    ->sortable()
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('masyarakat.nama_lengkap')
                    ->label('Nama')
                    ->searchable(),

                Tables\Columns\TextColumn::make('masyarakat.nik')
                    ->label('NIK'),

                Tables\Columns\TextColumn::make('nilai_akhir')
                    ->label('Nilai Akhir')
                    ->formatStateUsing(fn ($state) => number_format($state, 4))
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('status_layak')
                    ->label('Status')
                    ->formatStateUsing(fn ($state) => $state ? 'Layak' : 'Tidak Layak')
                    ->colors([
                        'success' => true,
                        'danger'  => false,
                    ]),

                Tables\Columns\TextColumn::make('periode')
                    ->label('Periode'),
            ])
            ->defaultSort('ranking')
            ->filters([
                Tables\Filters\SelectFilter::make('periode')
                    ->options(fn () => HasilSaw::distinct()->pluck('periode', 'periode')),

                Tables\Filters\TernaryFilter::make('status_layak')
                    ->label('Kelayakan')
                    ->trueLabel('Layak')
                    ->falseLabel('Tidak Layak'),
            ])
            ->headerActions([
                Tables\Actions\Action::make('hitung_saw')
                    ->label('Hitung Ranking SAW')
                    ->icon('heroicon-o-calculator')
                    ->color('success')
                    ->visible(fn () => Auth::user()->role === 'admin')
                    ->form([
                        Forms\Components\TextInput::make('periode')
                            ->label('Periode (contoh: 2025-01)')
                            ->required()
                            ->default(now()->format('Y-m')),
                    ])
                    ->action(function (array $data) {
                        app(SawService::class)->hitung($data['periode']);
                        Notification::make()
                            ->title('Ranking SAW berhasil dihitung!')
                            ->success()
                            ->send();
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListHasilSaws::route('/'),
        ];
    }
}
