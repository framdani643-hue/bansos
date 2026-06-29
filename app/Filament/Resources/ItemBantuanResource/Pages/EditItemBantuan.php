<?php

namespace App\Filament\Resources\ItemBantuanResource\Pages;

use App\Filament\Resources\ItemBantuanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditItemBantuan extends EditRecord
{
    protected static string $resource = ItemBantuanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
