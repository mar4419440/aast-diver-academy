<?php

namespace App\Filament\Resources\FormTemplateResource\RelationManagers;

use App\Models\FieldOption;
use App\Models\FormTemplateField;
use App\Services\TemplateFieldCatalogueService;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class FieldsRelationManager extends RelationManager
{
    protected static string $relationship = 'fields';

    protected static ?string $title = 'حقول الاستمارة وإحداثيات PDF';

    protected static ?string $modelLabel = 'حقل';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                // 1. Predefined Preset Selector (Admin doesn't need to memorize keys or coordinates)
                Section::make('اختيار سريع من كتالوج الحقول المعايرة مسبقاً (Predefined Field Preset)')
                    ->description('اختر الحقل المطلوب من القائمة ليتم تلقائياً تعبئة المفتاح البرمجي، العناوين، الإحداثيات الدقيقة بالمليمتر، والخيارات المعيارية.')
                    ->schema([
                        Forms\Components\Select::make('preset_field')
                            ->label('قائمة الحقول المتاحة لهذا النموذج (Available Fields)')
                            ->options(function (RelationManager $livewire): array {
                                $slug = $livewire->getOwnerRecord()?->slug ?? '2-dive-plan';
                                return TemplateFieldCatalogueService::getPresetOptionsForTemplate($slug);
                            })
                            ->searchable()
                            ->reactive()
                            ->dehydrated(false) // Do not save preset_field itself to database column
                            ->afterStateUpdated(function (?string $state, Set $set, RelationManager $livewire): void {
                                if (! $state) {
                                    return;
                                }

                                if ($state === '__custom__') {
                                    $set('field_key', '');
                                    $set('label_ar', '');
                                    $set('label_en', '');
                                    $set('type', 'text');
                                    $set('section', 'بيانات عامة');
                                    $set('x', 50);
                                    $set('y', 50);
                                    $set('width', 80);
                                    $set('height', 5);
                                    return;
                                }

                                $slug = $livewire->getOwnerRecord()?->slug ?? '2-dive-plan';
                                $def = TemplateFieldCatalogueService::getFieldDefinition($slug, $state);

                                if ($def) {
                                    $set('field_key', $state);
                                    $set('label_ar', $def['label_ar'] ?? '');
                                    $set('label_en', $def['label_en'] ?? '');
                                    $set('type', $def['type'] ?? 'text');
                                    $set('section', $def['section'] ?? '');
                                    $set('page', $def['page'] ?? 1);
                                    $set('x', $def['x'] ?? 0);
                                    $set('y', $def['y'] ?? 0);
                                    $set('width', $def['width'] ?? 80);
                                    $set('height', $def['height'] ?? 5);
                                    $set('is_diver_name', $def['is_diver_name'] ?? false);

                                    if (! empty($def['options'])) {
                                        $set('options', $def['options']);
                                    }
                                }
                            }),
                    ]),

                // 2. Interactive Visual PDF Coordinate Inspector with Millimeter Rulers
                Section::make('معاينة الإحداثيات المباشرة على ورقة PDF (Visual Coordinate Inspector with X & Y Axes)')
                    ->description('انقر مباشرة بالماوس على النموذج لتعيين إحداثيات X و Y بالمليمتر، أو عدل القيم أدناه لتشاهد موقع الحقل يتحرك في الوقت الفعلي.')
                    ->schema([
                        Forms\Components\ViewField::make('pdf_inspector')
                            ->view('filament.components.pdf-coordinate-inspector')
                            ->columnSpanFull(),
                    ])
                    ->collapsible(),

                // 3. Field Identity & Classification
                Grid::make(3)
                    ->schema([
                        Forms\Components\TextInput::make('field_key')
                            ->label('مفتاح الحقل البرمجي (field_key)')
                            ->helperText('يتم تعبئته تلقائياً عند اختيار الحقل المعاير أعلاه')
                            ->required(),
                        Forms\Components\TextInput::make('label_ar')
                            ->label('عنوان الحقل بالعربية')
                            ->required(),
                        Forms\Components\TextInput::make('label_en')
                            ->label('عنوان الحقل بالإنجليزية')
                            ->required(),
                        Forms\Components\Select::make('type')
                            ->label('نوع الإدخال')
                            ->options([
                                'text' => 'نص حر (Text)',
                                'number' => 'رقم (Number)',
                                'checkbox' => 'مربع اختيار (Checkbox)',
                                'select' => 'قائمة اختيارات مقيدة للمدربين (Select / Curated Options)',
                                'date' => 'تاريخ / تقويم (Date / Calendar Picker)',
                            ])
                            ->required()
                            ->reactive(),
                        Forms\Components\TextInput::make('section')
                            ->label('القسم التابع له (للعرض المتجاوب على الموبايل)')
                            ->placeholder('بيانات الغطسة'),
                        Forms\Components\Toggle::make('is_diver_name')
                            ->label('يمثل اسم الغواص (للبحث والفلترة السريعة)')
                            ->default(false),
                    ]),

                // 4. Coordinates on PDF
                Section::make('إحداثيات التوقيع على ملف PDF (بالمليمتر)')
                    ->description('تتطابق تلقائياً مع نظام الورقة A4 (عرض 210mm × ارتفاع 297mm)')
                    ->schema([
                        Forms\Components\TextInput::make('page')
                            ->label('رقم الصفحة')
                            ->numeric()
                            ->default(1)
                            ->required()
                            ->reactive(),
                        Forms\Components\TextInput::make('x')
                            ->label('إحداثي X (الأفقي mm)')
                            ->numeric()
                            ->default(0)
                            ->required()
                            ->reactive(),
                        Forms\Components\TextInput::make('y')
                            ->label('إحداثي Y (الرأسي mm)')
                            ->numeric()
                            ->default(0)
                            ->required()
                            ->reactive(),
                        Forms\Components\TextInput::make('width')
                            ->label('العرض (Width mm)')
                            ->numeric()
                            ->default(80)
                            ->required()
                            ->reactive(),
                        Forms\Components\TextInput::make('height')
                            ->label('الارتفاع (Height mm)')
                            ->numeric()
                            ->default(5)
                            ->required()
                            ->reactive(),
                    ])->columns(5),

                // 5. Admin Curated Options
                Section::make('الخيارات المقيدة للمدربين (Admin-Curated Field Options)')
                    ->description('في حال اختيار النوع "Select"، يدخل المشرف هنا الخيارات الإلزامية التي يختار منها المدرب ولا يمكنه تجاوزها أو كتابة نص حر.')
                    ->visible(fn (Get $get): bool => $get('type') === 'select')
                    ->schema([
                        Forms\Components\Repeater::make('options')
                            ->relationship('options')
                            ->schema([
                                Forms\Components\TextInput::make('value')
                                    ->label('القيمة المخزنة (Value)')
                                    ->required(),
                                Forms\Components\TextInput::make('label_ar')
                                    ->label('النص الظاهر بالعربية')
                                    ->required(),
                                Forms\Components\TextInput::make('label_en')
                                    ->label('النص الظاهر بالإنجليزية')
                                    ->required(),
                            ])
                            ->columns(3)
                            ->defaultItems(1),
                    ]),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('label_ar')
            ->columns([
                Tables\Columns\TextColumn::make('sort_order')
                    ->label('الترتيب')
                    ->sortable(),
                Tables\Columns\TextColumn::make('label_ar')
                    ->label('العنوان (عربي)')
                    ->searchable(),
                Tables\Columns\TextColumn::make('field_key')
                    ->label('المفتاح البرمجي')
                    ->badge(),
                Tables\Columns\TextColumn::make('type')
                    ->label('النوع')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'select' => 'success',
                        'checkbox' => 'warning',
                        'number' => 'info',
                        'date' => 'info',
                        default => 'gray',
                    }),
                Tables\Columns\TextColumn::make('page')
                    ->label('الصفحة'),
                Tables\Columns\TextColumn::make('x')
                    ->label('X (mm)'),
                Tables\Columns\TextColumn::make('y')
                    ->label('Y (mm)'),
                Tables\Columns\TextColumn::make('width')
                    ->label('W (mm)'),
                Tables\Columns\TextColumn::make('height')
                    ->label('H (mm)'),
                Tables\Columns\IconColumn::make('is_diver_name')
                    ->label('اسم الغواص؟')
                    ->boolean(),
                Tables\Columns\TextColumn::make('options_count')
                    ->label('خيارات مقيدة')
                    ->counts('options'),
            ])
            ->defaultSort('sort_order', 'asc')
            ->headerActions([
                Actions\CreateAction::make(),
            ])
            ->actions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make(),
            ]);
    }
}
