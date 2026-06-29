<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DistribusiResource\Pages;
use App\Models\Distribusi;
use App\Models\PenerimaBantuan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Notifications\Notification;
use Filament\Infolists\Components\Entry;
use Filament\Infolists\Infolist;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class DistribusiResource extends Resource
{
    protected static ?string $model = Distribusi::class;
    protected static ?string $navigationIcon = 'heroicon-o-truck';
    protected static ?string $navigationLabel = 'Distribusi Bantuan';
    protected static ?string $navigationGroup = 'Bantuan';
    protected static ?int $navigationSort = 4;

    public static function canViewAny(): bool
    {
        return in_array(Auth::user()->role, ['admin', 'petugas']);
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Verifikasi Penerima')
                ->description('Masukkan kode verifikasi penerima secara manual.')
                ->schema([
                Forms\Components\TextInput::make('verifikasi_token')
                    ->label('Kode Verifikasi (Token)')
                    ->autofocus()
                    ->required()
                    ->live()
                    ->dehydrated(false) // Jangan simpan field ini ke database
                    ->visibleOn('create')
                    ->afterStateUpdated(function ($state, Forms\Set $set) {
                        // Bersihkan data sebelumnya
                        $set('penerima_bantuan_id', null);
                        $set('detail_penerima', null);
                        $set('detail_bantuan', null);
                        $set('detail_items', null);

                        if (blank($state)) {
                            return;
                        }

                        $penerima = PenerimaBantuan::where('verifikasi_token', $state)
                            ->where('status', 'disetujui') // Hanya cari yang statusnya disetujui
                            ->with('hasilSaw.masyarakat', 'bantuan.items')
                            ->first();

                        if (!$penerima) {
                            Notification::make()
                                ->title('Kode tidak valid')
                                ->body('Kode verifikasi tidak ditemukan atau bantuan sudah disalurkan.')
                                ->danger()
                                ->send();
                            return;
                        }

                        // Jika ditemukan, isi field-field lainnya
                        $set('penerima_bantuan_id', $penerima->id);
                        $items = $penerima->bantuan->items->map(fn ($i) => "• {$i->nama_item}: {$i->pivot->jumlah} {$i->satuan}")->implode("\n");
                        $set('detail_items', $items);
                        $set('detail_penerima', $penerima->hasilSaw->masyarakat->nama_lengkap);
                        $set('detail_bantuan', $penerima->bantuan->nama_bantuan . ' (' . $penerima->bantuan->periode . ')');

                        Notification::make()
                            ->title('Penerima Ditemukan')
                            ->body($penerima->hasilSaw->masyarakat->nama_lengkap)
                            ->success()
                            ->send();
                    }),

                Forms\Components\Hidden::make('penerima_bantuan_id')->required(),

                Forms\Components\TextInput::make('detail_penerima')
                    ->label('Penerima')
                    ->disabled()
                    ->dehydrated(false)
                    ->afterStateHydrated(fn (Forms\Components\TextInput $component, ?Distribusi $record) => $component->state($record?->penerimaBantuan?->hasilSaw?->masyarakat?->nama_lengkap))
                    ->visible(fn ($livewire, Forms\Get $get) => $livewire->getRecord() || filled($get('penerima_bantuan_id'))),

                Forms\Components\TextInput::make('detail_bantuan')
                    ->label('Paket Bantuan')
                    ->disabled()
                    ->dehydrated(false)
                    ->afterStateHydrated(function (Forms\Components\TextInput $component, ?Distribusi $record) {
                        if ($bantuan = $record?->penerimaBantuan?->bantuan) {
                            $component->state("{$bantuan->nama_bantuan} ({$bantuan->periode})");
                        }
                    })
                    ->visible(fn ($livewire, Forms\Get $get) => $livewire->getRecord() || filled($get('penerima_bantuan_id'))),

                Forms\Components\Textarea::make('detail_items')
                    ->label('Isi Paket')
                    ->disabled()
                    ->dehydrated(false)
                    ->afterStateHydrated(function (Forms\Components\Textarea $component, ?Distribusi $record) {
                        $items = $record?->penerimaBantuan?->bantuan?->items;
                        if ($items?->isNotEmpty()) {
                            $component->state($items->map(fn ($i) => "• {$i->nama_item}: {$i->pivot->jumlah} {$i->satuan}")->implode("\n"));
                        }
                    })
                    ->visible(fn ($livewire, Forms\Get $get) => $livewire->getRecord() || filled($get('penerima_bantuan_id')))
                    ->rows(3),
            ])->columns(1),
            Forms\Components\Section::make('Data Distribusi')
                ->visible(fn (Forms\Get $get) => filled($get('penerima_bantuan_id'))) // Tampilkan jika penerima sudah terverifikasi
                ->schema([
                Forms\Components\Hidden::make('petugas_id')
                    ->default(Auth::id()),
                Forms\Components\DatePicker::make('tanggal_distribusi')
                    ->label('Tanggal Distribusi')
                    ->required()
                    ->default(now()),
                Forms\Components\Textarea::make('catatan')
                    ->label('Catatan')
                    ->columnSpanFull(),
            ])->columns(2),
            Forms\Components\Section::make('Bukti')
                ->visible(fn (Forms\Get $get) => filled($get('penerima_bantuan_id'))) // Tampilkan jika penerima sudah terverifikasi
                ->schema([
                Forms\Components\FileUpload::make('bukti_foto')
                    ->label('Foto Bukti Distribusi')
                    ->image()
                    ->nullable()
                    ->directory('distribusi')
                    ->visibility('public'),
            ]),
        ]);
    }

    public static function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Entry::make('penerimaBantuan.hasilSaw.masyarakat.nama_lengkap')
                    ->label('Penerima'),
                Entry::make('penerimaBantuan.bantuan.nama_bantuan')
                    ->label('Paket'),
                Entry::make('penerimaBantuan.bantuan.items')
                    ->label('Isi Paket')
                    ->getStateUsing(function ($record) {
                        $items = $record->penerimaBantuan?->bantuan?->items;
                        return $items?->map(
                            fn ($i) => "{$i->nama_item}: {$i->pivot->jumlah} {$i->satuan}"
                        )->implode(', ') ?? '-';
                    }),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('penerimaBantuan.hasilSaw.masyarakat.nama_lengkap')
                    ->label('Nama Penerima')
                    ->searchable(),

                Tables\Columns\TextColumn::make('penerimaBantuan.bantuan.nama_bantuan')
                    ->label('Paket Bantuan'),

                Tables\Columns\TextColumn::make('petugas.name')
                    ->label('Petugas'),

                Tables\Columns\TextColumn::make('tanggal_distribusi')
                    ->label('Tgl Distribusi')
                    ->date('d M Y')
                    ->sortable(),

                Tables\Columns\ImageColumn::make('bukti_foto')
                    ->label('Bukti')
                    ->circular(),

                Tables\Columns\TextColumn::make('catatan')
                    ->label('Catatan')
                    ->limit(40),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('petugas_id')
                    ->label('Petugas')
                    ->relationship('petugas', 'name'),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListDistribusis::route('/'),
            'create' => Pages\CreateDistribusi::route('/create'),
            'edit'   => Pages\EditDistribusi::route('/{record}/edit'),
            'view'   => Pages\ViewDistribusi::route('/{record}'),
        ];
    }
}
