<?php

namespace App\Filament\Resources\PenilaianResource\RelationManagers;

use App\Models\Kriteria;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class DetailPenilaianRelationManager extends RelationManager
{
    protected static string $relationship = 'detail';
    protected static ?string $title = 'Detail Nilai Kriteria';

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('kriteria_id')
                ->label('Kriteria')
                ->options(Kriteria::pluck('nama_kriteria', 'id'))
                ->required(),

            Forms\Components\TextInput::make('nilai')
                ->label('Nilai (1-5)')
                ->numeric()
                ->minValue(1)
                ->maxValue(5)
                ->required(),
        ])->columns(2);
    }

    public function table(Table $table): Table
    {
        return $table->columns([
            Tables\Columns\TextColumn::make('kriteria.kode')->label('Kode'),
            Tables\Columns\TextColumn::make('kriteria.nama_kriteria')->label('Kriteria'),
            Tables\Columns\TextColumn::make('nilai')->label('Nilai'),
        ])
        ->headerActions([Tables\Actions\CreateAction::make()])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ]);
    }
}
