<?php

namespace App\Providers\Filament;

use App\Filament\Pages\Auth\Login;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\Facades\Blade;
use App\Filament\Teacher\Widgets\TeacherDashboardOverview;
use App\Filament\Teacher\Widgets\TutorialProgressWidget;
use App\Filament\Widgets\CheatingMonitoringWidget;
use App\Filament\Widgets\RoleBoardWidget;
use App\Filament\Widgets\ScheduleWidget;
use App\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class TeacherPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('teacher')
            ->path('teacher')
            ->brandName('EduHUB')
            ->viteTheme('resources/css/filament/teacher/theme.css')
            ->login(Login::class)
            ->databaseNotifications()
            ->colors([
                'primary' => Color::Amber,
            ])
            ->discoverResources(in: app_path('Filament/Teacher/Resources'), for: 'App\Filament\Teacher\Resources')
            ->discoverPages(in: app_path('Filament/Teacher/Pages'), for: 'App\Filament\Teacher\Pages')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->plugins([
                \BezhanSalleh\FilamentShield\FilamentShieldPlugin::make(),
            ])
            ->discoverWidgets(in: app_path('Filament/Teacher/Widgets'), for: 'App\Filament\Teacher\Widgets')
            ->widgets([
                RoleBoardWidget::class,
                ScheduleWidget::class,
                TeacherDashboardOverview::class,
                CheatingMonitoringWidget::class,
                TutorialProgressWidget::class,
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
            ])
            ->discoverResources(in: base_path('modules/TryoutOnline/Filament/Resources'), for: 'Modules\TryoutOnline\Filament\Resources')
            ->discoverPages(in: base_path('modules/TryoutOnline/Filament/Pages'), for: 'Modules\TryoutOnline\Filament\Pages')
            ->discoverResources(in: base_path('modules/Tutorial/Filament/Resources'), for: 'Modules\Tutorial\Filament\Resources')
            ->discoverPages(in: base_path('modules/Tutorial/Filament/Pages'), for: 'Modules\Tutorial\Filament\Pages')
            ->renderHook(
                PanelsRenderHook::HEAD_END,
                fn () => Blade::render("
                    <style>
                    :root { --panel-accent: #3b82f6; --panel-accent-rgb: 59,130,246; }
                    </style>
                ") . view('filament.auth.login-theme')->render()
            )
            ->renderHook(
                PanelsRenderHook::BODY_START,
                fn () => Blade::render("
                    <script>
                    document.addEventListener('DOMContentLoaded', function(){
                        var main = document.querySelector('.fi-simple-main');
                        if (main && !document.getElementById('back-to-home')) {
                            var backBtn = document.createElement('a');
                            backBtn.id = 'back-to-home';
                            backBtn.href = '/';
                            backBtn.innerHTML = '<svg fill=\'none\' viewBox=\'0 0 24 24\' stroke=\'currentColor\' stroke-width=\'2\'><path stroke-linecap=\'round\' stroke-linejoin=\'round\' d=\'M10 19l-7-7m0 0l7-7m-7 7h18\'/></svg> Kembali ke Portal';
                            main.insertBefore(backBtn, main.firstChild);
                            var pill = document.createElement('div');
                            pill.className = 'role-pill-wrap';
                            pill.innerHTML = '<span class=\'role-pill\'>👨‍🏫 Portal Guru</span>';
                            main.insertBefore(pill, backBtn.nextSibling);
                        }
                    });
                    </script>
                ")
            );
    }
}
