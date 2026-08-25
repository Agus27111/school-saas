<?php

declare(strict_types=1);

namespace Modules\TryoutOnline\Policies;

use Illuminate\Foundation\Auth\User as AuthUser;
use Modules\TryoutOnline\Models\TryoutPackage;
use Illuminate\Auth\Access\HandlesAuthorization;

class TryoutPackagePolicy
{
    use HandlesAuthorization;
    
    public function viewAny(AuthUser $authUser): bool
    {
        return $authUser->can('ViewAny:TryoutPackage');
    }

    public function view(AuthUser $authUser, TryoutPackage $tryoutPackage): bool
    {
        return $authUser->can('View:TryoutPackage');
    }

    public function create(AuthUser $authUser): bool
    {
        return $authUser->hasAnyRole(['super_admin', 'teacher']);
    }

    public function update(AuthUser $authUser, TryoutPackage $tryoutPackage): bool
    {
        return $authUser->can('Update:TryoutPackage');
    }

    public function delete(AuthUser $authUser, TryoutPackage $tryoutPackage): bool
    {
        return $authUser->can('Delete:TryoutPackage');
    }

    public function restore(AuthUser $authUser, TryoutPackage $tryoutPackage): bool
    {
        return $authUser->can('Restore:TryoutPackage');
    }

    public function forceDelete(AuthUser $authUser, TryoutPackage $tryoutPackage): bool
    {
        return $authUser->can('ForceDelete:TryoutPackage');
    }

    public function forceDeleteAny(AuthUser $authUser): bool
    {
        return $authUser->can('ForceDeleteAny:TryoutPackage');
    }

    public function restoreAny(AuthUser $authUser): bool
    {
        return $authUser->can('RestoreAny:TryoutPackage');
    }

    public function replicate(AuthUser $authUser, TryoutPackage $tryoutPackage): bool
    {
        return $authUser->can('Replicate:TryoutPackage');
    }

    public function reorder(AuthUser $authUser): bool
    {
        return $authUser->can('Reorder:TryoutPackage');
    }

}