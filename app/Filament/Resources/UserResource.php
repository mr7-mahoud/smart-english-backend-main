<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Filament\Resources\UserResource\RelationManagers;
use App\Models\User;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Hash;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
public static function form(Form $form): Form
{
    return $form
        ->schema([
            Forms\Components\TextInput::make('name')
                ->required()
                ->label('الاسم'),
            Forms\Components\TextInput::make('email')
                ->email()
                ->required()
                ->label('البريد الإلكتروني'),
            Forms\Components\TextInput::make('password')
                ->password()
                ->dehydrateStateUsing(fn ($state) => Hash::make($state))
                ->dehydrated(fn ($state) => filled($state))
                ->required(fn (string $context): bool => $context === 'create')
                ->label('كلمة المرور'),
            Forms\Components\Select::make('cefr_level')
                ->options([
                    'A1' => 'A1 - مبتدئ',
                    'A2' => 'A2 - ما قبل المتوسط',
                    'B1' => 'B1 - متوسط',
                    'B2' => 'B2 - فوق المتوسط',
                    'C1' => 'C1 - متقدم',
                    'C2' => 'C2 - متمكن',
                ])
                ->default('A1')
                ->label('المستوى'),
            Forms\Components\TextInput::make('streak')
                ->numeric()
                ->default(0)
                ->label('الأيام المتتالية'),
            Forms\Components\TextInput::make('goal')
                ->label('الهدف التعليمي'),
        ]);
}
public static function table(Table $table): Table
{
    return $table
        ->columns([
            Tables\Columns\TextColumn::make('name')
                ->searchable()
                ->label('الاسم'),
            Tables\Columns\TextColumn::make('email')
                ->searchable()
                ->label('البريد'),
            Tables\Columns\TextColumn::make('cefr_level')
                ->badge()
                ->color('success')
                ->label('المستوى'),
            Tables\Columns\TextColumn::make('streak')
                ->label('الأيام'),
            Tables\Columns\TextColumn::make('created_at')
                ->dateTime()
                ->sortable()
                ->label('تاريخ التسجيل'),
        ])
        ->filters([
            Tables\Filters\SelectFilter::make('cefr_level')
                ->options([
                    'A1' => 'A1', 'A2' => 'A2', 'B1' => 'B1', 'B2' => 'B2', 'C1' => 'C1', 'C2' => 'C2',
                ]),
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
