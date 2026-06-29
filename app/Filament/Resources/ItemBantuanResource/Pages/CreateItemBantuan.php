<?php

namespace App\Filament\Resources\ItemBantuanResource\Pages;

use App\Filament\Resources\ItemBantuanResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateItemBantuan extends CreateRecord
{
    protected static string $resource = ItemBantuanResource::class;
        protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
