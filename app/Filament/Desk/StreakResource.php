<?php

namespace App\Filament\Desk;

use App\Filament\Desk\StreakResource\Pages;
use App\Models\Streak;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class StreakResource extends Resource
{
    protected static ?string $model = Streak::class;

    protected static ?string $navigationIcon = 'heroicon-o-fire';

    protected static ?string $navigationLabel = 'Streaks';

    protected static ?string $modelLabel = 'Streak Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('name')->label('Name')->required()->maxLength(180),
                Forms\Components\TextInput::make('current')->label('Current')->numeric(),
                Forms\Components\TextInput::make('best')->label('Best')->numeric(),
                Forms\Components\DatePicker::make('last_on')->label('Last day'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('current')->label('Current')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('best')->label('Best')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('last_on')->label('Last day')->date()->sortable(),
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
