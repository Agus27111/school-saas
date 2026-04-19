<?php

namespace Modules\TryoutOnline\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use App\Models\Classes;
use App\Models\User;
use Illuminate\Database\Eloquent\Casts\Attribute;

class TryoutUserTryout extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'tryout_package_id',
        'class_id',
        'started_at',
        'finished_at',
        'total_score',
        'status',
        'question_order',
    ];

    protected $casts = [
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
        'total_score' => 'decimal:2',
        'question_order' => 'array',
    ];

    /**
     * Get the user that owns the tryout.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the tryout package.
     */
    public function tryoutPackage(): BelongsTo
    {
        return $this->belongsTo(TryoutPackage::class);
    }

    /**
     * Get the student's class at the time of taking the tryout.
     */
    public function classroom(): BelongsTo
    {
        return $this->belongsTo(Classes::class, 'class_id');
    }

    /**
     * Get the user answers for the tryout.
     */
    public function userAnswers(): HasMany
    {
        return $this->hasMany(TryoutUserAnswer::class);
    }

    /**
     * Get the cheating logs for the tryout.
     */
    public function cheatingLogs(): HasMany
    {
        return $this->hasMany(TryoutCheatingLog::class);
    }

    /**
     * Get the ranking for the tryout.
     */
    public function ranking(): HasOne
    {
        return $this->hasOne(TryoutRanking::class);
    }

    /**
     * Calculate completion time in minutes.
     */
    public function getCompletionTimeMinutesAttribute(): ?int
    {
        if (!$this->finished_at || !$this->started_at) {
            return null;
        }

        return $this->started_at->diffInMinutes($this->finished_at);
    }

    public function durationFormatted(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (!$this->started_at || !$this->finished_at) return '-';

                $seconds = $this->started_at->diffInSeconds($this->finished_at);

                $hours = intdiv($seconds, 3600);
                $seconds = $seconds % 3600;

                $minutes = intdiv($seconds, 60);
                $remain = $seconds % 60;

                if ($hours === 0) {
                    return "{$minutes} menit {$remain} detik";
                }

                return "{$hours} jam {$minutes} menit {$remain} detik";
            }
        );
    }

    public function rankInClass(): Attribute
    {
        return Attribute::make(
            get: function () {
                if (
                    $this->status !== 'completed' ||
                    ! $this->class_id ||
                    $this->total_score === null ||
                    ! $this->finished_at
                ) {
                    return null;
                }

                return static::query()
                    ->where('tryout_package_id', $this->tryout_package_id)
                    ->where('class_id', $this->class_id)
                    ->where('status', 'completed')
                    ->where(function ($query) {
                        $query->where('total_score', '>', $this->total_score)
                            ->orWhere(function ($tieQuery) {
                                $tieQuery->where('total_score', $this->total_score)
                                    ->where(function ($timeQuery) {
                                        $timeQuery->where('finished_at', '<', $this->finished_at)
                                            ->orWhere(function ($sameTimeQuery) {
                                                $sameTimeQuery->where('finished_at', $this->finished_at)
                                                    ->where('id', '<', $this->id);
                                            });
                                    });
                            });
                    })
                    ->count() + 1;
            }
        );
    }
}
