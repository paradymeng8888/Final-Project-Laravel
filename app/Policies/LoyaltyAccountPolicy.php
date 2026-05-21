<?php

declare(strict_types=1);

namespace App\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use App\Models\LoyaltyAccount;
use Illuminate\Auth\Access\HandlesAuthorization;

class LoyaltyAccountPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:LoyaltyAccount');
    }

    public function view(AuthUser $authUser, LoyaltyAccount $loyaltyAccount): bool
    {
        return $authUser->can('View:LoyaltyAccount');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:LoyaltyAccount');
    }

    public function update(AuthUser $authUser, LoyaltyAccount $loyaltyAccount): bool
    {
        return $authUser->can('Update:LoyaltyAccount');
    }

    public function delete(AuthUser $authUser, LoyaltyAccount $loyaltyAccount): bool
    {
        return $authUser->can('Delete:LoyaltyAccount');
    }

    public function deleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('DeleteAny:LoyaltyAccount');
    }

    public function restore(AuthUser $authUser, LoyaltyAccount $loyaltyAccount): bool
    {
        return $authUser->can('Restore:LoyaltyAccount');
    }

    public function forceDelete(AuthUser $authUser, LoyaltyAccount $loyaltyAccount): bool
    {
        return $authUser->can('ForceDelete:LoyaltyAccount');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:LoyaltyAccount');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:LoyaltyAccount');
    }

    public function replicate(AuthUser $authUser, LoyaltyAccount $loyaltyAccount): bool
    {
        return $authUser->can('Replicate:LoyaltyAccount');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:LoyaltyAccount');
    }

}