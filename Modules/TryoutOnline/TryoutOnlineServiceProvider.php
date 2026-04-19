<?php

namespace Modules\TryoutOnline;

use Illuminate\Support\ServiceProvider;
use Filament\Facades\Filament;

class TryoutOnlineServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Register any bindings
    }

    public function boot(): void
    {
        // Load migrations
        $this->loadMigrationsFrom(__DIR__.'/Database/Migrations');
        
        // Load views
        $this->loadViewsFrom(__DIR__.'/resources/views', 'tryout-online');
        
        // Register Filament Resources
        if (class_exists(Filament::class)) {
            Filament::serving(function () {
                Filament::registerResources([
                    \Modules\TryoutOnline\Filament\Resources\TryoutPackages\TryoutPackageResource::class,
                ]);
            });
        }
    }
}

