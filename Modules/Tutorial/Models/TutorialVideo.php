<?php

namespace Modules\Tutorial\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\Tutorial\Database\Factories\TutorialVideoFactory;

class TutorialVideo extends Model
{
    use HasFactory;

    protected static function boot()
    {
        parent::boot();

        static::saving(function ($model) {
            if ($model->link && str_contains($model->link, '<iframe')) {
                // Extract src attribute using regex
                if (preg_match('/src=["\']([^"\']+)["\']/', $model->link, $matches)) {
                    $model->link = $matches[1];
                }
            }
        });
    }

    /**
     * Create a new factory instance for the model.
     */
    protected static function newFactory()
    {
        return TutorialVideoFactory::new();
    }

    protected $fillable = [
        'tutorial_id',
        'name',
        'link',
        'description',
    ];

    /**
     * Get YouTube video ID from various URL formats
     */
    public function getYouTubeVideoId(): ?string
    {
        if (!$this->link) {
            return null;
        }

        $videoUrl = $this->link;
        
        // Handle different YouTube URL formats
        if (preg_match('/youtube\.com\/embed\/([a-zA-Z0-9_-]{11})/', $videoUrl, $matches)) {
            return $matches[1];
        } elseif (preg_match('/youtube\.com\/watch\?v=([a-zA-Z0-9_-]{11})/', $videoUrl, $matches)) {
            return $matches[1];
        } elseif (preg_match('/youtu\.be\/([a-zA-Z0-9_-]{11})/', $videoUrl, $matches)) {
            return $matches[1];
        }
        
        return null;
    }

    /**
     * Get optimized YouTube embed URL
     */
    public function getYouTubeEmbedUrl(): ?string
    {
        if (!$this->link) {
            return null;
        }

        // Jika link sudah berupa format embed youtube, pastikan enablejsapi=1 selalu ada
        if (str_contains($this->link, 'youtube.com/embed/')) {
            $parsed = parse_url($this->link);
            parse_str($parsed['query'] ?? '', $params);
            $params['enablejsapi'] = '1';
            $query = http_build_query($params);
            $base = $parsed['scheme'] . '://' . $parsed['host'] . $parsed['path'];
            return $base . '?' . $query;
        }

        $videoId = $this->getYouTubeVideoId();
        
        if (!$videoId) {
            return $this->link;
        }
        
        return "https://www.youtube.com/embed/{$videoId}?rel=0&modestbranding=1&showinfo=0&enablejsapi=1";
    }

    public function tutorial(): BelongsTo
    {
        return $this->belongsTo(Tutorial::class);
    }

    /**
     * Get all view records for this video.
     */
    public function views(): HasMany
    {
        return $this->hasMany(TutorialVideoView::class);
    }

    /**
     * Get the view record for a specific user.
     */
    public function viewForUser(?int $userId = null): HasOne
    {
        $userId = $userId ?? auth()->id();
        
        return $this->hasOne(TutorialVideoView::class)->where('user_id', $userId);
    }

    /**
     * Check if the video is completed by a specific user.
     */
    public function isCompletedByUser(?int $userId = null): bool
    {
        $userId = $userId ?? auth()->id();
        
        if (!$userId) {
            return false;
        }

        return $this->views()
            ->where('user_id', $userId)
            ->where('is_completed', true)
            ->exists();
    }

    /**
     * Get view progress for a specific user.
     */
    public function getViewProgressForUser(?int $userId = null): ?TutorialVideoView
    {
        $userId = $userId ?? auth()->id();
        
        if (!$userId) {
            return null;
        }

        return $this->views()->where('user_id', $userId)->first();
    }
}
