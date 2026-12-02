<?php

namespace App\Filament\Desk;

use App\Filament\Desk\StudyCircleResource\Pages;
use App\Models\StudyCircle;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class StudyCircleResource extends Resource
{
    protected static ?string $model = StudyCircle::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationLabel = 'Circles';

    protected static ?string $modelLabel = 'Bible Study Group';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('circle_name')->label('Circle')->required()->maxLength(180),
                Forms\Components\TextInput::make('chapter_ref')->label('Chapter')->required()->maxLength(180),
                Forms\Components\DatePicker::make('meets_on')->label('Meets'),
                Forms\Components\TextInput::make('host_name')->label('Host')->required()->maxLength(180),
                Forms\Components\TextInput::make('next_bringer')->label('Brings next passage')->required()->maxLength(180),
                Forms\Components\Select::make('level')->label('Level')->options(['new' => 'New', 'steady' => 'Steady', 'teachers' => 'Teachers'])->required(),
                Forms\Components\Textarea::make('question')->label('Opening question')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('circle_name')->label('Circle')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('chapter_ref')->label('Chapter')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('meets_on')->label('Meets')->date()->sortable(),
                Tables\Columns\TextColumn::make('host_name')->label('Host')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('next_bringer')->label('Brings next passage')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('level')->label('Level')->badge()->searchable(),
                Tables\Columns\TextColumn::make('question')->label('Opening question')->limit(40)->toggleable(),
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
