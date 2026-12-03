<?php

namespace App\Filament\Books;

use App\Filament\Books\PurchaseOrderFarmRecordResource\Pages;
use App\Models\PurchaseOrderFarmRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PurchaseOrderFarmRecordResource extends Resource
{
    protected static ?string $model = PurchaseOrderFarmRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Purchase Order Farm';

    protected static ?string $modelLabel = 'Purchase Order Farm';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('po_number')->label('Purchase order number')->required()->maxLength(180),
                Forms\Components\TextInput::make('vendor_name')->label('Vendor')->required()->maxLength(180),
                Forms\Components\TextInput::make('line_count')->label('Lines')->numeric(),
                Forms\Components\DatePicker::make('logged_on')->label('Logged'),
                Forms\Components\TextInput::make('location_name')->label('Location')->required()->maxLength(180),
                Forms\Components\DateTimePicker::make('window_end')->label('Window end'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('po_number')->label('Purchase order number')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('vendor_name')->label('Vendor')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('line_count')->label('Lines')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('logged_on')->label('Logged')->date()->sortable(),
                Tables\Columns\TextColumn::make('location_name')->label('Location')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('window_end')->label('Window end')->date()->sortable(),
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
