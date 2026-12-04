<?php

namespace App\Filament\Desk;

use App\Filament\Desk\CultureEntryResource\Pages;
use App\Models\CultureEntry;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CultureEntryResource extends Resource
{
    protected static ?string $model = CultureEntry::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationLabel = 'Ethic';

    protected static ?string $modelLabel = 'World Traditional Stories';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('title')->label('Title')->required()->maxLength(180),
                Forms\Components\TextInput::make('happened_on')->label('When')->required()->maxLength(180),
                Forms\Components\TextInput::make('place')->label('Place')->required()->maxLength(180),
                Forms\Components\Textarea::make('summary')->label('What it is')->rows(4)->columnSpanFull(),
                Forms\Components\Textarea::make('practice')->label('How people keep it')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('source')->label('Source')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->label('Title')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('happened_on')->label('When')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('place')->label('Place')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('summary')->label('What it is')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('practice')->label('How people keep it')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('source')->label('Source')->searchable()->sortable(),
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
