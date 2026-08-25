<?php

namespace App\Filament\Pages\Auth;

use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Actions\Action;
use Filament\Facades\Filament;
use Illuminate\Support\Facades\Auth;
use DanHarrin\LivewireRateLimiting\Exceptions\TooManyRequestsException;

class Login extends BaseLogin
{
    protected function getFormActions(): array
    {
        return [
            $this->getAuthenticateFormAction(),
        ];
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('demoLogin')
                ->action(function (array $arguments) {
                    $role = $arguments['role'] ?? null;
                    $credentials = $this->getDemoCredentials($role);
                    if ($credentials && Auth::attempt($credentials)) {
                        session()->regenerate();
                        redirect()->intended(Filament::getUrl());
                    }
                }),
        ];
    }

    protected function getDemoCredentials(string $role): ?array
    {
        $demoAccounts = [
            'manager' => [
                'email' => 'manager@smanusantara.sch.id',
                'password' => 'password',
            ],
            'teacher' => [
                'email' => 'guru.matematika.1@smanusantara.sch.id',
                'password' => 'password',
            ],
            'student' => [
                'email' => 'siswa10001@smanusantara.sch.id',
                'password' => 'password',
            ],
        ];

        return $demoAccounts[$role] ?? null;
    }
}

