<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BookResource\Pages;
use App\Models\Book;
use App\Models\BookRole;
use Filament\Actions;
use Filament\Forms;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables;
use Filament\Tables\Table;

class BookResource extends Resource
{
    protected static ?string $model = Book::class;

    protected static string | \BackedEnum | null $navigationIcon = 'heroicon-o-book-open';
    protected static string | \UnitEnum | null $navigationGroup = 'المكتبة الرقمية والمراجع';

    protected static ?string $modelLabel = 'كتاب / مرجع';

    protected static ?string $pluralModelLabel = 'مكتبة المراجع والكتب';

    public static function form(Schema $schema): Schema
    {
        return $schema
            ->schema([
                Section::make('معلومات الكتاب والمطالعة')
                    ->schema([
                        Forms\Components\TextInput::make('title_ar')
                            ->label('عنوان الكتاب بالعربية')
                            ->required(),
                        Forms\Components\TextInput::make('title_en')
                            ->label('عنوان الكتاب بالإنجليزية')
                            ->required(),
                        Forms\Components\TextInput::make('file_path')
                            ->label('مسار الملف في التخزين')
                            ->placeholder('books/commercial_diving_manual.pdf')
                            ->required(),
                        Forms\Components\CheckboxList::make('assigned_roles')
                            ->label('الأدوار المصرح لها بالقراءة')
                            ->options([
                                'diver' => 'غواص (Diver)',
                                'training_diver' => 'غواص متدرب (Training Diver)',
                                'instructor' => 'مدرب (Instructor)',
                            ])
                            ->afterStateHydrated(function (Forms\Components\CheckboxList $component, ?Book $record) {
                                if ($record) {
                                    $component->state($record->roles()->pluck('role_name')->toArray());
                                }
                            })
                            ->saveRelationshipsUsing(function (Book $record, array $state) {
                                $record->roles()->delete();
                                foreach ($state as $roleName) {
                                    BookRole::create([
                                        'book_id' => $record->id,
                                        'role_name' => $roleName,
                                    ]);
                                }
                            }),
                        Forms\Components\Toggle::make('allow_download')
                            ->label('السماح بتحميل ملف PDF للغواصين')
                            ->default(false),
                        Forms\Components\Toggle::make('is_published')
                            ->label('منشور ومتاح للقراءة')
                            ->default(true),
                    ])->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title_ar')
                    ->label('العنوان (عربي)')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),
                Tables\Columns\TextColumn::make('title_en')
                    ->label('العنوان (English)')
                    ->searchable(),
                Tables\Columns\TextColumn::make('roles.role_name')
                    ->label('الأدوار المصرح لها')
                    ->badge(),
                Tables\Columns\IconColumn::make('allow_download')
                    ->label('سماح بالتحميل')
                    ->boolean(),
                Tables\Columns\IconColumn::make('is_published')
                    ->label('منشور')
                    ->boolean(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('تاريخ الإضافة')
                    ->date()
                    ->sortable(),
            ])
            ->actions([
                Actions\EditAction::make(),
                Actions\DeleteAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBooks::route('/'),
            'create' => Pages\CreateBook::route('/create'),
            'edit' => Pages\EditBook::route('/{record}/edit'),
        ];
    }
}
