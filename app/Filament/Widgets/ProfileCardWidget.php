<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;

class ProfileCardWidget extends Widget
{
    protected string $view = 'filament.widgets.profile-card-widget';

    protected static ?int $sort = -10;

    protected int | string | array $columnSpan = 'full';

    public function getGreeting(): string
    {
        $hour = now()->hour;
        if ($hour < 11) {
            return 'Selamat Pagi';
        } elseif ($hour < 15) {
            return 'Selamat Siang';
        } elseif ($hour < 18) {
            return 'Selamat Sore';
        } else {
            return 'Selamat Malam';
        }
    }

    public function getUser()
    {
        return Auth::user();
    }

    public function getSpecialization(): ?string
    {
        $user = Auth::user();
        if ($user->hasRole('teacher')) {
            $specialization = $user->teacher?->specialization;
            if (!$specialization && $user->teacher?->subjects->isNotEmpty()) {
                $specialization = $user->teacher->subjects->pluck('name')->first();
            }
            return $specialization ? "Guru $specialization" : "Guru";
        } elseif ($user->hasRole('student')) {
            $class = $user->currentClass();
            return $class ? "Siswa Kelas {$class->name}" : "Siswa";
        }
        
        return $user->roles->pluck('name')->first() ?? 'User';
    }

    public function getAvatarUrl(): string
    {
        $user = Auth::user();
        $avatar = $user->getFilamentAvatarUrl();
        
        if ($avatar) {
            return $avatar . (str_contains($avatar, '?') ? '&' : '?') . 't=' . time();
        }

        return "https://ui-avatars.com/api/?name=" . urlencode($user->name) . "&color=FFFFFF&background=020617";
    }

    public static function canView(): bool
    {
        return Auth::check();
    }
}
