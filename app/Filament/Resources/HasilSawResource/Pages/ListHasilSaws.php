<?php

namespace App\Filament\Resources\HasilSawResource\Pages;

use App\Filament\Resources\HasilSawResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListHasilSaws extends ListRecords
{
    protected static string $resource = HasilSawResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
