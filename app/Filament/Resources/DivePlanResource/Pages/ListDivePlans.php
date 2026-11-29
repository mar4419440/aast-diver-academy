<?php

namespace App\Filament\Resources\DivePlanResource\Pages;

use App\Filament\Resources\DivePlanResource;
use App\Models\FormTemplate;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Pages\ListRecords;

class ListDivePlans extends ListRecords
{
    protected static string $resource = DivePlanResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\Action::make('create_interactive')
                ->label('إنشاء استمارة تفاعلية (مع معاينة PDF)')
                ->icon('heroicon-o-plus-circle')
                ->color('primary')
                ->modalHeading('اختيار نموذج الاستمارة / خطة الغوص')
                ->modalDescription('يرجى تحديد النموذج المطلوب تعبئته قبل الانتقال إلى المحرر التفاعلي لمعاينة الـ PDF والتوقيع.')
                ->modalSubmitActionLabel('متابعة إلى المحرر التفاعلي')
                ->modalIcon('heroicon-o-document-text')
                ->form([
                    Forms\Components\Select::make('template_id')
                        ->label('نموذج الاستمارة / الخطة')
                        ->options(fn () => FormTemplate::where('is_active', true)->orderBy('sort_order')->pluck('name_ar', 'id'))
                        ->default(fn () => FormTemplate::where('is_active', true)->orderBy('sort_order')->value('id'))
                        ->searchable()
                        ->required(),
                ])
                ->action(function (array $data) {
                    return redirect()->route('plans.create', ['template_id' => $data['template_id']]);
                }),
            Actions\CreateAction::make()->label('إنشاء استمارة سريعة'),
        ];
    }
}
