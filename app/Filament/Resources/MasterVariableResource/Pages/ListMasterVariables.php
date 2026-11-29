<?php

namespace App\Filament\Resources\MasterVariableResource\Pages;

use App\Filament\Resources\MasterVariableResource;
use App\Services\MasterVariableSyncService;
use Filament\Actions;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ListRecords;

class ListMasterVariables extends ListRecords
{
    protected static string $resource = MasterVariableResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('sync_all_from_templates')
                ->label('مزامنة واستيراد كافة الخيارات من النماذج')
                ->icon('heroicon-o-arrow-path')
                ->color('info')
                ->requiresConfirmation()
                ->modalHeading('استيراد وتحديث كافة المتغيرات')
                ->modalDescription('سيقوم النظام بقراءة كافة الخيارات المعرفة في نماذج الاستمارات الثمانية ودمجها تلقائياً في هذا القاموس.')
                ->action(function () {
                    $count = MasterVariableSyncService::seedFromExistingFields();
                    Notification::make()
                        ->title('تمت المزامنة بنجاح')
                        ->body("تم استيراد وتحديث {$count} قيمة معتمدة في قاموس المتغيرات.")
                        ->success()
                        ->send();
                }),
            Actions\CreateAction::make()
                ->label('إضافة متغير معتمد جديد'),
        ];
    }
}
