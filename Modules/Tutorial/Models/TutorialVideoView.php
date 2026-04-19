<?php

namespace Modules\Tutorial\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TutorialVideoView extends Model
{
    protected $fillable = [
        'user_id',
        'tutorial_video_id',
        'is_completed',
        'completed_at',
    ];

    protected function casts(): array
    {
        return [
            'is_completed' => 'boolean',
            'completed_at' => 'datetime',
        ];
    }

    /**
     * Get the user that owns this view record.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the tutorial video that this view record belongs to.
     */
    public function tutorialVideo(): BelongsTo
    {
        return $this->belongsTo(TutorialVideo::class);
    }

    /**
     * Mark the video as completed.
     */
    public function markAsCompleted(): self
    {
        $this->update([
            'is_completed' => true,
            'completed_at' => now(),
        ]);

        return $this;
    }

    /**
     * Get or create a view record for the given user and video.
     */
    public static function getOrCreate(int $userId, int $tutorialVideoId): self
    {
        return self::firstOrCreate(
            [
                'user_id' => $userId,
                'tutorial_video_id' => $tutorialVideoId,
            ],
            [
                'is_completed' => false,
            ]
        );
    }
}
