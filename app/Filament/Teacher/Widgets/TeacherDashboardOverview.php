<?php

namespace App\Filament\Teacher\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;
use Modules\TryoutOnline\Models\TryoutPackage;
use Modules\TryoutOnline\Models\TryoutUserTryout;

class TeacherDashboardOverview extends StatsOverviewWidget
{
    protected ?string $heading = 'Dashboard Guru';
 
    protected static ?int $sort = 2;

    public static function canView(): bool
    {
        return Auth::user()?->hasRole('teacher') ?? false;
    }

    protected function getStats(): array
    {
        $user = Auth::user();

        $ownedPackages = TryoutPackage::query()
            ->where('teacher_id', $user->id);

        $tryoutAttempts = TryoutUserTryout::query()
            ->whereHas('tryoutPackage', function ($query) use ($user) {
                $query->where('teacher_id', $user->id);
            });

        $completedAttempts = (clone $tryoutAttempts)
            ->where('status', 'completed');

        $averageScore = (float) $completedAttempts->avg('total_score');

        return [
            Stat::make('Paket TO Saya', $ownedPackages->count())
                ->description('Semua paket try out yang Anda buat')
                ->descriptionIcon('heroicon-m-rectangle-stack')
                ->color('primary'),
            Stat::make('Paket Aktif', (clone $ownedPackages)->where('is_active', true)->count())
                ->description('Paket yang saat ini bisa dikerjakan siswa')
                ->descriptionIcon('heroicon-m-bolt')
                ->color('success'),
            Stat::make('Total Pengerjaan', $tryoutAttempts->count())
                ->description('Semua percobaan siswa pada paket Anda')
                ->descriptionIcon('heroicon-m-document-chart-bar')
                ->color('info'),
            Stat::make('Rata-rata Nilai', number_format($averageScore, 1) . '%')
                ->description((clone $completedAttempts)->count() . ' try out telah diselesaikan')
                ->descriptionIcon('heroicon-m-chart-bar-square')
                ->color('warning'),
        ];
    }
}
