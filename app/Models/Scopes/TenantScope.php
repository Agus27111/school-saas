<?php

namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class TenantScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        if (auth()->hasUser()) {
            $user = auth()->user();
            // Super admins see all records, others only their school's records
            if (! $user->hasRole('super_admin') && $user->school_id) {
                $builder->where($model->getTable() . '.school_id', $user->school_id);
            }
        }
    }
}
