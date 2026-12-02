<?php

namespace App\Filament\Desk;

use App\Filament\Desk\GuruShiftResource\Pages;
use App\Models\GuruShift;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class GuruShiftResource extends Resource
{
    protected static ?string $model = GuruShift::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationLabel = 'Seva';

    protected static ?string $modelLabel = 'Gurdwara Volunteer Manager';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('volunteer')->label('Sevadar')->required()->maxLength(180),
                Forms\Components\DatePicker::make('shift_on')->label('Shift'),
                Forms\Components\Select::make('duty')->label('Duty')->options(['langar' => 'Langar', 'shoes' => 'Shoes', 'divan' => 'Divan', 'cleaning' => 'Cleaning', 'nagar_kirtan' => 'Nagar Kirtan'])->required(),
                Forms\Components\TextInput::make('gurdwara_name')->label('Gurdwara')->required()->maxLength(180),
                Forms\Components\Toggle::make('confirmed')->label('Confirmed'),
                Forms\Components\TextInput::make('hours')->label('Hours')->numeric(),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('volunteer')->label('Sevadar')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('shift_on')->label('Shift')->date()->sortable(),
                Tables\Columns\TextColumn::make('duty')->label('Duty')->badge()->searchable(),
                Tables\Columns\TextColumn::make('gurdwara_name')->label('Gurdwara')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('confirmed')->label('Confirmed')->boolean(),
                Tables\Columns\TextColumn::make('hours')->label('Hours')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('note')->label('Note')->limit(40)->toggleable(),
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
