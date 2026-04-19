# Tryout Online Module — Quick Setup (with notes)

## Initial Setup
1. Create the `Modules` folder at the project root (same level as `app`).
```bash
mkdir -p Modules
```
2. Copy the module into `Modules/TryoutOnline`.

## Composer (PSR-4)
Autoload the module namespace so Composer resolves classes.

File: `composer.json`
```json
{
  "autoload": {
    "psr-4": {
      "Modules\\TryoutOnline\\": "Modules/TryoutOnline/"
    }
  }
}
```
Rebuild autoload:
```bash
composer dump-autoload
```

## Providers
Register the Service Provider so the module's migrations and views load.

File: `bootstrap/providers.php`
```php
<?php

return [
    App\Providers\AppServiceProvider::class,
    App\Providers\Filament\AdminPanelProvider::class,
    Modules\TryoutOnline\TryoutOnlineServiceProvider::class,
];
```

## Admin Panel (Filament)
Discover module resources & pages in the admin panel.

File: `app/Providers/Filament/AdminPanelProvider.php`
```php
->discoverResources(in: base_path('modules/TryoutOnline/Filament/Resources'), for: 'Modules\TryoutOnline\Filament\Resources')
->discoverPages(in: base_path('modules/TryoutOnline/Filament/Pages'), for: 'Modules\TryoutOnline\Filament\Pages')
```
Note: The module also registers resources via `TryoutOnlineServiceProvider` during `Filament::serving`. Avoid duplicates if using both discovery and provider registration.

## Migrations
Module-only:
```bash
php artisan migrate --path=Modules/TryoutOnline/Database/Migrations
```

## Seeder
Seed sample Tryout Online data:
```bash
php artisan db:seed --class="Modules\\TryoutOnline\\Database\\Seeders\\TryoutSeeder"
```

DewaFilament by [dewakoding](https://dewakoding.com)
