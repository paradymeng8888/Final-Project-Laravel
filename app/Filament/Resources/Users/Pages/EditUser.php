<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Models\StoreStaff;
use App\Models\User;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $this->handleStaffRoleUpdate($data['staff_role'] ?? null);
        unset($data['staff_role']);

        return $data;
    }

    private function handleStaffRoleUpdate(?string $newRole): void
    {
        if (! auth()->user()?->hasAnyRole(['owner', 'store_admin']) || ! $newRole) {
            return;
        }

        $storeIds = auth()->user()->accessibleStoreIds();

        StoreStaff::where('user_id', $this->record->id)
            ->whereIn('store_id', $storeIds)
            ->update(['role' => $newRole]);

        $this->syncSystemRole($this->record);
    }

    private function syncSystemRole(User $user): void
    {
        $roleName = CreateUser::resolveSystemRole($user->id);
        $user->syncRoles(Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']));
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('changePassword')
                ->label('Change Password')
                ->icon('heroicon-o-key')
                ->form([
                    TextInput::make('password')
                        ->label('New Password')
                        ->password()
                        ->revealable()
                        ->required()
                        ->minLength(8)
                        ->confirmed(),
                    TextInput::make('password_confirmation')
                        ->label('Confirm Password')
                        ->password()
                        ->revealable()
                        ->required(),
                ])
                ->action(function (array $data): void {
                    $this->getRecord()->update([
                        'password' => Hash::make($data['password']),
                    ]);
                }),
            DeleteAction::make(),
        ];
    }
}
