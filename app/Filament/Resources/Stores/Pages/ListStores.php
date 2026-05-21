<?php

namespace App\Filament\Resources\Stores\Pages;

use App\Filament\Resources\Stores\StoreResource;
use App\Models\Store;
use App\Models\User;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Illuminate\Support\Facades\Auth;

class ListStores extends ListRecords
{
    protected static string $resource = StoreResource::class;

    public function mount(): void
    {
        /** @var User|null $user */
        $user = Auth::user();

        if (! $user?->hasAnyRole(['administration', 'super_admin'])) {
            $accessibleIds = $user->accessibleStoreIds();

            if ($accessibleIds->count() === 1) {
                $store = Store::find($accessibleIds->first());

                if ($store) {
                    $this->redirect(StoreResource::getUrl('view', ['record' => $store->slug]));

                    return;
                }
            }
        }

        parent::mount();
    }

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
