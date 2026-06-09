<?php

namespace App\Filament\Resources\ShippingZoneResource\RelationManagers;

use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class RatesRelationManager extends RelationManager
{
    protected static string $relationship = 'rates';

    protected static ?string $title = 'Shipping rates';

    public function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->placeholder('e.g. Standard Shipping'),
                Forms\Components\TextInput::make('price')
                    ->label('Flat rate')
                    ->required()
                    ->numeric()
                    ->prefix('$')
                    ->minValue(0)
                    ->default(0),
                Forms\Components\TextInput::make('free_over_amount')
                    ->label('Free shipping over')
                    ->numeric()
                    ->prefix('$')
                    ->minValue(0)
                    ->nullable()
                    ->helperText('Leave empty if this rate is never free.'),
                Forms\Components\TextInput::make('estimated_days_min')
                    ->label('Est. days (min)')
                    ->numeric()
                    ->minValue(0)
                    ->nullable(),
                Forms\Components\TextInput::make('estimated_days_max')
                    ->label('Est. days (max)')
                    ->numeric()
                    ->minValue(0)
                    ->nullable(),
                Forms\Components\Toggle::make('is_active')
                    ->default(true),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\TextColumn::make('price')
                    ->label('Flat rate')
                    ->money('USD')
                    ->sortable(),
                Tables\Columns\TextColumn::make('free_over_amount')
                    ->label('Free over')
                    ->money('USD')
                    ->placeholder('—')
                    ->sortable(),
                Tables\Columns\TextColumn::make('estimated_days_min')
                    ->label('Days')
                    ->formatStateUsing(function ($record): string {
                        if ($record->estimated_days_min && $record->estimated_days_max) {
                            return "{$record->estimated_days_min}–{$record->estimated_days_max}";
                        }

                        if ($record->estimated_days_min) {
                            return "{$record->estimated_days_min}+";
                        }

                        return '—';
                    }),
                Tables\Columns\IconColumn::make('is_active')
                    ->boolean(),
            ])
            ->defaultSort('price')
            ->headerActions([
                Tables\Actions\CreateAction::make(),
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
}
