<?php

namespace App\Filament\Resources\MasyarakatResource\Pages;

use App\Filament\Resources\MasyarakatResource;
use Filament\Resources\Pages\CreateRecord;

class CreateMasyarakat extends CreateRecord
{
    protected static string $resource = MasyarakatResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
