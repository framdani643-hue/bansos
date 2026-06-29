<?php

namespace App\Filament\Resources\KriteriaResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class SubKriteriaRelationManager extends RelationManager
{
    protected static string $relationship = 'subKriteria';
    protected static ?string $title = 'Sub Kriteria';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('label')
                ->label('Label')
                ->required(),

            Forms\Components\TextInput::make('nilai')
                ->label('Nilai')
                ->numeric()
                ->minValue(1)
                ->maxValue(5)
                ->required(),
        ])->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('label')->label('Label'),
            Tables\Columns\TextColumn::make('nilai')->label('Nilai')->sortable(),
        ])
        ->headerActions([Tables\Actions\CreateAction::make()])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ]);
    }
}
