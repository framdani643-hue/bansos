<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PenerimaBantuanResource\Pages;
use App\Models\PenerimaBantuan;
use App\Models\HasilSaw;
use App\Models\Bantuan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;


class PenerimaBantuanResource extends Resource
{
    protected static ?string $model = PenerimaBantuan::class;
    protected static ?string $navigationIcon = 'heroicon-o-check-badge';
    protected static ?string $navigationLabel = 'Penetapan Penerima';
    protected static ?string $navigationGroup = 'Bantuan';
    protected static ?int $navigationSort = 3;

    public static function canViewAny(): bool
    {
        return Auth::user()->role === 'admin';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('hasil_saw_id')
                ->label('Penerima (dari Ranking SAW)')
                ->options(
                    HasilSaw::with('masyarakat')
                        ->where('status_layak', true)
                        ->orderBy('ranking')
                        ->get()
                        ->mapWithKeys(fn ($h) => [
                            $h->id => "#{$h->ranking} - {$h->masyarakat->nama_lengkap} (nilai: {$h->nilai_akhir})"
                        ])
                )
                ->searchable()
                ->required(),

            Forms\Components\Select::make('bantuan_id')
                ->label('Paket Bantuan')
                ->options(Bantuan::pluck('nama_bantuan', 'id'))
                ->required(),

            Forms\Components\DatePicker::make('tanggal_tetap')
                ->label('Tanggal Penetapan')
                ->default(now())
                ->required(),

            Forms\Components\Select::make('status')
                ->label('Status')
                ->options([
                    'menunggu'  => 'Menunggu',
                    'disetujui' => 'Disetujui',
                    'disalurkan'=> 'Disalurkan',
                ])
                ->default('menunggu')
                ->required(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('hasilSaw.ranking')
                    ->label('Ranking')
                    ->alignCenter()
                    ->sortable(),

                Tables\Columns\TextColumn::make('hasilSaw.masyarakat.nama_lengkap')
                    ->label('Nama Penerima')
                    ->searchable(),

                Tables\Columns\TextColumn::make('bantuan.nama_bantuan')
                    ->label('Paket Bantuan'),

                Tables\Columns\TextColumn::make('bantuan.periode')
                    ->label('Periode'),

                Tables\Columns\TextColumn::make('verifikasi_token')
                    ->label('Kode Verifikasi')
                    ->copyable()
                    ->toggleable(isToggledHiddenByDefault: true)
                    ->searchable(),

                Tables\Columns\TextColumn::make('tanggal_tetap')
                    ->label('Tgl Penetapan')
                    ->date('d M Y'),

                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'menunggu',
                        'success' => 'disetujui',
                        'primary' => 'disalurkan',
                    ]),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'menunggu'   => 'Menunggu',
                        'disetujui'  => 'Disetujui',
                        'disalurkan' => 'Disalurkan',
                    ]),

                Tables\Filters\SelectFilter::make('bantuan_id')
                    ->label('Paket Bantuan')
                    ->relationship('bantuan', 'nama_bantuan'),
            ])
            ->actions([
                Tables\Actions\Action::make('setujui')
                    ->label('Setujui')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->visible(fn ($record) => $record->status === 'menunggu')
                    ->action(function (PenerimaBantuan $record) {
                        $token = Str::upper(Str::random(8));
                        $record->update([
                            'status' => 'disetujui',
                            'verifikasi_token' => $token,
                        ]);

                        // Notifikasi untuk admin yang melakukan aksi
                        Notification::make()->title('Penerima disetujui')->body("{$record->hasilSaw->masyarakat->nama_lengkap} telah disetujui.")->success()->send();

                        // Notifikasi untuk masyarakat yang bersangkutan
                        if ($recipient = $record->hasilSaw?->masyarakat?->user) {
                            Notification::make()
                                ->title('Anda Ditetapkan Sebagai Penerima Bantuan')
                                ->body("Selamat! Anda telah disetujui untuk menerima paket bantuan. Kode verifikasi Anda: {$token}")
                                ->success()->sendToDatabase($recipient);
                        }
                    }),

                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListPenerimaBantuans::route('/'),
            'create' => Pages\CreatePenerimaBantuan::route('/create'),
            'edit'   => Pages\EditPenerimaBantuan::route('/{record}/edit'),
        ];
    }
}
