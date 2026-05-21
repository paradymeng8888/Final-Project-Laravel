<?php

namespace App\Filament\Resources\MenuItems\Schemas;

use App\Models\KitchenStation;
use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class MenuItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            self::ownershipSection(),
            self::namesSection(),
            self::descriptionsSection(),
            self::pricingSection(),
        ]);
    }

    private static function ownershipSection(): Section
    {
        return Section::make('Ownership')
            ->columnSpanFull()
            ->schema([
                Select::make('owner_id')
                    ->relationship(name: 'owner', titleAttribute: 'name')
                    ->searchable()
                    ->required()
                    ->visible(function (): bool {
                        /** @var User|null $user */
                        $user = Auth::user();

                        return $user?->hasAnyRole(['administration', 'super_admin']) ?? false;
                    }),
                Select::make('category_id')
                    ->relationship(name: 'category', titleAttribute: 'name_en')
                    ->searchable()
                    ->required(),
                Select::make('kitchen_station_id')
                    ->label('Kitchen Station')
                    ->options(function (): array {
                        $query = KitchenStation::query();
                        /** @var User|null $user */
                        $user = Auth::user();
                        if (! $user?->hasAnyRole(['administration', 'super_admin'])) {
                            $query->whereIn('store_id', $user->accessibleStoreIds());
                        }

                        return $query->get()
                            ->mapWithKeys(fn ($s) => [$s->id => $s->name.($s->name_kh ? " ({$s->name_kh})" : '')])
                            ->all();
                    })
                    ->searchable()
                    ->placeholder('No station (not sent to kitchen)')
                    ->nullable(),
            ]);
    }

    private static function namesSection(): Section
    {
        return Section::make('Names')
            ->columnSpanFull()
            ->schema([
                TextInput::make('name_en')
                    ->label('Name (English)')
                    ->required(),
                TextInput::make('name_kh')
                    ->label('Name (Khmer)')
                    ->required(),
            ]);
    }

    private static function descriptionsSection(): Section
    {
        return Section::make('Descriptions')
            ->columnSpanFull()
            ->schema([
                Textarea::make('description_en')
                    ->label('Description (English)'),
                Textarea::make('description_kh')
                    ->label('Description (Khmer)'),
            ]);
    }

    private static function pricingSection(): Section
    {
        return Section::make('Pricing & Settings')
            ->columnSpanFull()
            ->schema([
                TextInput::make('base_price_usd')
                    ->label('Base Price (USD)')
                    ->numeric()
                    ->prefix('$')
                    ->required(),
                TextInput::make('prep_time_minutes')
                    ->label('Prep Time (minutes)')
                    ->numeric()
                    ->default(0),
                TextInput::make('image_url')
                    ->label('Image URL')
                    ->url()
                    ->columnSpanFull(),
                Toggle::make('is_available')
                    ->required()
                    ->default(true),
            ]);
    }
}
