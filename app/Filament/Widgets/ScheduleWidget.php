<?php

namespace App\Filament\Widgets;

use App\Models\Schedule;
use App\Models\AcademicYear;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ScheduleWidget extends Widget
{
    protected string $view = 'filament.widgets.schedule-widget';

    protected static ?int $sort = -5;

    protected int | string | array $columnSpan = 'full';

    public function getActiveAcademicYear(): ?AcademicYear
    {
        $user = Auth::user();
        if (!$user) return null;

        return AcademicYear::query()
            ->where('school_id', $user->school_id)
            ->where('is_active', true)
            ->first();
    }

    public function getSchedules(): array
    {
        $user = Auth::user();
        if (!$user) return [];

        $activeAcademicYear = $this->getActiveAcademicYear();

        if (!$activeAcademicYear) {
            return [];
        }

        $query = Schedule::query()
            ->where('academic_year_id', $activeAcademicYear->id)
            ->with(['subject', 'teacher.user', 'classes']);

        if ($user->hasRole('teacher')) {
            $teacherId = $user->teacher?->id;
            if (!$teacherId) return [];
            $query->where('teacher_id', $teacherId);
        } elseif ($user->hasRole('student')) {
            $currentClass = $user->currentClass();
            if (!$currentClass) return [];
            $query->where('class_id', $currentClass->id);
        } else {
            return [];
        }

        return $query->orderBy('start_time')
            ->get()
            ->groupBy('day')
            ->toArray();
    }

    public function getCurrentDay(): string
    {
        return Carbon::now()->locale('id')->translatedFormat('l');
    }

    public function getDays(): array
    {
        return ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu', 'Minggu'];
    }

    public static function canView(): bool
    {
        return Auth::check() && (Auth::user()->hasRole('teacher') || Auth::user()->hasRole('student'));
    }
}
