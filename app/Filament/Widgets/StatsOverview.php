<?php

namespace App\Filament\Widgets;

use App\Models\School;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Auth;

class StatsOverview extends BaseWidget
{
    protected ?string $heading = 'Dashboard Super Admin';

    protected static ?int $sort = 2;

    public static function canView(): bool
    {
        return Auth::user()?->hasRole('super_admin') ?? false;
    }

    protected function getStats(): array
    {
        return [
            Stat::make('Total Sekolah', School::count())
                ->description('Jumlah sekolah yang terdaftar')
                ->descriptionIcon('heroicon-m-academic-cap')
                ->color('primary'),
            Stat::make('Total User', User::count())
                ->description('Jumlah pengguna di seluruh sistem')
                ->descriptionIcon('heroicon-m-users')
                ->color('success'),
        ];
    }
}
