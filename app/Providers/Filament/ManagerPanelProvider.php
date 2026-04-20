<?php

namespace App\Providers\Filament;

use App\Filament\Manager\Widgets\ManagerDashboardOverview;
use App\Filament\Pages\Auth\Login;
use Filament\View\PanelsRenderHook;
use Illuminate\Support\Facades\Blade;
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
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;

class ManagerPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->id('manager')
            ->path('manager')
            ->brandName('EduHUB')
            ->viteTheme('resources/css/filament/manager/theme.css')
            ->login(Login::class)
            ->colors([
                'primary' => Color::Amber,
            ])
            ->discoverResources(in: app_path('Filament/Manager/Resources'), for: 'App\Filament\Manager\Resources')
            ->discoverResources(in: app_path('Filament/Resources/Users'), for: 'App\Filament\Resources\Users')
            ->discoverPages(in: app_path('Filament/Manager/Pages'), for: 'App\Filament\Manager\Pages')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            ->plugins([
                \BezhanSalleh\FilamentShield\FilamentShieldPlugin::make(),
            ])
            ->discoverWidgets(in: app_path('Filament/Manager/Widgets'), for: 'App\Filament\Manager\Widgets')
            ->widgets([
                RoleBoardWidget::class,
                ManagerDashboardOverview::class,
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
                    :root { --panel-accent: #8b5cf6; --panel-accent-rgb: 139,92,246; }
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
                            pill.innerHTML = '<span class=\'role-pill\'>🏢 Portal Manager</span>';
                            main.insertBefore(pill, backBtn.nextSibling);
                        }
                    });
                    </script>
                ")
            );
    }
}
