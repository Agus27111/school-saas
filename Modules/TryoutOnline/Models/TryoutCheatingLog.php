<?php

namespace Modules\TryoutOnline\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TryoutCheatingLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'tryout_user_tryout_id',
        'reason',
        'created_at',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function tryoutUserTryout(): BelongsTo
    {
        return $this->belongsTo(TryoutUserTryout::class);
    }
}
