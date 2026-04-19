<?php

declare(strict_types=1);

namespace Modules\TryoutOnline\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use Modules\TryoutOnline\Models\TryoutUserTryout;
use Illuminate\Auth\Access\HandlesAuthorization;

class TryoutUserTryoutPolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:TryoutUserTryout');
    }

    public function view(AuthUser $authUser, TryoutUserTryout $tryoutUserTryout): bool
    {
        return $authUser->can('View:TryoutUserTryout');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->can('Create:TryoutUserTryout');
    }

    public function update(AuthUser $authUser, TryoutUserTryout $tryoutUserTryout): bool
    {
        return $authUser->can('Update:TryoutUserTryout');
    }

    public function delete(AuthUser $authUser, TryoutUserTryout $tryoutUserTryout): bool
    {
        return $authUser->can('Delete:TryoutUserTryout');
    }

    public function restore(AuthUser $authUser, TryoutUserTryout $tryoutUserTryout): bool
    {
        return $authUser->can('Restore:TryoutUserTryout');
    }

    public function forceDelete(AuthUser $authUser, TryoutUserTryout $tryoutUserTryout): bool
    {
        return $authUser->can('ForceDelete:TryoutUserTryout');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:TryoutUserTryout');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:TryoutUserTryout');
    }

    public function replicate(AuthUser $authUser, TryoutUserTryout $tryoutUserTryout): bool
    {
        return $authUser->can('Replicate:TryoutUserTryout');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:TryoutUserTryout');
    }

}