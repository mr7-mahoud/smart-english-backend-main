<?php

namespace App\Filament\Resources;

use App\Filament\Resources\LessonResource\Pages;
use App\Filament\Resources\LessonResource\RelationManagers;
use App\Models\Lesson;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;


class LessonResource extends Resource
{
    protected static ?string $model = Lesson::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

  public static function form(Form $form): Form
{
    return $form
        ->schema([
            Forms\Components\Select::make('level_id')
                ->relationship('level', 'name') // ربط بجدول المستويات وعرض الاسم
                ->required()
                ->label('المستوى'),
            Forms\Components\TextInput::make('title')
                ->required()
                ->maxLength(255)
                ->label('عنوان الدرس'),
            Forms\Components\Select::make('type')
                ->options([
                    'vocabulary' => 'مفردات',
                    'grammar' => 'قواعد',
                    'reading' => 'قراءة',
                    'listening' => 'استماع',
                ])
                ->required()
                ->label('نوع الدرس'),
            Forms\Components\Textarea::make('content')
                ->required()
                ->columnSpanFull()
                ->label('محتوى الدرس'),
            Forms\Components\TextInput::make('order_index')
                ->numeric()
                ->default(0)
                ->label('ترتيب الدرس'),
            Forms\Components\Toggle::make('is_active')
                ->default(true)
                ->label('نشط؟'),
        ]);
}

public static function table(Table $table): Table
{
    return $table
        ->columns([
            Tables\Columns\TextColumn::make('level.name')
                ->sortable()
                ->label('المستوى'),
            Tables\Columns\TextColumn::make('title')
                ->searchable()
                ->label('العنوان'),
            Tables\Columns\TextColumn::make('type')
                ->badge() // عرض النوع كشارة ملونة
                ->color(fn (string $state): string => match ($state) {
                    'vocabulary' => 'info',
                    'grammar' => 'warning',
                    'reading' => 'success',
                    'listening' => 'danger',
                    default => 'gray',
                })
                ->label('النوع'),
            Tables\Columns\IconColumn::make('is_active')
                ->boolean()
                ->label('نشط'),
            Tables\Columns\TextColumn::make('order_index')
                ->numeric()
                ->sortable()
                ->label('الترتيب'),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('level_id')
                ->relationship('level', 'name')
                ->label('تصفية حسب المستوى'),
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
        ])
        ->bulkActions([
            Tables\Actions\BulkActionGroup::make([
                Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListLessons::route('/'),
            'create' => Pages\CreateLesson::route('/create'),
            'edit' => Pages\EditLesson::route('/{record}/edit'),
        ];
    }
}
