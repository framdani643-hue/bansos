<?php

namespace App\Filament\Resources\HasilSawResource\Pages;

use App\Filament\Resources\HasilSawResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateHasilSaw extends CreateRecord
{
    protected static string $resource = HasilSawResource::class;
        protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
