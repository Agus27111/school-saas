<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;

class RoleBoardWidget extends Widget
{
    protected string $view = 'filament.widgets.role-board-widget';

    protected int | string | array $columnSpan = 'full';

    //posisi widget paling atas
    protected static ?int $sort = -15;
    //tambahkan block warna pada widget
    protected static ?string $title = 'Role Board';
    protected static ?string $description = 'Role Board';
    protected static ?string $accent = 'from-slate-900 to-slate-700';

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

    public function getAvatarUrl(): string
    {
        $user = Auth::user();
        if (!$user) return '';

        $avatar = $user->getFilamentAvatarUrl();
        
        if ($avatar) {
            return $avatar . (str_contains($avatar, '?') ? '&' : '?') . 't=' . time();
        }

        return "https://ui-avatars.com/api/?name=" . urlencode($user->name) . "&color=FFFFFF&background=020617";
    }

    public function getSpecialization(): ?string
    {
        $user = Auth::user();
        if (!$user) return null;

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

    public function getViewData(): array
    {
        $user = Auth::user();

        $role = match (true) {
            $user?->hasRole('super_admin') => 'Super Admin',
            $user?->hasRole('manager') => 'Kepala Sekolah',
            $user?->hasRole('teacher') => 'Guru',
            $user?->hasRole('student') => 'Siswa',
            default => 'Pengguna',
        };

        $description = match (true) {
            $user?->hasRole('super_admin') => 'Kelola seluruh sekolah, pengguna, dan pantau ringkasan sistem dari satu dashboard.',
            $user?->hasRole('manager') => 'Pantau guru, siswa, kelas, dan progres try out sekolah dari dashboard kepala sekolah.',
            $user?->hasRole('teacher') => 'Kelola paket try out, lihat pengerjaan siswa, dan pantau performa hasil try out.',
            $user?->hasRole('student') => 'Lihat try out yang tersedia, progres pengerjaan, nilai, dan aktivitas belajar Anda.',
            default => 'Dashboard ini menyesuaikan hak akses dan kebutuhan Anda.',
        };

        $data = match (true) {
            $user?->hasRole('super_admin') => [
                'accent' => 'from-slate-800 to-slate-900',
                'from' => '#1e293b', 
                'to' => '#0f172a',    
            ],
            $user?->hasRole('manager') => [
                'accent' => 'from-indigo-600 to-violet-700',
                'from' => '#4f46e5',
                'to' => '#6d28d9',
            ],
            $user?->hasRole('teacher') => [
                'accent' => 'from-amber-500 to-orange-600',
                'from' => '#f59e0b',
                'to' => '#ea580c',
            ],
            $user?->hasRole('student') => [
                'accent' => 'from-emerald-500 to-teal-600',
                'from' => '#10b981',
                'to' => '#0d9488',
            ],
            default => [
                'accent' => 'from-gray-600 to-gray-800',
                'from' => '#4b5563',
                'to' => '#1f2937',
            ],
        };

        return [
            'role' => $role,
            'description' => $description,
            'accent' => $data['accent'],
            'gradient_from' => $data['from'],
            'gradient_to' => $data['to'],
            'name' => $user?->name,
            'greeting' => $this->getGreeting(),
            'avatar_url' => $this->getAvatarUrl(),
            'specialization' => $this->getSpecialization(),
        ];
    }
}
