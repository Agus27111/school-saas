<?php

namespace Modules\Tutorial\Filament\Pages;

use Filament\Pages\Page;
use Filament\Panel;
use UnitEnum;
use BackedEnum;
use Filament\Support\Icons\Heroicon;
use Filament\Notifications\Notification;
use Modules\Tutorial\Models\Tutorial;
use Modules\Tutorial\Models\TutorialVideo;
use Modules\Tutorial\Models\TutorialVideoView as TutorialVideoViewModel;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class TutorialVideoView extends Page
{
    protected string $view = 'tutorial::filament.pages.tutorial-video-view';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::PlayCircle;

    protected static ?string $navigationLabel = 'Video Player';

    protected static string | UnitEnum | null $navigationGroup = 'Tutorial (LMS)';

    protected static ?int $navigationSort = 2;

    protected static bool $shouldRegisterNavigation = false;

    public static function getNavigationBadge(): ?string
    {
        return null;
    }

    public static function shouldRegisterNavigation(): bool
    {
        return false;
    }

    public Tutorial $tutorial;
    public ?TutorialVideo $currentVideo = null;
    public $videoProgress = [];
    public $completedVideoIds = [];

    public function mount()
    {
        try {
            // Ambil dari query string
            $tutorialId = request()->query('tutorial');
            $videoId = request()->query('video');
            
            if (!$tutorialId) {
                abort(404, 'Tutorial ID is required');
            }

            $this->tutorial = Tutorial::with(['tutorialVideos' => function($q) {
                $q->orderBy('created_at');
            }])->findOrFail($tutorialId);

            if ($videoId) {
                // Cari video dengan ID tersebut dalam tutorial ini
                $this->currentVideo = $this->tutorial->tutorialVideos()->find($videoId);
                
                // Jika video tidak ditemukan dalam tutorial ini, ambil video pertama
                if (!$this->currentVideo) {
                    $this->currentVideo = $this->tutorial->tutorialVideos()->first();
                }
            } else {
                $this->currentVideo = $this->tutorial->tutorialVideos()->first();
            }

            if (!$this->currentVideo) {
                throw new ModelNotFoundException('No videos found for this tutorial');
            }

            // Load completed videos from database
            $this->loadCompletedVideos();

        } catch (ModelNotFoundException $e) {
            abort(404, 'Tutorial or video not found: ' . $e->getMessage());
        }
    }

    /**
     * Load completed videos from database for current user.
     */
    protected function loadCompletedVideos(): void
    {
        if (!auth()->check()) {
            return;
        }

        $videoIds = $this->tutorial->tutorialVideos->pluck('id')->toArray();
        
        $completedViews = TutorialVideoViewModel::where('user_id', auth()->id())
            ->whereIn('tutorial_video_id', $videoIds)
            ->where('is_completed', true)
            ->pluck('tutorial_video_id')
            ->toArray();

        $this->completedVideoIds = $completedViews;
        
        // Also populate videoProgress for compatibility
        foreach ($completedViews as $videoId) {
            $this->videoProgress[$videoId] = true;
        }
    }

    public static function getSlug(?Panel $panel = null): string
    {
        return 'tutorial-video-view';
    }

    public function selectVideo($videoId)
    {
        $this->currentVideo = $this->tutorial->tutorialVideos()->findOrFail($videoId);
        
        $this->dispatch('video-changed');

        // Update URL without page reload
        $this->js("
            const url = new URL(window.location);
            url.searchParams.set('tutorial', {$this->tutorial->id});
            url.searchParams.set('video', {$this->currentVideo->id});
            window.history.pushState({}, '', url);
        ");
    }

    public function getNextVideo()
    {
        $videos = $this->tutorial->tutorialVideos;
        $currentIndex = $videos->search(function($video) {
            return $video->id === $this->currentVideo->id;
        });

        if ($currentIndex !== false && $currentIndex < $videos->count() - 1) {
            return $videos[$currentIndex + 1];
        }

        return null;
    }

    public function getPreviousVideo()
    {
        $videos = $this->tutorial->tutorialVideos;
        $currentIndex = $videos->search(function($video) {
            return $video->id === $this->currentVideo->id;
        });

        if ($currentIndex !== false && $currentIndex > 0) {
            return $videos[$currentIndex - 1];
        }

        return null;
    }

    public function playNextVideo()
    {
        $nextVideo = $this->getNextVideo();
        if ($nextVideo) {
            $this->selectVideo($nextVideo->id);
        }
    }

    public function playPreviousVideo()
    {
        $previousVideo = $this->getPreviousVideo();
        if ($previousVideo) {
            $this->selectVideo($previousVideo->id);
        }
    }

    public function markAndNext($videoId)
    {
        $this->markVideoAsCompleted($videoId);
        
        $nextVideo = $this->getNextVideo();
        if ($nextVideo) {
            $this->selectVideo($nextVideo->id);
        } else {
            Notification::make()
                ->title('Selamat!')
                ->body('Anda telah menyelesaikan semua video di tutorial ini.')
                ->success()
                ->send();
        }
    }

    public function markVideoAsCompleted($videoId)
    {
        if (!auth()->check()) {
            Notification::make()
                ->title('Login diperlukan')
                ->body('Silakan login untuk menyimpan progress Anda.')
                ->warning()
                ->send();
            return;
        }

        // Save to database
        $viewRecord = TutorialVideoViewModel::getOrCreate(auth()->id(), $videoId);
        $viewRecord->markAsCompleted();

        // Update local state
        $this->videoProgress[$videoId] = true;
        $this->completedVideoIds[] = $videoId;
        $this->completedVideoIds = array_unique($this->completedVideoIds);

        Notification::make()
            ->title('Video selesai!')
            ->body('Progress Anda telah disimpan.')
            ->success()
            ->send();
    }

    /**
     * Unmark video as completed (toggle).
     */
    public function unmarkVideoAsCompleted($videoId)
    {
        if (!auth()->check()) {
            return;
        }

        $viewRecord = TutorialVideoViewModel::where('user_id', auth()->id())
            ->where('tutorial_video_id', $videoId)
            ->first();

        if ($viewRecord) {
            $viewRecord->update([
                'is_completed' => false,
                'completed_at' => null,
            ]);
        }

        // Update local state
        unset($this->videoProgress[$videoId]);
        $this->completedVideoIds = array_filter($this->completedVideoIds, fn($id) => $id != $videoId);

        Notification::make()
            ->title('Status diperbarui')
            ->body('Video ditandai sebagai belum selesai.')
            ->info()
            ->send();
    }

    /**
     * Toggle video completion status.
     */
    public function toggleVideoCompletion($videoId)
    {
        if (in_array($videoId, $this->completedVideoIds)) {
            $this->unmarkVideoAsCompleted($videoId);
        } else {
            $this->markVideoAsCompleted($videoId);
        }
    }

    /**
     * Check if a video is completed.
     */
    public function isVideoCompleted($videoId): bool
    {
        return in_array($videoId, $this->completedVideoIds);
    }

    public function getCompletedVideosCount()
    {
        return count($this->completedVideoIds);
    }

    public function getProgressPercentage()
    {
        $totalVideos = $this->tutorial->tutorialVideos->count();
        $completedVideos = $this->getCompletedVideosCount();
        
        return $totalVideos > 0 ? round(($completedVideos / $totalVideos) * 100) : 0;
    }
}