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
            ->discoverResources(in: base_path('Modules/TryoutOnline/Filament/Resources'), for: 'Modules\TryoutOnline\Filament\Resources')
            ->discoverPages(in: base_path('Modules/TryoutOnline/Filament/Pages'), for: 'Modules\TryoutOnline\Filament\Pages')
            ->discoverResources(in: base_path('Modules/Tutorial/Filament/Resources'), for: 'Modules\Tutorial\Filament\Resources')
            ->discoverPages(in: base_path('Modules/Tutorial/Filament/Pages'), for: 'Modules\Tutorial\Filament\Pages')
            ->discoverResources(in: base_path('Modules/Homework/Filament/Resources'), for: 'Modules\Homework\Filament\Resources')
            ->discoverPages(in: base_path('Modules/Homework/Filament/Pages'), for: 'Modules\Homework\Filament\Pages')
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

                            // Demo login button
                            var demoBtn = document.createElement('button');
                            demoBtn.type = 'button';
                            demoBtn.className = 'demo-login-btn';
                            demoBtn.style.cssText = 'width: 100%; margin-top: 1rem; padding: 0.6rem 1rem; background: rgba(59,130,246,0.15); border: 1px solid rgba(59,130,246,0.3); border-radius: 10px; color: #60a5fa; font-size: 0.85rem; font-weight: 500; cursor: pointer; transition: all 0.2s;';
                            demoBtn.innerHTML = '🚀 Masuk Demo Guru';
                            demoBtn.onmouseover = function() { this.style.background = 'rgba(59,130,246,0.25)'; this.style.borderColor = 'rgba(59,130,246,0.5)'; };
                            demoBtn.onmouseout = function() { this.style.background = 'rgba(59,130,246,0.15)'; this.style.borderColor = 'rgba(59,130,246,0.3)'; };
                            demoBtn.onclick = function() {
                                var emailInput = document.querySelector('input[type=\"email\"]') || document.querySelector('input[name=\"email\"]');
                                var passInput = document.querySelector('input[type=\"password\"]');
                                var submitBtn = document.querySelector('button[type=\"submit\"]');

                                if (emailInput && passInput) {
                                    var nativeInputValueSetter = Object.getOwnPropertyDescriptor(window.HTMLInputElement.prototype, 'value').set;
                                    nativeInputValueSetter.call(emailInput, 'guru.matematika.1@smanusantara.sch.id');
                                    emailInput.dispatchEvent(new Event('input', { bubbles: true }));
                                    nativeInputValueSetter.call(passInput, 'password');
                                    passInput.dispatchEvent(new Event('input', { bubbles: true }));

                                    setTimeout(function() {
                                        if (submitBtn) submitBtn.click();
                                    }, 200);
                                }
                            };
                            main.appendChild(demoBtn);
                        }
                    });
                    </script>
                ")
            );
    }
}
