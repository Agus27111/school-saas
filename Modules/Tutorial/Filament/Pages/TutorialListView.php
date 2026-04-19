<?php

namespace Modules\Tutorial\Filament\Pages;

use Filament\Pages\Page;
use Filament\Panel;
use UnitEnum;
use BackedEnum;
use Filament\Support\Icons\Heroicon;
use Modules\Tutorial\Models\Tutorial;
use Livewire\WithPagination;

class TutorialListView extends Page
{
    use WithPagination;

    protected string $view = 'tutorial::filament.pages.tutorial-list-view';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::AcademicCap;

    protected static ?string $navigationLabel = 'Tutorial Courses';

    protected static string | UnitEnum | null $navigationGroup = 'Tutorial (LMS)';

    protected static ?int $navigationSort = 2;

    protected $listeners = [
        'navigate-to-tutorial' => 'handleNavigateToTutorial'
    ];
    

    public static function getSlug(?Panel $panel = null): string
    {
        return 'tutorial-list-view';
    }

    /**
     * Override to make navigation active for both list and video view pages.
     */
    public static function getNavigationItemActiveRoutePattern(): string
    {
        $panelId = \Filament\Facades\Filament::getCurrentPanel()->getId();
        return "filament.{$panelId}.pages.tutorial-*";
    }

    public $search = '';
    public $perPage = 12;

    protected $queryString = [
        'search' => ['except' => ''],
        'page' => ['except' => 1],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function getTutorialsProperty()
    {
        $query = Tutorial::where('is_active', true) // Only show active tutorials
            ->with(['tutorialVideos' => function($q) {
                $q->orderBy('created_at');
            }]);

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        return $query->latest()->paginate($this->perPage);
    }

    public function clearSearch()
    {
        $this->search = '';
        $this->resetPage();
    }

    public function viewTutorial($tutorialId)
    {
        $panelPath = \Filament\Facades\Filament::getCurrentPanel()->getPath();
        return redirect("/{$panelPath}/tutorial-video-view?tutorial=" . $tutorialId);
    }

    public function handleNavigateToTutorial($tutorialId)
    {
        return $this->viewTutorial($tutorialId);
    }
}