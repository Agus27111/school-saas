<?php

namespace App\Traits;

use App\Models\Scopes\TenantScope;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\School;

trait HasSchool
{
    protected static function bootHasSchool()
    {
        static::addGlobalScope(new TenantScope);
        
        static::creating(function ($model) {
            // Automatically assign school_id on creation if the user belongs to a school
            if (auth()->hasUser() && auth()->user()->school_id) {
                if (empty($model->school_id)) {
                    $model->school_id = auth()->user()->school_id;
                }
            }
        });
    }

    public function school(): BelongsTo
    {
        return $this->belongsTo(School::class);
    }
}
