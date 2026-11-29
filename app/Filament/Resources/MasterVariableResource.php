<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MasterVariableResource\Pages;
use App\Models\FormTemplate;
use App\Models\FormTemplateField;
use App\Models\MasterVariable;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class MasterVariableResource extends Resource
{
    protected static ?string $model = MasterVariable::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-squares-plus';
    protected static string | \UnitEnum | null $navigationGroup = 'إدارة الغوص والخطط';

    protected static ?string $modelLabel = 'متغير وقيم معتمدة';
    protected static ?string $pluralModelLabel = 'قاموس المتغيرات والخيارات (Master Variables)';
    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('بيانات المتغير البرمجي الموحد (Master Variable Definition)')
                    ->description('يمثل هذا المتغير المفتاح الموحد (مثل course_no أو supervisor) وتتشارك جميع النماذج خياراته تلقائياً')
                    ->schema([
                        Forms\Components\TextInput::make('variable_key')
                            ->label('مفتاح المتغير البرمجي (variable_key)')
                            ->helperText('مثل: course_no, site_location, supervisor, task, dive_depth ... يتم ربط هذا المتغير تلقائياً مع كافة النماذج.')
                            ->required()
                            ->unique(ignoreRecord: true),
                        Forms\Components\TextInput::make('name_ar')
                            ->label('اسم المتغير بالعربية')
                            ->placeholder('أرقام الدورات (Course Numbers)')
                            ->required(),
                        Forms\Components\TextInput::make('name_en')
                            ->label('اسم المتغير بالإنجليزية')
                            ->placeholder('Course Numbers')
                            ->required(),
                        Forms\Components\TextInput::make('section')
                            ->label('القسم المقترح للنموذج')
                            ->placeholder('بيانات الدورة والموقع'),
                        Forms\Components\Toggle::make('is_active')
                            ->label('مفعل للظهور للمدربين')
                            ->default(true),
                    ])
                    ->columns(2),

                Section::make('القيم والخيارات المعتمدة للمدربين (Curated Values & Options)')
                    ->description('أضف هنا القيم التي يختار منها المدرب في هذا الحقل (مثل أرقام الدورات، أو أسماء المواقع، أو المشرفين). ستظهر مباشرة في شريط البحث للمدرب.')
                    ->schema([
                        Forms\Components\Repeater::make('options')
                            ->relationship('options')
                            ->label('قائمة القيم والخيارات المعتمدة')
                            ->schema([
                                Forms\Components\TextInput::make('value')
                                    ->label('القيمة (Value)')
                                    ->required()
                                    ->columnSpan(2),
                                Forms\Components\TextInput::make('label_ar')
                                    ->label('النص الظاهر بالعربية')
                                    ->required()
                                    ->columnSpan(2),
                                Forms\Components\TextInput::make('label_en')
                                    ->label('النص الظاهر بالإنجليزية')
                                    ->columnSpan(2),
                                Forms\Components\TextInput::make('sort_order')
                                    ->label('الترتيب')
                                    ->numeric()
                                    ->default(0)
                                    ->columnSpan(1),
                                Forms\Components\Toggle::make('is_active')
                                    ->label('مفعل')
                                    ->default(true)
                                    ->columnSpan(1),
                            ])
                            ->columns(8)
                            ->defaultItems(1)
                            ->addActionLabel('إضافة قيمة / خيار جديد لهذا المتغير')
                            ->reorderable('sort_order')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('variable_key')
                    ->label('المفتاح البرمجي (Master Key)')
                    ->badge()
                    ->color('primary')
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        return $query->where('variable_key', 'like', "%{$search}%")
                            ->orWhere('name_ar', 'like', "%{$search}%")
                            ->orWhere('name_en', 'like', "%{$search}%")
                            ->orWhere('section', 'like', "%{$search}%")
                            ->orWhereHas('options', function (Builder $q) use ($search) {
                                $q->where('value', 'like', "%{$search}%")
                                  ->orWhere('label_ar', 'like', "%{$search}%")
                                  ->orWhere('label_en', 'like', "%{$search}%");
                            })
                            ->orWhereHas('templateFields.template', function (Builder $q) use ($search) {
                                $q->where('name_ar', 'like', "%{$search}%")
                                  ->orWhere('name_en', 'like', "%{$search}%")
                                  ->orWhere('slug', 'like', "%{$search}%");
                            });
                    })
                    ->sortable()
                    ->copyable()
                    ->copyMessage('تم نسخ المفتاح'),
                Tables\Columns\TextColumn::make('name_ar')
                    ->label('اسم المتغير بالعربية')
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        return $query->where('name_ar', 'like', "%{$search}%")
                            ->orWhere('variable_key', 'like', "%{$search}%")
                            ->orWhereHas('options', fn ($q) => $q->where('value', 'like', "%{$search}%")->orWhere('label_ar', 'like', "%{$search}%"))
                            ->orWhereHas('templateFields.template', fn ($q) => $q->where('name_ar', 'like', "%{$search}%")->orWhere('name_en', 'like', "%{$search}%"));
                    })
                    ->sortable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('name_en')
                    ->label('الاسم بالإنجليزية')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('templates')
                    ->label('النماذج المرتبطة (Forms)')
                    ->badge()
                    ->color('info')
                    ->getStateUsing(function (MasterVariable $record) {
                        return FormTemplate::whereHas('fields', fn ($q) => $q->where('field_key', $record->variable_key))
                            ->pluck('name_ar')
                            ->toArray();
                    })
                    ->separator(', ')
                    ->wrap(),
                Tables\Columns\TextColumn::make('sample_values')
                    ->label('القيم المعتمدة (Values)')
                    ->tooltip(fn (MasterVariable $record): string => $record->options->pluck('value')->join(', '))
                    ->getStateUsing(fn (MasterVariable $record): string => $record->options->take(3)->pluck('value')->join(' • ') . ($record->options->count() > 3 ? ' ...' : ''))
                    ->limit(45),
                Tables\Columns\TextColumn::make('options_count')
                    ->label('عدد القيم')
                    ->counts('options')
                    ->badge()
                    ->color('success')
                    ->sortable(),
                Tables\Columns\TextColumn::make('section')
                    ->label('القسم')
                    ->badge()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('الحالة')
                    ->boolean(),
            ])
            ->defaultSort('variable_key', 'asc')
            ->filters([
                Tables\Filters\SelectFilter::make('form_template')
                    ->label('تصفية حسب النموذج / الاستمارة')
                    ->options(fn () => FormTemplate::where('is_active', true)->orderBy('sort_order')->pluck('name_ar', 'id'))
                    ->query(function (Builder $query, array $data): Builder {
                        if (empty($data['value'])) {
                            return $query;
                        }
                        $templateId = (int) $data['value'];
                        $fieldKeys = FormTemplateField::where('form_template_id', $templateId)->pluck('field_key');
                        return $query->whereIn('variable_key', $fieldKeys);
                    }),
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('حالة التفعيل'),
            ])
            ->actions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListMasterVariables::route('/'),
            'create' => Pages\CreateMasterVariable::route('/create'),
            'edit' => Pages\EditMasterVariable::route('/{record}/edit'),
        ];
    }
}
