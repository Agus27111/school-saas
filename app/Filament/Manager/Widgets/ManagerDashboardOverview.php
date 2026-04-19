<?php

namespace App\Filament\Manager\Widgets;

use App\Models\Classes;
use App\Models\Student;
use App\Models\Teacher;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;
use Modules\TryoutOnline\Models\TryoutPackage;
use Modules\TryoutOnline\Models\TryoutUserTryout;

class ManagerDashboardOverview extends StatsOverviewWidget
{
    protected ?string $heading = 'Dashboard Kepala Sekolah';
 
    protected static ?int $sort = 2;

    public static function canView(): bool
    {
        return Auth::user()?->hasRole('manager') ?? false;
    }

    protected function getStats(): array
    {
        $user = Auth::user();
        $schoolId = $user?->school_id;

        $teachersCount = Teacher::query()->where('school_id', $schoolId)->count();
        $studentsCount = Student::query()->where('school_id', $schoolId)->count();
        $classesCount = Classes::query()->where('school_id', $schoolId)->count();

        $schoolTryoutPackages = TryoutPackage::query()
            ->whereHas('teacher', function ($query) use ($schoolId) {
                $query->where('school_id', $schoolId);
            });

        $completedTryouts = TryoutUserTryout::query()
            ->where('status', 'completed')
            ->whereHas('user', function ($query) use ($schoolId) {
                $query->where('school_id', $schoolId);
            });

        return [
            Stat::make('Total Guru', $teachersCount)
                ->description('Guru terdaftar di sekolah ini')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('primary'),
            Stat::make('Total Siswa', $studentsCount)
                ->description('Siswa aktif di sekolah ini')
                ->descriptionIcon('heroicon-m-users')
                ->color('success'),
            Stat::make('Total Kelas', $classesCount)
                ->description('Kelas yang sudah dibuat')
                ->descriptionIcon('heroicon-m-building-office-2')
                ->color('info'),
            Stat::make('TO Selesai', $completedTryouts->count())
                ->description($schoolTryoutPackages->count() . ' paket try out tersedia di sekolah')
                ->descriptionIcon('heroicon-m-check-circle')
                ->color('warning'),
        ];
    }
}
