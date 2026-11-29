<?php

namespace App\Filament\Resources\MasterVariableResource\Pages;

use App\Filament\Resources\MasterVariableResource;
use App\Services\MasterVariableSyncService;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditMasterVariable extends EditRecord
{
    protected static string $resource = MasterVariableResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }

    protected function afterSave(): void
    {
        MasterVariableSyncService::syncVariableToTemplateFields($this->record);
    }
}
