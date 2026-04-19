<?php

namespace App\Models;

use App\Traits\HasSchool;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable implements FilamentUser
{
    use HasFactory, Notifiable, HasRoles, \App\Traits\HasSchool;

    protected $fillable = [
        'name',
        'email',
        'photo',
        'password',
        'school_id',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function canAccessPanel(Panel $panel): bool
    {
        if ($this->hasRole('super_admin')) {
            return true;
        }

        $id = $panel->getId();
        
        if ($id === 'super_admin') {
            return $this->hasAnyRole(['super_admin', 'manager', 'teacher', 'student']);
        }
        
        if ($id === 'manager') {
            return $this->hasRole('manager');
        }
        
        if ($id === 'teacher') {
            return $this->hasRole('teacher');
        }
        
        if ($id === 'student') {
            return $this->hasRole('student');
        }
        
        return false;
    }

    public function teacher() { return $this->hasOne(Teacher::class); }
    public function student() { return $this->hasOne(Student::class); }

    public function currentClass(): ?Classes
    {
        $student = $this->student;

        if (! $student) {
            return null;
        }

        $classQuery = $student->classes();

        $activeAcademicYearId = AcademicYear::query()
            ->where('school_id', $this->school_id)
            ->where('is_active', true)
            ->value('id');

        if ($activeAcademicYearId) {
            $classQuery->wherePivot('academic_year_id', $activeAcademicYearId);
        }

        return $classQuery
            ->orderByDesc('class_students.created_at')
            ->first();
    }

    public function getFilamentAvatarUrl(): ?string
    {
        return $this->photo ? Storage::disk('public')->url($this->photo) : null;
    }
}


