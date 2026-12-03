<?php

namespace App\Filament\Books;

use App\Filament\Books\ClinicBackupSupplyResource\Pages;
use App\Models\ClinicBackupSupply;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ClinicBackupSupplyResource extends Resource
{
    protected static ?string $model = ClinicBackupSupply::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';

    protected static ?string $navigationLabel = 'Suppliers · Clinic Backup';

    protected static ?string $modelLabel = 'Suppliers · Clinic Backup';

    protected static ?int $navigationSort = 5;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('sku_code')->label('Supplier SKU')->required()->maxLength(180),
                Forms\Components\TextInput::make('lead_days')->label('Lead days')->numeric(),
                Forms\Components\TextInput::make('min_order')->label('Minimum order')->numeric(),
                Forms\Components\Toggle::make('quality_ok')->label('Quality ok'),
                Forms\Components\TextInput::make('warehouse_name')->label('Ships from')->required()->maxLength(180),
                Forms\Components\Textarea::make('supply_note')->label('Supply note')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('sku_code')->label('Supplier SKU')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('lead_days')->label('Lead days')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('min_order')->label('Minimum order')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('quality_ok')->label('Quality ok')->boolean(),
                Tables\Columns\TextColumn::make('warehouse_name')->label('Ships from')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('supply_note')->label('Supply note')->limit(40)->toggleable(),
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
