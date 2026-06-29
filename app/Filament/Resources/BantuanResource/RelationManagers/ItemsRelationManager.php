<?php

namespace App\Filament\Resources\BantuanResource\RelationManagers;

use App\Models\BantuanItem;
use App\Models\ItemBantuan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class ItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'bantuanItems';

    protected static ?string $recordTitleAttribute = 'item_bantuan_id';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('item_bantuan_id')
                ->label('Pilih Item')
                ->options(ItemBantuan::pluck('nama_item', 'id'))
                ->searchable()
                ->required(),

            Forms\Components\TextInput::make('jumlah')
                ->label('Jumlah')
                ->numeric()
                ->required(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('itemBantuan.nama_item')
                    ->label('Item'),

                Tables\Columns\TextColumn::make('itemBantuan.satuan')
                    ->label('Satuan'),

                Tables\Columns\TextColumn::make('jumlah')
                    ->label('Jumlah'),
            ])
            ->headerActions([
                Tables\Actions\CreateAction::make(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }
}