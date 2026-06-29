<?php

namespace App\Filament\Resources\DistribusiResource\Pages;

use App\Filament\Resources\DistribusiResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDistribusi extends CreateRecord
{
    protected static string $resource = DistribusiResource::class;

    /**
     * After the record is created, update the status of the recipient to 'disalurkan'.
     * This prevents them from being verified again for the same aid package.
     */
    protected function afterCreate(): void
    {
        $distribusi = $this->getRecord();

        $distribusi->penerimaBantuan?->update(['status' => 'disalurkan']);
    }
        protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
