<?php

namespace App\Providers\Filament;

use App\Filament\Manager\Widgets\ManagerDashboardOverview;
use App\Filament\Pages\Auth\Login;
use App\Filament\Student\Widgets\StudentDashboardOverview;
use App\Filament\Teacher\Widgets\TeacherDashboardOverview;
use App\Models\School;
use App\Filament\Widgets\RoleBoardWidget;
use App\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use App\Filament\Widgets\CheatingMonitoringWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class SuperAdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('super_admin')
            ->path('dashboard')
            ->viteTheme('resources/css/filament/super_admin/theme.css')
            ->login(Login::class)
            ->databaseNotifications()
            ->colors([
                'primary' => Color::Amber,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\\Filament\\Resources')
            ->discoverResources(in: base_path('Modules/TryoutOnline/Filament/Resources'), for: 'Modules\\TryoutOnline\\Filament\\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->discoverPages(in: base_path('Modules/TryoutOnline/Filament/Pages'), for: 'Modules\\TryoutOnline\\Filament\\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->plugins([
                \BezhanSalleh\FilamentShield\FilamentShieldPlugin::make(),
            ])
            ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                RoleBoardWidget::class,
                \App\Filament\Widgets\StatsOverview::class,
                ManagerDashboardOverview::class,
                TeacherDashboardOverview::class,
                StudentDashboardOverview::class,
                CheatingMonitoringWidget::class,
            ])
            ->middleware([
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                AuthenticateSession::class,
                ShareErrorsFromSession::class,
                VerifyCsrfToken::class,
                SubstituteBindings::class,
                DisableBladeIconComponents::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ]);
    }
}
