<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Models\StoreStaff;
use App\Models\User;
use Filament\Resources\Pages\CreateRecord;
use Spatie\Permission\Models\Role;

class CreateUser extends CreateRecord
{
    protected static string $resource = UserResource::class;

    protected int $assignStoreId = 0;

    protected string $assignStaffRole = 'cashier';

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $this->assignStoreId = (int) ($data['store_id'] ?? 0);
        $this->assignStaffRole = $data['staff_role'] ?? 'cashier';

        unset($data['store_id'], $data['staff_role']);

        return $data;
    }

    protected function afterCreate(): void
    {
        $canManageStaff = auth()->user()?->hasAnyRole(['owner', 'store_admin']);

        if (! $canManageStaff || $this->assignStoreId === 0) {
            return;
        }

        $storeStaff = StoreStaff::create([
            'user_id'   => $this->record->id,
            'store_id'  => $this->assignStoreId,
            'role'      => $this->assignStaffRole,
            'is_active' => true,
        ]);

        $this->syncSystemRole($storeStaff);
    }

    private function syncSystemRole(StoreStaff $record): void
    {
        /** @var User $user */
        $user = $record->user;
        $user->syncRoles([self::resolveSystemRole($record->user_id)]);
    }

    public static function resolveSystemRole(int $userId): string
    {
        if (StoreStaff::where('user_id', $userId)->whereIn('role', ['manager', 'director'])->exists()) {
            return 'store_admin';
        }

        if (StoreStaff::where('user_id', $userId)->where('role', 'kitchen')->exists()) {
            return 'kitchen';
        }

        return 'staff';
    }
}
