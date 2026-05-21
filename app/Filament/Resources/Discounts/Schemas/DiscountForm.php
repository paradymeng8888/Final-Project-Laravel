<?php

namespace App\Filament\Resources\Discounts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class DiscountForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('owner_id')
                    ->relationship(name: 'owner', titleAttribute: 'name')
                    ->searchable()
                    ->required(),
                Select::make('store_id')
                    ->relationship(name: 'store', titleAttribute: 'name')
                    ->searchable()
                    ->nullable()
                    ->placeholder('All stores'),
                TextInput::make('name')
                    ->required(),
                Select::make('type')
                    ->options([
                        'staff' => 'Staff',
                        'happy_hour' => 'Happy Hour',
                        'item_promo' => 'Item Promo',
                        'coupon' => 'Coupon',
                        'loyalty' => 'Loyalty',
                    ])
                    ->required(),
                Select::make('value_type')
                    ->options([
                        'percentage' => 'Percentage (%)',
                        'fixed' => 'Fixed Amount ($)',
                    ])
                    ->required(),
                TextInput::make('value')
                    ->numeric()
                    ->required(),
                Toggle::make('is_active')
                    ->required()
                    ->default(true),
                DateTimePicker::make('starts_at'),
                DateTimePicker::make('ends_at'),
            ]);
    }
}
