<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MasyarakatResource\Pages;
use App\Models\Masyarakat;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;


class MasyarakatResource extends Resource
{
    protected static ?string $model = Masyarakat::class;
    protected static ?string $navigationIcon = 'heroicon-o-user-group';
    protected static ?string $navigationLabel = 'Data Masyarakat';
    protected static ?string $navigationGroup = 'Master Data';
    protected static ?int $navigationSort = 2;

    public static function canViewAny(): bool
    {
        return in_array(Auth::user()->role, ['admin', 'petugas']);
    }

    public static function canCreate(): bool
    {
        return Auth::user()->role === 'admin';
    }

    public static function canEdit($record): bool
    {
        return Auth::user()->role === 'admin';
    }

    public static function canDelete($record): bool
    {
        return Auth::user()->role === 'admin';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Data Pribadi')->schema([
                Forms\Components\Hidden::make('user_id')
                ->default(Auth::id()),
                Forms\Components\TextInput::make('nik')
                    ->label('NIK')
                    ->required()
                    ->unique(ignoreRecord: true)
                    ->length(16),

                Forms\Components\TextInput::make('nama_lengkap')
                    ->label('Nama Lengkap')
                    ->required(),

                Forms\Components\TextInput::make('tempat_lahir')
                    ->label('Tempat Lahir')
                    ->required(),

                Forms\Components\DatePicker::make('tanggal_lahir')
                    ->label('Tanggal Lahir')
                    ->required(),

                Forms\Components\Select::make('jenis_kelamin')
                    ->label('Jenis Kelamin')
                    ->options(['L' => 'Laki-laki', 'P' => 'Perempuan'])
                    ->required(),

                Forms\Components\Select::make('status_pernikahan')
                    ->label('Status Pernikahan')
                    ->options([
                        'belum_kawin' => 'Belum Kawin',
                        'kawin'       => 'Kawin',
                        'cerai_hidup' => 'Cerai Hidup',
                        'cerai_mati'  => 'Cerai Mati',
                    ])
                    ->required(),

                Forms\Components\TextInput::make('no_hp')
                    ->label('No HP')
                    ->tel()
                    ->required(),
            ])->columns(2),

            Forms\Components\Section::make('Alamat')->schema([
                Forms\Components\Textarea::make('alamat')
                    ->label('Alamat Lengkap')
                    ->required()
                    ->columnSpanFull(),

                Forms\Components\TextInput::make('rt')->label('RT')->required(),
                Forms\Components\TextInput::make('rw')->label('RW')->required(),
                Forms\Components\TextInput::make('kelurahan')->label('Kelurahan')->required(),
                Forms\Components\TextInput::make('kecamatan')->label('Kecamatan')->required(),
            ])->columns(2),

            Forms\Components\Section::make('Data Ekonomi')->schema([
                Forms\Components\TextInput::make('profesi')
                    ->label('Profesi')
                    ->required(),

                Forms\Components\TextInput::make('pendapatan')
                    ->label('Pendapatan (Rp)')
                    ->numeric()
                    ->prefix('Rp')
                    ->required(),

                Forms\Components\TextInput::make('jumlah_tanggungan')
                    ->label('Jumlah Tanggungan')
                    ->numeric()
                    ->required(),

                Forms\Components\Select::make('status_rumah')
                    ->label('Status Rumah')
                    ->options([
                        'milik_sendiri' => 'Milik Sendiri',
                        'sewa'          => 'Sewa',
                        'menumpang'     => 'Menumpang',
                        'rumah_dinas'   => 'Rumah Dinas',
                    ])
                    ->required(),
            ])->columns(2),

            Forms\Components\Section::make('Dokumen')->schema([
                Forms\Components\FileUpload::make('foto_ktp')
                    ->label('Foto KTP')
                    ->image()
                    ->directory('ktp')
                    ->visibility('public'),

            Forms\Components\DatePicker::make('updated_at')
                    ->required(),
            Forms\Components\DatePicker::make('created_at')
                    ->required(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nik')
                    ->label('NIK')
                    ->searchable(),

                Tables\Columns\TextColumn::make('nama_lengkap')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),

                Tables\Columns\TextColumn::make('kecamatan')
                    ->label('Kecamatan')
                    ->searchable(),

                Tables\Columns\TextColumn::make('no_hp')
                    ->label('No HP'),

                Tables\Columns\TextColumn::make('pendapatan')
                    ->label('Pendapatan')
                    ->money('IDR')
                    ->sortable(),

                Tables\Columns\TextColumn::make('jumlah_tanggungan')
                    ->label('Tanggungan')
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('status_rumah')
                    ->label('Status Rumah')
                    ->badge(),


            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status_rumah')
                    ->options([
                        'milik_sendiri' => 'Milik Sendiri',
                        'sewa'          => 'Sewa',
                        'menumpang'     => 'Menumpang',
                        'rumah_dinas'   => 'Rumah Dinas',
                    ]),

                Tables\Filters\SelectFilter::make('kecamatan')
                    ->label('Kecamatan')
                    ->options(fn () => Masyarakat::distinct()->pluck('kecamatan', 'kecamatan')),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListMasyarakats::route('/'),
            'create' => Pages\CreateMasyarakat::route('/create'),
            'edit'   => Pages\EditMasyarakat::route('/{record}/edit'),
            'view'   => Pages\ViewMasyarakat::route('/{record}'),
        ];
    }
}
