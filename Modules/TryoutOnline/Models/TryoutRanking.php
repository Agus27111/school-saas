<?php

namespace Modules\TryoutOnline\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class TryoutRanking extends Model
{
    use HasFactory;

    protected $fillable = [
        'tryout_package_id',
        'user_id',
        'tryout_user_tryout_id',
        'rank',
        'total_score',
        'completion_time_minutes',
        'completed_at',
    ];

    protected $casts = [
        'total_score' => 'decimal:2',
        'completed_at' => 'datetime',
    ];

    /**
     * Get the tryout package.
     */
    public function tryoutPackage(): BelongsTo
    {
        return $this->belongsTo(TryoutPackage::class);
    }

    /**
     * Get the user.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the user tryout.
     */
    public function userTryout(): BelongsTo
    {
        return $this->belongsTo(TryoutUserTryout::class, 'tryout_user_tryout_id');
    }
}