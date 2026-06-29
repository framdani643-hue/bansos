<?php

namespace App\Filament\Resources\ItemBantuanResource\Pages;

use App\Filament\Resources\ItemBantuanResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListItemBantuans extends ListRecords
{
    protected static string $resource = ItemBantuanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
