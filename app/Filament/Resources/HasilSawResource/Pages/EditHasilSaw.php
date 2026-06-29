<?php

namespace App\Filament\Resources\HasilSawResource\Pages;

use App\Filament\Resources\HasilSawResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditHasilSaw extends EditRecord
{
    protected static string $resource = HasilSawResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
