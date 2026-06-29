<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ItemBantuanResource\Pages;
use App\Models\ItemBantuan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;


class ItemBantuanResource extends Resource
{
    protected static ?string $model = ItemBantuan::class;
    protected static ?string $navigationIcon = 'heroicon-o-cube';
    protected static ?string $navigationLabel = 'Master Item Bantuan';
    protected static ?string $navigationGroup = 'Bantuan';
    protected static ?int $navigationSort = 2;

    public static function canViewAny(): bool
    {
        return Auth::user()->role === 'admin';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('nama_item')
                ->label('Nama Item')
                ->required(),

            Forms\Components\TextInput::make('satuan')
                ->label('Satuan')
                ->placeholder('kg / liter / pcs')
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
                Tables\Columns\TextColumn::make('nama_item')
                    ->label('Nama Item')
                    ->searchable(),

                Tables\Columns\TextColumn::make('satuan')
                    ->label('Satuan'),

                Tables\Columns\TextColumn::make('keterangan')
                    ->label('Keterangan')
                    ->limit(50),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListItemBantuans::route('/'),
            'create' => Pages\CreateItemBantuan::route('/create'),
            'edit'   => Pages\EditItemBantuan::route('/{record}/edit'),
        ];
    }
}
