<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PenilaianResource\Pages;
use App\Filament\Resources\PenilaianResource\RelationManagers\DetailPenilaianRelationManager;
use App\Models\Penilaian;
use App\Models\Masyarakat;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;


class PenilaianResource extends Resource
{
    protected static ?string $model = Penilaian::class;
    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static ?string $navigationLabel = 'Penilaian Survey';
    protected static ?string $navigationGroup = 'Proses SPK';
    protected static ?int $navigationSort = 1;

    public static function canViewAny(): bool
    {
        return in_array(Auth::user()->role, ['admin', 'petugas']);
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Data Survey')->schema([
                Forms\Components\Select::make('masyarakat_id')
                    ->label('Masyarakat')
                    ->options(Masyarakat::pluck('nama_lengkap', 'id'))
                    ->searchable()
                    ->required(),

                Forms\Components\Hidden::make('petugas_id')
                    ->default(Auth::id()),

                Forms\Components\DatePicker::make('tanggal_survey')
                    ->label('Tanggal Survey')
                    ->required()
                    ->default(now()),

                Forms\Components\Select::make('status')
                    ->label('Status')
                    ->options([
                        'draft'   => 'Draft',
                        'selesai' => 'Selesai',
                    ])
                    ->default('draft')
                    ->required(),

                Forms\Components\Textarea::make('catatan')
                    ->label('Catatan')
                    ->columnSpanFull(),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('masyarakat.nama_lengkap')
                    ->label('Masyarakat')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('petugas.name')
                    ->label('Petugas')
                    ->searchable(),

                Tables\Columns\TextColumn::make('tanggal_survey')
                    ->label('Tanggal Survey')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'draft',
                        'success' => 'selesai',
                    ]),

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'draft'   => 'Draft',
                        'selesai' => 'Selesai',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            DetailPenilaianRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPenilaians::route('/'),
            'create' => Pages\CreatePenilaian::route('/create'),
            'edit'   => Pages\EditPenilaian::route('/{record}/edit'),
        ];
    }
}
