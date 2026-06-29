<?php

namespace App\Filament\Resources;

use App\Filament\Resources\KriteriaResource\Pages;
use App\Filament\Resources\KriteriaResource\RelationManagers\SubKriteriaRelationManager;
use App\Models\Kriteria;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;


class KriteriaResource extends Resource
{
    protected static ?string $model = Kriteria::class;
    protected static ?string $slug = 'kriteria'; // ← tambah ini

    protected static ?string $navigationIcon = 'heroicon-o-adjustments-horizontal';

    protected static ?string $navigationLabel = 'Kriteria SAW';
    protected static ?string $navigationGroup = 'Pengaturan SPK';
    protected static ?int $navigationSort = 1;

    public static function canViewAny(): bool
    {
        return Auth::user()->role === 'admin';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\TextInput::make('kode')
                ->label('Kode Kriteria')
                ->required()
                ->unique(ignoreRecord: true)
                ->placeholder('C1'),

            Forms\Components\TextInput::make('nama_kriteria')
                ->label('Nama Kriteria')
                ->required(),

            Forms\Components\Select::make('atribut')
                ->label('Atribut')
                ->options([
                    'benefit' => 'Benefit (semakin besar semakin baik)',
                    'cost'    => 'Cost (semakin kecil semakin baik)',
                ])
                ->required(),

            Forms\Components\TextInput::make('bobot')
                ->label('Bobot (%)')
                ->numeric()
                ->minValue(1)
                ->maxValue(100)
                ->suffix('%')
                ->required(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('kode')
                    ->label('Kode')
                    ->sortable(),

                Tables\Columns\TextColumn::make('nama_kriteria')
                    ->label('Nama Kriteria')
                    ->searchable(),

                Tables\Columns\BadgeColumn::make('atribut')
                    ->label('Atribut')
                    ->colors([
                        'success' => 'benefit',
                        'danger'  => 'cost',
                    ]),

                Tables\Columns\TextColumn::make('bobot')
                    ->label('Bobot')
                    ->suffix('%')
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            SubKriteriaRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListKriteria::route('/'),
            'create' => Pages\CreateKriteria::route('/create'),
        ];
    }
}
