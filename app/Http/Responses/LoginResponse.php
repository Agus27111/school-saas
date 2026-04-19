<?php

namespace App\Http\Responses;

use Filament\Facades\Filament;
use Filament\Auth\Http\Responses\Contracts\LoginResponse as LoginResponseContract;
use Illuminate\Http\RedirectResponse;
use Livewire\Features\SupportRedirects\Redirector;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request): RedirectResponse | Redirector
    {
        $user = auth()->user();

        \Illuminate\Support\Facades\Log::info('LoginResponse attempt', [
            'user' => $user->email,
            'roles' => $user->getRoleNames()->toArray(),
        ]);

        if ($user->hasRole('super_admin')) {
            $url = Filament::getPanel('super_admin')->getUrl();
            \Illuminate\Support\Facades\Log::info('Redirecting to super_admin', ['url' => $url]);
            return redirect()->intended($url);
        }

        if ($user->hasRole('manager')) {
            $url = Filament::getPanel('manager')->getUrl();
            \Illuminate\Support\Facades\Log::info('Redirecting to manager', ['url' => $url]);
            return redirect()->intended($url);
        }

        if ($user->hasRole('teacher')) {
            $url = Filament::getPanel('teacher')->getUrl();
            \Illuminate\Support\Facades\Log::info('Redirecting to teacher', ['url' => $url]);
            return redirect()->intended($url);
        }

        if ($user->hasRole('student')) {
            $url = Filament::getPanel('student')->getUrl();
            \Illuminate\Support\Facades\Log::info('Redirecting to student', ['url' => $url]);
            return redirect()->intended($url);
        }

        $url = Filament::getPanel('super_admin')->getUrl();
        \Illuminate\Support\Facades\Log::info('Default redirect to super_admin', ['url' => $url]);
        return redirect()->intended($url);
    }
}
