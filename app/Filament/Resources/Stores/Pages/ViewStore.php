<?php

namespace App\Filament\Resources\Stores\Pages;

use App\Filament\Resources\Stores\StoreResource;
use App\Models\Store;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewStore extends ViewRecord
{
    protected static string $resource = StoreResource::class;

    public static function canAccess(array $parameters = []): bool
    {
        $user = auth()->user();

        return $user?->can('ViewAny:Store') || $user?->can('View:Store') ?? false;
    }

    protected function authorizeAccess(): void
    {
        /** @var Store $record */
        $record = $this->getRecord();
        $user   = auth()->user();

        if ($user?->hasAnyRole(['administration', 'super_admin'])) {
            return;
        }

        abort_unless(
            $user?->accessibleStoreIds()->contains($record?->id),
            403
        );
    }

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make()
                ->visible(fn () => auth()->user()?->can('Update:Store') ?? false),
        ];
    }
}
