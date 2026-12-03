<?php

namespace App\Filament\Books;

use App\Filament\Books\ServiceQuoteGeneratorRecordResource\Pages;
use App\Models\ServiceQuoteGeneratorRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ServiceQuoteGeneratorRecordResource extends Resource
{
    protected static ?string $model = ServiceQuoteGeneratorRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Service Quote Generator';

    protected static ?string $modelLabel = 'Service Quote Generator';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('quote_no')->label('Quote number')->required()->maxLength(180),
                Forms\Components\TextInput::make('prospect_name')->label('Prospect')->required()->maxLength(180),
                Forms\Components\TextInput::make('margin_pct')->label('Margin percent')->numeric(),
                Forms\Components\TextInput::make('reference_code')->label('Reference')->required()->maxLength(180),
                Forms\Components\TextInput::make('channel_name')->label('Channel')->required()->maxLength(180),
                Forms\Components\TextInput::make('location_name')->label('Location')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('quote_no')->label('Quote number')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('prospect_name')->label('Prospect')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('margin_pct')->label('Margin percent')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('reference_code')->label('Reference')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('channel_name')->label('Channel')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('location_name')->label('Location')->searchable()->sortable(),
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
