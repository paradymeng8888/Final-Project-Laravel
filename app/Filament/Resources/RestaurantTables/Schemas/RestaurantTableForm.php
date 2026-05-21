<?php

namespace App\Filament\Resources\RestaurantTables\Schemas;

use App\Models\Store;
use App\Models\TableZone;
use App\Models\User;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class RestaurantTableForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            self::locationSection(),
            self::identitySection(),
            self::qrSection(),
        ]);
    }

    private static function locationSection(): Section
    {
        return Section::make('Location')
            ->description('Assign this table to a store and an optional seating zone.')
            ->icon('heroicon-o-map-pin')
            ->columnSpanFull()
            ->columns(2)
            ->schema([
                Select::make('store_id')
                    ->label('Store')
                    ->options(function (): array {
                        /** @var User|null $user */
                        $user = Auth::user();

                        $query = Store::query()->orderBy('name');

                        if (! $user?->hasAnyRole(['super_admin', 'administration'])) {
                            $query->whereIn('id', $user->accessibleStoreIds());
                        }

                        return $query->pluck('name', 'id')->all();
                    })
                    ->default(function (): ?int {
                        /** @var User|null $user */
                        $user = Auth::user();

                        if ($user?->hasAnyRole(['super_admin', 'administration'])) {
                            return null;
                        }

                        $ids = $user->accessibleStoreIds();

                        return $ids->count() === 1 ? $ids->first() : null;
                    })
                    ->disabled(function (string $operation): bool {
                        /** @var User|null $user */
                        $user = Auth::user();

                        // Lock store on edit for non-admins — prevents reassigning across stores
                        if ($operation === 'edit' && ! $user?->hasAnyRole(['super_admin', 'administration'])) {
                            return true;
                        }

                        // Lock if the user only has access to one store
                        if (! $user?->hasAnyRole(['super_admin', 'administration'])) {
                            return $user->accessibleStoreIds()->count() === 1;
                        }

                        return false;
                    })
                    ->dehydrated()
                    ->searchable()
                    ->required()
                    ->live()
                    ->afterStateUpdated(fn (callable $set) => $set('zone_id', null))
                    ->helperText('Changing the store will clear the selected zone.'),

                Select::make('zone_id')
                    ->label('Zone')
                    ->options(fn (Get $get) => TableZone::where('store_id', $get('store_id'))
                        ->orderBy('name')
                        ->pluck('name', 'id')
                        ->all()
                    )
                    ->searchable()
                    ->nullable()
                    ->placeholder('No zone — general floor')
                    ->helperText('Select a zone after choosing the store.')
                    ->disabled(fn (Get $get): bool => blank($get('store_id'))),
            ]);
    }

    private static function identitySection(): Section
    {
        return Section::make('Table Identity')
            ->description('The number guests and staff use to identify this table.')
            ->icon('heroicon-o-hashtag')
            ->columnSpanFull()
            ->columns(2)
            ->schema([
                TextInput::make('number')
                    ->label('Table Number')
                    ->placeholder('e.g. 12, A3, VIP-1')
                    ->helperText('Can be a number or a label — must be unique within the zone.')
                    ->required()
                    ->maxLength(20),

                Toggle::make('is_active')
                    ->label('Active')
                    ->helperText('Inactive tables are hidden from Table Display and the digital menu.')
                    ->default(true)
                    ->inline(false),
            ]);
    }

    private static function qrSection(): Section
    {
        return Section::make('QR Code')
            ->description('Auto-generated token that powers the table\'s scannable menu link.')
            ->icon('heroicon-o-qr-code')
            ->columnSpanFull()
            ->hiddenOn('create')
            ->schema([
                TextInput::make('qr_token')
                    ->label('QR Token')
                    ->disabled()
                    ->dehydrated()
                    ->unique(ignoreRecord: true)
                    ->hint('Editing this token invalidates all printed QR codes for this table.')
                    ->hintIcon('heroicon-o-exclamation-triangle')
                    ->hintColor('warning')
                    ->columnSpanFull(),
            ]);
    }
}
