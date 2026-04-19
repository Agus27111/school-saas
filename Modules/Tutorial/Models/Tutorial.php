<?php

namespace Modules\Tutorial\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Modules\Tutorial\Database\Factories\TutorialFactory;

class Tutorial extends Model
{
    use HasFactory;

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory()
    {
        return TutorialFactory::new();
    }

    protected $fillable = [
        'name',
        'teacher_id',
        'subject_id',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function teacher(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'teacher_id');
    }

    public function subject(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Subject::class, 'subject_id');
    }

    public function tutorialVideos(): HasMany
    {
        return $this->hasMany(TutorialVideo::class);
    }

    /**
     * Get progress percentage for the current user.
     */
    public function getUserProgress(?int $userId = null): int
    {
        $userId = $userId ?? auth()->id();
        $total = $this->tutorialVideos()->count();
        if ($total === 0 || !$userId) return 0;
        $completed = $this->tutorialVideos()
            ->whereHas('views', function($q) use ($userId) {
                $q->where('user_id', $userId)->where('is_completed', true);
            })->count();
        return (int) round(($completed / $total) * 100);
    }
}