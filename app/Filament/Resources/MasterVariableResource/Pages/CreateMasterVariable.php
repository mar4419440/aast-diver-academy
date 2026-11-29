<?php

namespace App\Filament\Resources\MasterVariableResource\Pages;

use App\Filament\Resources\MasterVariableResource;
use App\Services\MasterVariableSyncService;
use Filament\Resources\Pages\CreateRecord;

class CreateMasterVariable extends CreateRecord
{
    protected static string $resource = MasterVariableResource::class;

    protected function afterCreate(): void
    {
        MasterVariableSyncService::syncVariableToTemplateFields($this->record);
    }
}
