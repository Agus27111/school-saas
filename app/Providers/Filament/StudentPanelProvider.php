<?php

namespace App\Providers\Filament;

use App\Filament\Student\Pages\Auth\StudentLogin;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\Facades\Blade;
use App\Filament\Student\Widgets\StudentDashboardOverview;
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

class StudentPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('student')
            ->path('student')
            ->brandName('EduHUB')
            ->viteTheme('resources/css/filament/student/theme.css')
            ->login(StudentLogin::class)
            ->colors([
                'primary' => Color::Amber,
            ])
            ->discoverResources(in: app_path('Filament/Student/Resources'), for: 'App\Filament\Student\Resources')
            ->discoverPages(in: app_path('Filament/Student/Pages'), for: 'App\\Filament\\Student\\Pages')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\\Filament\\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->plugins([
                \BezhanSalleh\FilamentShield\FilamentShieldPlugin::make(),
            ])
            ->discoverWidgets(in: app_path('Filament/Student/Widgets'), for: 'App\Filament\Student\Widgets')
            ->widgets([
                RoleBoardWidget::class,
                ScheduleWidget::class,
                StudentDashboardOverview::class,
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
                    :root { --panel-accent: #f59e0b; --panel-accent-rgb: 245,158,11; }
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
                            pill.innerHTML = '<span class=\'role-pill\'>👨‍🎓 Portal Siswa</span>';
                            main.insertBefore(pill, backBtn.nextSibling);
                        }
                    });
                    </script>
                ")
            );
    }
}
