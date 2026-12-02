<?php

namespace App\Filament\Books;

use App\Filament\Books\BarcodeScannerRetailRecordResource\Pages;
use App\Models\BarcodeScannerRetailRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BarcodeScannerRetailRecordResource extends Resource
{
    protected static ?string $model = BarcodeScannerRetailRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Barcode Scanner Retail';

    protected static ?string $modelLabel = 'Barcode Scanner Retail';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('barcode_value')->label('Barcode')->required()->maxLength(180),
                Forms\Components\Select::make('symbology')->label('Symbology')->options(['ean13' => 'Ean13', 'code128' => 'Code128', 'qr' => 'Qr', 'upc' => 'Upc'])->required(),
                Forms\Components\TextInput::make('label_count')->label('Labels')->numeric(),
                Forms\Components\TextInput::make('scan_location')->label('Scan location')->required()->maxLength(180),
                Forms\Components\TextInput::make('matched_sku')->label('Matched SKU')->required()->maxLength(180),
                Forms\Components\DateTimePicker::make('window_start')->label('Window start'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('barcode_value')->label('Barcode')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('symbology')->label('Symbology')->badge()->searchable(),
                Tables\Columns\TextColumn::make('label_count')->label('Labels')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('scan_location')->label('Scan location')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('matched_sku')->label('Matched SKU')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('window_start')->label('Window start')->date()->sortable(),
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
