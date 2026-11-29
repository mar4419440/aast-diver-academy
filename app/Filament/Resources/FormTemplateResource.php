<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FormTemplateResource\Pages;
use App\Filament\Resources\FormTemplateResource\RelationManagers\FieldsRelationManager;
use App\Models\FormTemplate;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class FormTemplateResource extends Resource
{
    protected static ?string $model = FormTemplate::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-document-duplicate';
    protected static string | \UnitEnum | null $navigationGroup = 'إعدادات النماذج والخيارات';

    protected static ?string $modelLabel = 'نموذج استمارة';

    protected static ?string $pluralModelLabel = 'نماذج الاستمارات (8 نماذج)';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('معلومات النموذج')
                    ->schema([
                        Forms\Components\TextInput::make('name_ar')
                            ->label('الاسم بالعربية')
                            ->required(),
                        Forms\Components\TextInput::make('name_en')
                            ->label('الاسم بالإنجليزية')
                            ->required(),
                        Forms\Components\TextInput::make('slug')
                            ->label('المعرف الفريد (Slug)')
                            ->required()
                            ->unique(ignoreRecord: true),
                        Forms\Components\TextInput::make('original_pdf_path')
                            ->label('مسار ملف PDF الأصلي في التخزين')
                            ->placeholder('pdf_templates/2-Dive Plan-1.pdf'),
                        Forms\Components\TextInput::make('sort_order')
                            ->label('الترتيب')
                            ->numeric()
                            ->default(0),
                        Forms\Components\Toggle::make('is_active')
                            ->label('مفعل للعمل')
                            ->default(true),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('sort_order')
                    ->label('الترتيب')
                    ->sortable(),
                Tables\Columns\TextColumn::make('name_ar')
                    ->label('الاسم بالعربية')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('name_en')
                    ->label('الاسم بالإنجليزية')
                    ->searchable(),
                Tables\Columns\TextColumn::make('slug')
                    ->label('Slug')
                    ->badge(),
                Tables\Columns\TextColumn::make('fields_count')
                    ->label('عدد الحقول')
                    ->counts('fields'),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('الحالة')
                    ->boolean(),
            ])
            ->defaultSort('sort_order', 'asc')
            ->actions([
                Actions\Action::make('create_plan_interactive')
                    ->label('إنشاء استمارة تفاعلية')
                    ->icon('heroicon-o-plus-circle')
                    ->color('success')
                    ->url(fn (FormTemplate $record): string => route('plans.create', ['template_id' => $record->id]))
                    ->openUrlInNewTab(),
                Actions\EditAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            FieldsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFormTemplates::route('/'),
            'create' => Pages\CreateFormTemplate::route('/create'),
            'edit' => Pages\EditFormTemplate::route('/{record}/edit'),
        ];
    }
}
