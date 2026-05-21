<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\KitchenStation;
use Illuminate\Auth\Access\HandlesAuthorization;

class KitchenStationPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:KitchenStation');
    }

    public function view(AuthUser $authUser, KitchenStation $kitchenStation): bool
    {
        return $authUser->can('View:KitchenStation');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:KitchenStation');
    }

    public function update(AuthUser $authUser, KitchenStation $kitchenStation): bool
    {
        return $authUser->can('Update:KitchenStation');
    }

    public function delete(AuthUser $authUser, KitchenStation $kitchenStation): bool
    {
        return $authUser->can('Delete:KitchenStation');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:KitchenStation');
    }

    public function restore(AuthUser $authUser, KitchenStation $kitchenStation): bool
    {
        return $authUser->can('Restore:KitchenStation');
    }

    public function forceDelete(AuthUser $authUser, KitchenStation $kitchenStation): bool
    {
        return $authUser->can('ForceDelete:KitchenStation');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:KitchenStation');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:KitchenStation');
    }

    public function replicate(AuthUser $authUser, KitchenStation $kitchenStation): bool
    {
        return $authUser->can('Replicate:KitchenStation');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:KitchenStation');
    }

}