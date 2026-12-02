<?php

namespace App\Filament\Desk;

use App\Filament\Desk\PayRunResource\Pages;
use App\Models\PayRun;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PayRunResource extends Resource
{
    protected static ?string $model = PayRun::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Payroll';

    protected static ?string $modelLabel = 'Payroll Basic';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\DatePicker::make('pay_date')->label('Pay date'),
                Forms\Components\TextInput::make('headcount')->label('Headcount')->numeric(),
                Forms\Components\TextInput::make('total')->label('Total')->numeric(),
                Forms\Components\Toggle::make('sent')->label('Sent'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('pay_date')->label('Pay date')->date()->sortable(),
                Tables\Columns\TextColumn::make('headcount')->label('Headcount')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('total')->label('Total')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('sent')->label('Sent')->boolean(),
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
