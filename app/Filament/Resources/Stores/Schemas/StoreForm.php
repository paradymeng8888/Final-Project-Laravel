<?php

namespace App\Filament\Resources\Stores\Schemas;

use App\Models\User;
use App\Filament\Forms\Components\MapLocationPicker;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class StoreForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            self::detailsSection()->columnSpanFull(),
            self::locationSection()->columnSpanFull(),
        ]);
    }

    private static function detailsSection(): Section
    {
        /** @var User|null $viewer */
        $viewer = Auth::user();
        $isSuperAdmin = $viewer?->hasAnyRole(['administration', 'super_admin']);

        return Section::make('Store Details')
            ->columns(2)
            ->schema([
                Select::make('owner_id')
                    ->relationship(name: 'owner', titleAttribute: 'name')
                    ->searchable()
                    ->required()
                    ->visible($isSuperAdmin)
                    ->columnSpanFull(),
                TextInput::make('name')
                    ->required()
                    ->columnSpanFull(),
                FileUpload::make('logo')
                    ->image()
                    ->disk('public')
                    ->directory('logos')
                    ->nullable()
                    ->columnSpanFull(),
                TextInput::make('slug')
                    ->required()
                    ->unique(ignoreRecord: true),
                TextInput::make('city'),
                TextInput::make('timezone')
                    ->required()
                    ->default('Asia/Phnom_Penh'),
                ColorPicker::make('brand_color')
                    ->label('Brand Color')
                    ->default('#f59e0b')
                    ->helperText('Used as the accent color on the customer menu page.')
                    ->regex('/^#([a-fA-F0-9]{6}|[a-fA-F0-9]{3})\b$/'),
                Toggle::make('is_active')
                    ->required()
                    ->default(true),
            ]);
    }

    private static function locationSection(): Section
    {
        return Section::make('GPS Location')
            ->description('Used to verify customers are physically at the restaurant when they order. Leave blank to disable distance checking.')
            ->icon('heroicon-o-map-pin')
            ->columns(2)
            ->schema([
                TextInput::make('latitude')
                    ->label('Latitude')
                    ->numeric()
                    ->placeholder('e.g. 11.5564')
                    ->helperText('Decimal degrees — find it on Google Maps by right-clicking your restaurant.')
                    ->rules(['nullable', 'numeric', 'between:-90,90']),
                TextInput::make('longitude')
                    ->label('Longitude')
                    ->numeric()
                    ->placeholder('e.g. 104.9282')
                    ->helperText('Decimal degrees — positive = East, negative = West.')
                    ->rules(['nullable', 'numeric', 'between:-180,180']),
                MapLocationPicker::make('map_preview')
                    ->label('Map Preview')
                    ->helperText('Click on the map to set coordinates. You can also drag the pin.')
                    ->columnSpanFull()
                    ->dehydrated(false),
            ]);
    }
}
