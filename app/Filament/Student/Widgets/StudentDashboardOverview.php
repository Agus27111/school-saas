<?php

namespace App\Filament\Student\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;
use Modules\TryoutOnline\Models\TryoutPackage;
use Modules\TryoutOnline\Models\TryoutUserTryout;

class StudentDashboardOverview extends StatsOverviewWidget
{
    protected ?string $heading = 'Dashboard Siswa';
 
    protected static ?int $sort = 2;

    public static function canView(): bool
    {
        return Auth::user()?->hasRole('student') ?? false;
    }

    protected function getStats(): array
    {
        $user = Auth::user();

        $availablePackages = TryoutPackage::query()
            ->where('is_active', true)
            ->when($user?->school_id, function ($query) use ($user) {
                $query->whereHas('teacher', function ($teacherQuery) use ($user) {
                    $teacherQuery->where('school_id', $user->school_id);
                });
            }, function ($query) {
                $query->whereRaw('1 = 0');
            });

        $userTryouts = TryoutUserTryout::query()
            ->where('user_id', $user->id);

        $completedTryouts = (clone $userTryouts)
            ->where('status', 'completed');

        $averageScore = (float) $completedTryouts->avg('total_score');

        return [
            Stat::make('TO Tersedia', $availablePackages->count())
                ->description('Paket try out aktif yang bisa dikerjakan')
                ->descriptionIcon('heroicon-m-clipboard-document-list')
                ->color('warning'),
            Stat::make('Sudah Dikerjakan', (clone $userTryouts)->where('status', 'completed')->count())
                ->description('Total try out yang sudah selesai')
                ->descriptionIcon('heroicon-m-check-badge')
                ->color('success'),
            Stat::make('Sedang Berjalan', (clone $userTryouts)->where('status', 'in_progress')->count())
                ->description('Try out yang belum disubmit')
                ->descriptionIcon('heroicon-m-play-circle')
                ->color('info'),
            Stat::make('Rata-rata Nilai', number_format($averageScore, 1) . '%')
                ->description('Rata-rata nilai try out selesai')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color('primary'),
        ];
    }
}
