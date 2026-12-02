<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ScanDocResource\Pages;
use App\Models\ScanDoc;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ScanDocResource extends Resource
{
    protected static ?string $model = ScanDoc::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'Scans';

    protected static ?string $modelLabel = 'Document Scanner';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('title')->label('Title')->required()->maxLength(180),
                Forms\Components\TextInput::make('pages')->label('Pages')->numeric(),
                Forms\Components\TextInput::make('filed_to')->label('Filed to')->required()->maxLength(180),
                Forms\Components\Toggle::make('readable')->label('Readable'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title')->label('Title')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('pages')->label('Pages')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('filed_to')->label('Filed to')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('readable')->label('Readable')->boolean(),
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
