<?php

namespace App\Filament\Books;

use App\Filament\Books\BarcodeScannerRetailCashResource\Pages;
use App\Models\BarcodeScannerRetailCash;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BarcodeScannerRetailCashResource extends Resource
{
    protected static ?string $model = BarcodeScannerRetailCash::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationLabel = 'Money · Lumenlane';

    protected static ?string $modelLabel = 'Money · Lumenlane';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('money_title')->label('Money record')->required()->maxLength(180),
                Forms\Components\TextInput::make('payer_name')->label('Payer')->required()->maxLength(180),
                Forms\Components\DatePicker::make('due_on')->label('Due'),
                Forms\Components\TextInput::make('net_amount')->label('Net')->numeric(),
                Forms\Components\Select::make('money_state')->label('Money state')->options(['draft' => 'Draft', 'sent' => 'Sent', 'partial' => 'Partial', 'paid' => 'Paid'])->required(),
                Forms\Components\TextInput::make('reference_code')->label('Reference')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('money_title')->label('Money record')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('payer_name')->label('Payer')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('due_on')->label('Due')->date()->sortable(),
                Tables\Columns\TextColumn::make('net_amount')->label('Net')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('money_state')->label('Money state')->badge()->searchable(),
                Tables\Columns\TextColumn::make('reference_code')->label('Reference')->searchable()->sortable(),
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
