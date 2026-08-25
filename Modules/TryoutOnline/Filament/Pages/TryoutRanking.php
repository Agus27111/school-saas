<?php

namespace Modules\TryoutOnline\Filament\Pages;

use Filament\Pages\Page;
use UnitEnum;
use BackedEnum;
use Modules\TryoutOnline\Models\TryoutPackage;
use Modules\TryoutOnline\Models\TryoutUserTryout;
use Illuminate\Support\Facades\Auth;

class TryoutRanking extends Page
{
    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()->hasAnyRole(['super_admin', 'teacher', 'student']);
    }
    protected string $view = 'tryout-online::filament.pages.tryout-ranking';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-trophy';

    protected static ?string $navigationLabel = 'Ranking';

    protected static string | UnitEnum | null $navigationGroup = 'Try Out';

    protected static ?int $navigationSort = 3;

    protected static ?string $slug = 'tryout-ranking';

    protected static ?string $title = 'Ranking Try Out';

    public $selectedPackageId = null;
    public $selectedClassId = null;

    public function mount()
    {
        // Default ke paket pertama yang memang tersedia untuk user saat ini.
        $firstPackage = $this->availablePackages->first();
        if ($firstPackage) {
            $this->selectedPackageId = $firstPackage->id;
        }
    }

    public function selectPackage($packageId)
    {
        $this->selectedPackageId = $packageId;
        $this->selectedClassId = null; // Reset class filter when package changes
    }

    public function selectClass($classId)
    {
        $this->selectedClassId = $classId;
    }

    public function getAvailablePackagesProperty()
    {
        $user = Auth::user();
        $query = TryoutPackage::where('is_active', true);

        if ($user->hasRole('super_admin')) {
            // See all
        } elseif ($user->hasRole('teacher')) {
            $query->where('teacher_id', $user->id);
        } elseif ($user->hasRole('manager') || $user->hasRole('student')) {
            if ($user->school_id) {
                $query->whereHas('teacher', function ($q) use ($user) {
                    $q->where('school_id', $user->school_id);
                });
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        if ($user->hasRole('student')) {
            $currentClassId = $user->currentClass()?->id;

            if (! $currentClassId) {
                return collect();
            }

            $query->whereHas('userTryouts', function ($q) use ($user, $currentClassId) {
                $q->where('status', 'completed')
                    ->where('class_id', $currentClassId)
                    ->whereHas('user', function ($userQuery) use ($user) {
                        $userQuery->where('school_id', $user->school_id);
                    });
            });
        }

        return $query->with('subject')->orderBy('title')->get();
    }

    public function getAvailableClassesProperty()
    {
        $user = Auth::user();
        if (!$user->school_id) {
            return collect();
        }

        return \App\Models\Classes::where('school_id', $user->school_id)
            ->orderBy('grade')
            ->orderBy('name')
            ->get();
    }

    public function getSelectedPackageProperty()
    {
        if (!$this->selectedPackageId) {
            return null;
        }
        return TryoutPackage::find($this->selectedPackageId);
    }

    public function getRankingsProperty()
    {
        if (!$this->selectedPackageId) {
            return collect();
        }

        $user = Auth::user();

        $query = TryoutUserTryout::with('user')
            ->where('tryout_package_id', $this->selectedPackageId)
            ->where('status', 'completed')
            ->whereHas('user', function ($q) {
                $q->whereDoesntHave('roles', function ($rq) {
                    $rq->where('name', 'teacher');
                });
            });

        if ($user->hasRole('super_admin')) {
            // See all
        } elseif ($user->hasRole('teacher')) {
            // Optional: teachers might want to see all who took their package in the school
            // But per request "hanya milik guru itu sendiri", usually means their own packages
            // The query already filters by selectedPackageId (which they only saw if they own it or are admin/manager/student)
            // So we just ensure school context if not admin
            if ($user->school_id) {
                $query->whereHas('user', function ($q) use ($user) {
                    $q->where('school_id', $user->school_id);
                });
            }
        } elseif ($user->hasRole('manager')) {
            if ($user->school_id) {
                $query->whereHas('user', function ($q) use ($user) {
                    $q->where('school_id', $user->school_id);
                });
            } else {
                $query->whereRaw('1 = 0');
            }
        } elseif ($user->hasRole('student')) {
            $currentUserTryout = TryoutUserTryout::query()
                ->where('tryout_package_id', $this->selectedPackageId)
                ->where('user_id', $user->id)
                ->where('status', 'completed')
                ->orderByDesc('total_score')
                ->orderBy('finished_at')
                ->first();

            $classId = $currentUserTryout?->class_id ?? $user->currentClass()?->id;

            if ($user->school_id && $classId) {
                $query->where('class_id', $classId)
                    ->whereHas('user', function ($userQuery) use ($user) {
                        $userQuery->where('school_id', $user->school_id);
                    });
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        if ($this->selectedClassId) {
            $query->where('class_id', $this->selectedClassId);
        }

        return $query->orderByDesc('total_score')
            ->orderBy('finished_at')
            ->get()
            ->map(function ($tryout, $index) {
                $tryout->rank = $index + 1;
                return $tryout;
            });
    }

    public function getCurrentUserRankProperty()
    {
        if (!$this->selectedPackageId) {
            return null;
        }

        $userId = Auth::id();
        $rankings = $this->rankings;

        return $rankings->first(function ($tryout) use ($userId) {
            return $tryout->user_id == $userId;
        });
    }

    public function getCurrentUserBestTryoutProperty()
    {
        if (!$this->selectedPackageId) {
            return null;
        }

        return TryoutUserTryout::where('tryout_package_id', $this->selectedPackageId)
            ->where('user_id', Auth::id())
            ->where('status', 'completed')
            ->orderByDesc('total_score')
            ->first();
    }
}
