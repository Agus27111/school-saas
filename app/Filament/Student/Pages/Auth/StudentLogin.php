<?php

namespace App\Filament\Student\Pages\Auth;

use App\Models\Student;
use Filament\Auth\Http\Responses\Contracts\LoginResponse;
use Filament\Auth\Pages\Login as BaseLogin;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class StudentLogin extends BaseLogin
{
    /**
     * Override form: ganti field email → NIS
     */
    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                $this->getNisFormComponent(),
                $this->getPasswordFormComponent(),
                $this->getRememberFormComponent(),
            ]);
    }

    protected function getNisFormComponent(): Component
    {
        return TextInput::make('nis')
            ->label('NIS (Nomor Induk Siswa)')
            ->placeholder('Masukkan NIS kamu')
            ->required()
            ->autocomplete('username')
            ->autofocus()
            ->extraInputAttributes(['tabindex' => 1]);
    }

    /**
     * Override authenticate: cari user via students.nis
     */
    public function authenticate(): ?LoginResponse
    {
        $data = $this->form->getState();
        $nis  = trim($data['nis']);
        $password = $data['password'];

        // Cari student berdasarkan NIS
        $student = Student::where('nis', $nis)->with('user')->first();

        if (! $student || ! $student->user) {
            throw ValidationException::withMessages([
                'data.nis' => 'NIS tidak ditemukan. Pastikan NIS yang kamu masukkan benar.',
            ]);
        }

        $user = $student->user;

        // Cek apakah user aktif
        if (property_exists($user, 'is_active') && ! $user->is_active) {
            throw ValidationException::withMessages([
                'data.nis' => 'Akun kamu tidak aktif. Hubungi admin sekolah.',
            ]);
        }

        // Verifikasi password
        if (! Hash::check($password, $user->password)) {
            throw ValidationException::withMessages([
                'data.password' => 'Password yang kamu masukkan salah.',
            ]);
        }

        // Login user
        Auth::login($user, $data['remember'] ?? false);

        session()->regenerate();

        return app(LoginResponse::class);
    }
}
