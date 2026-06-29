<?php

namespace App\Filament\Resources\PenerimaBantuanResource\Pages;

use App\Filament\Resources\PenerimaBantuanResource;
use Filament\Resources\Pages\CreateRecord;

class CreatePenerimaBantuan extends CreateRecord
{
    protected static string $resource = PenerimaBantuanResource::class;
        protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
