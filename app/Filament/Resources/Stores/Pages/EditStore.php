<?php

namespace App\Filament\Resources\Stores\Pages;

use App\Filament\Resources\Stores\StoreResource;
use App\Models\Store;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditStore extends EditRecord
{
    protected static string $resource = StoreResource::class;

    public static function canAccess(array $parameters = []): bool
    {
        return auth()->user()?->can('Update:Store') ?? false;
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
            DeleteAction::make()
                ->visible(fn () => auth()->user()?->can('Delete:Store') ?? false),
        ];
    }
}
