<?php

namespace App\Filament\Resources\ExchangeRates\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ExchangeRateForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('owner_id')
                    ->relationship(name: 'owner', titleAttribute: 'name')
                    ->searchable()
                    ->required(),
                TextInput::make('usd_to_khr')
                    ->label('USD to KHR Rate')
                    ->numeric()
                    ->required(),
                DateTimePicker::make('effective_from')
                    ->required(),
                DateTimePicker::make('effective_to')
                    ->label('Effective To (leave blank if currently active)'),
            ]);
    }
}
