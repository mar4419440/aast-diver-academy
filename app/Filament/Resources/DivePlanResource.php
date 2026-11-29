<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DivePlanResource\Pages;
use App\Models\DivePlan;
use App\Models\FormTemplate;
use App\Models\User;
use Filament\Actions;
use Filament\Forms;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class DivePlanResource extends Resource
{
    protected static ?string $model = DivePlan::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-clipboard-document-list';
    protected static string | \UnitEnum | null $navigationGroup = 'إدارة الغوص والخطط';

    protected static ?string $modelLabel = 'خطة غوص / استمارة';

    protected static ?string $pluralModelLabel = 'سجلات وخطط الغوص';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('البيانات الأساسية')
                    ->schema([
                        Forms\Components\TextInput::make('sku')
                            ->label('رمز الاستمارة (SKU)')
                            ->disabled()
                            ->dehydrated(false)
                            ->placeholder('سيتم إنشاؤه تلقائياً (مثال: DP-1001)'),
                        Forms\Components\Select::make('instructor_id')
                            ->label('المدرب المسئول')
                            ->options(User::role('instructor')->pluck('name', 'id'))
                            ->searchable()
                            ->required(),
                        Forms\Components\Select::make('form_template_id')
                            ->label('نموذج الاستمارة')
                            ->options(FormTemplate::where('is_active', true)->pluck('name_ar', 'id'))
                            ->searchable()
                            ->required(),
                        Forms\Components\TextInput::make('diver_name')
                            ->label('اسم الغواص / المتدرب')
                            ->required(),
                        Forms\Components\Select::make('status')
                            ->label('حالة الاستمارة')
                            ->options([
                                'draft' => 'مسودة (Draft)',
                                'completed' => 'مكتمل ومعتمد (Completed)',
                            ])
                            ->default('draft')
                            ->required(),
                    ])->columns(2),

                Section::make('معاينة ورقة PDF التفاعلية المدمجة')
                    ->description('تتيح للمدير فحص الشكل النهائي وتوزيع البيانات على النموذج الأصلي مباشرة')
                    ->schema([
                        Forms\Components\ViewField::make('pdf_preview')
                            ->view('filament.components.plan-pdf-preview')
                            ->columnSpanFull(),
                    ])
                    ->collapsible(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('sku')
                    ->label('SKU')
                    ->badge()
                    ->color('primary')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->copyMessage('تم نسخ رمز الاستمارة'),
                Tables\Columns\TextColumn::make('formTemplate.name_ar')
                    ->label('النموذج')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('diver_name')
                    ->label('اسم الغواص')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('instructor.name')
                    ->label('المدرب المنشئ')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('status')
                    ->label('الحالة')
                    ->badge()
                    ->colors([
                        'warning' => 'draft',
                        'success' => 'completed',
                    ])
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'draft' => 'مسودة',
                        'completed' => 'مكتمل',
                        default => $state,
                    }),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإنشاء')
                    ->dateTime('Y-m-d H:i')
                    ->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('form_template_id')
                    ->label('تصفية حسب النموذج')
                    ->options(FormTemplate::pluck('name_ar', 'id')),
                SelectFilter::make('instructor_id')
                    ->label('تصفية حسب المدرب')
                    ->options(User::role('instructor')->pluck('name', 'id')),
                SelectFilter::make('status')
                    ->label('تصفية حسب الحالة')
                    ->options([
                        'draft' => 'مسودة',
                        'completed' => 'مكتمل',
                    ]),
                Filter::make('created_at')
                    ->form([
                        Forms\Components\DatePicker::make('created_from')->label('من تاريخ'),
                        Forms\Components\DatePicker::make('created_until')->label('إلى تاريخ'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['created_from'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '>=', $date),
                            )
                            ->when(
                                $data['created_until'],
                                fn (Builder $query, $date): Builder => $query->whereDate('created_at', '<=', $date),
                            );
                    }),
                Tables\Filters\TrashedFilter::make()->label('السجلات المحذوفة'),
            ])
            ->actions([
                Actions\Action::make('interactive_editor')
                    ->label('المحرر التفاعلي')
                    ->tooltip('تعديل الحقول مع معاينة PDF المباشرة تماماً كشاشة المدرب')
                    ->icon('heroicon-o-pencil-square')
                    ->color('primary')
                    ->url(fn (DivePlan $record): string => route('plans.edit', $record))
                    ->openUrlInNewTab(),
                Actions\Action::make('preview_pdf')
                    ->label('معاينة PDF')
                    ->tooltip('فتح ملف PDF المولد في تبويب جديد')
                    ->icon('heroicon-o-eye')
                    ->color('info')
                    ->url(fn (DivePlan $record): string => route('plans.export', ['divePlan' => $record->id, 'view' => 1]))
                    ->openUrlInNewTab(),
                Actions\Action::make('export_pdf')
                    ->label('تحميل PDF')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->url(fn (DivePlan $record): string => route('plans.export', $record))
                    ->openUrlInNewTab(),
                Actions\EditAction::make(),
                Actions\DeleteAction::make(),
                Actions\RestoreAction::make(),
                Actions\ForceDeleteAction::make(),
            ])
            ->bulkActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
                    Actions\RestoreBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDivePlans::route('/'),
            'create' => Pages\CreateDivePlan::route('/create'),
            'edit' => Pages\EditDivePlan::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->withoutGlobalScopes([
                SoftDeletingScope::class,
                \App\Models\Scopes\InstructorDivePlanScope::class,
            ]);
    }
}
