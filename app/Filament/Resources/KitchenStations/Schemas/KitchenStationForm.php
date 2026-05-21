<?php

namespace App\Filament\Resources\KitchenStations\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class KitchenStationForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('store_id')
                    ->relationship(name: 'store', titleAttribute: 'name')
                    ->searchable()
                    ->required(),
                TextInput::make('name')
                    ->required(),
                TextInput::make('name_kh')
                    ->label('Name (Khmer)'),
            ]);
    }
}
