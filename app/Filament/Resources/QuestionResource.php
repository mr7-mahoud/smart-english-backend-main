<?php

namespace App\Filament\Resources;

use App\Filament\Resources\QuestionResource\Pages;
use App\Filament\Resources\QuestionResource\RelationManagers;
use App\Models\Question;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;


class QuestionResource extends Resource
{
    protected static ?string $model = Question::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
public static function form(Form $form): Form
{
    return $form
        ->schema([
            Forms\Components\Select::make('lesson_id')
                ->relationship('lesson', 'title')
                ->required()
                ->label('الدرس التابع له'),
            Forms\Components\Select::make('type')
                ->options([
                    'multiple_choice' => 'اختيار من متعدد',
                    'fill_in_the_blank' => 'ملء الفراغ',
                ])
                ->required()
                ->label('نوع السؤال'),
            Forms\Components\Textarea::make('body')
                ->required()
                ->columnSpanFull()
                ->label('نص السؤال'),
            Forms\Components\TextInput::make('correct_answer')
                ->required()
                ->label('الإجابة الصحيحة'),
        ]);
}

public static function table(Table $table): Table
{
    return $table
        ->columns([
            Tables\Columns\TextColumn::make('lesson.title')
                ->sortable()
                ->label('الدرس'),
            Tables\Columns\TextColumn::make('type')
                ->label('النوع'),
            Tables\Columns\TextColumn::make('body')
                ->limit(30) // عرض أول 30 حرف فقط
                ->searchable()
                ->label('السؤال'),
            Tables\Columns\TextColumn::make('correct_answer')
                ->label('الإجابة الصحيحة'),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('lesson_id')
                ->relationship('lesson', 'title')
                ->label('تصفية حسب الدرس'),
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
            'index' => Pages\ListQuestions::route('/'),
            'create' => Pages\CreateQuestion::route('/create'),
            'edit' => Pages\EditQuestion::route('/{record}/edit'),
        ];
    }
}
