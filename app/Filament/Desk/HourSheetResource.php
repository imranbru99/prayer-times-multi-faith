<?php

namespace App\Filament\Desk;

use App\Filament\Desk\HourSheetResource\Pages;
use App\Models\HourSheet;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class HourSheetResource extends Resource
{
    protected static ?string $model = HourSheet::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationLabel = 'Hours';

    protected static ?string $modelLabel = 'Prayer Times Multi Faith';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('sheet_label')->label('Sheet')->required()->maxLength(180),
                Forms\Components\DatePicker::make('for_date')->label('Date'),
                Forms\Components\TextInput::make('tradition')->label('Tradition')->required()->maxLength(180),
                Forms\Components\TextInput::make('method_name')->label('Method or city')->required()->maxLength(180),
                Forms\Components\TextInput::make('hours_text')->label('Hours')->required()->maxLength(180),
                Forms\Components\Toggle::make('verified')->label('Verified locally'),
                Forms\Components\Textarea::make('note')->label('Note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('sheet_label')->label('Sheet')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('for_date')->label('Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('tradition')->label('Tradition')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('method_name')->label('Method or city')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('hours_text')->label('Hours')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('verified')->label('Verified locally')->boolean(),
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
