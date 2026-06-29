<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BantuanResource\Pages;
use App\Models\Bantuan;
use App\Filament\Resources\BantuanResource\RelationManagers\ItemsRelationManager;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;


class BantuanResource extends Resource
{
    protected static ?string $model = Bantuan::class;
    protected static ?string $navigationIcon = 'heroicon-o-gift';
    protected static ?string $navigationLabel = 'Paket Bantuan';
    protected static ?string $navigationGroup = 'Bantuan';
    protected static ?int $navigationSort = 1;

    public static function canViewAny(): bool
    {
        return Auth::user()->role === 'admin';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('nama_bantuan')
                ->label('Nama Bantuan')
                ->required(),

            Forms\Components\TextInput::make('periode')
                ->label('Periode')
                ->placeholder('2025-01')
                ->required(),

            Forms\Components\TextInput::make('kuota')
                ->label('Kuota Penerima')
                ->numeric()
                ->required(),

            Forms\Components\Textarea::make('keterangan')
                ->label('Keterangan')
                ->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_bantuan')
                    ->label('Nama Bantuan')
                    ->searchable(),

                Tables\Columns\TextColumn::make('periode')
                    ->label('Periode'),

                Tables\Columns\TextColumn::make('kuota')
                    ->label('Kuota')
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('items_count')
                    ->label('Jumlah Item')
                    ->counts('items')
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            ItemsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListBantuans::route('/'),
            'create' => Pages\CreateBantuan::route('/create'),
            'edit'   => Pages\EditBantuan::route('/{record}/edit'),
        ];
    }
}