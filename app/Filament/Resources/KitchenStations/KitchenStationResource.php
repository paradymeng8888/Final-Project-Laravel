<?php

namespace App\Filament\Resources\KitchenStations;

use App\Filament\Resources\KitchenStations\Pages\CreateKitchenStation;
use App\Filament\Resources\KitchenStations\Pages\EditKitchenStation;
use App\Filament\Resources\KitchenStations\Pages\ListKitchenStations;
use App\Filament\Resources\KitchenStations\Schemas\KitchenStationForm;
use App\Filament\Resources\KitchenStations\Tables\KitchenStationsTable;
use App\Models\KitchenStation;
use App\Models\User;
use BackedEnum;
use Filament\Resources\Resource;
use Illuminate\Support\Facades\Auth;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class KitchenStationResource extends Resource
{
    protected static ?string $model = KitchenStation::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFire;

    protected static ?string $navigationLabel = 'Kitchen Stations';

    protected static string|\UnitEnum|null $navigationGroup = 'Operations';

    protected static ?int $navigationSort = 3;

    public static function shouldRegisterNavigation(): bool
    {
        return static::canViewAny();
    }

    public static function canViewAny(): bool
    {
        /** @var User|null $user */
        $user = Auth::user();

        if ($user?->hasRole('administration')) {
            return false;
        }

        return $user?->can('ViewAny:KitchenStation') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return KitchenStationForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return KitchenStationsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();

        if (auth()->user()?->hasAnyRole(['administration', 'super_admin'])) {
            return $query;
        }

        return $query->whereIn('store_id', auth()->user()->accessibleStoreIds());
    }

    public static function getPages(): array
    {
        return [
            'index' => ListKitchenStations::route('/'),
            'create' => CreateKitchenStation::route('/create'),
            'edit' => EditKitchenStation::route('/{record}/edit'),
        ];
    }
}
