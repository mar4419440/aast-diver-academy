<?php

namespace App\Filament\Resources\DivePlanResource\Pages;

use App\Filament\Resources\DivePlanResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDivePlan extends EditRecord
{
    protected static string $resource = DivePlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('open_interactive')
                ->label('فتح في المحرر التفاعلي (مع معاينة PDF)')
                ->icon('heroicon-o-pencil-square')
                ->color('primary')
                ->url(fn ($record): string => route('plans.edit', $record))
                ->openUrlInNewTab(),
            Actions\Action::make('preview_pdf')
                ->label('معاينة PDF في نافذة جديدة')
                ->icon('heroicon-o-eye')
                ->color('info')
                ->url(fn ($record): string => route('plans.export', ['divePlan' => $record->id, 'view' => 1]))
                ->openUrlInNewTab(),
            Actions\DeleteAction::make(),
            Actions\ForceDeleteAction::make(),
            Actions\RestoreAction::make(),
        ];
    }
}
