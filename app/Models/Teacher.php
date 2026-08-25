<?php

namespace App\Models;

use App\Traits\HasSchool;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Teacher extends Model
{
    use HasSchool, SoftDeletes;

    protected $fillable = ['school_id', 'user_id', 'nip', 'phone', 'specialization', 'background_subject_id', 'max_jp_weekly'];

    public function user() { return $this->belongsTo(User::class); }
    public function backgroundSubject() { return $this->belongsTo(Subject::class, 'background_subject_id'); }
    public function subjects() { return $this->belongsToMany(Subject::class, 'teacher_subjects'); }
    public function schedules() { return $this->hasMany(Schedule::class); }
    public function classSubjectRequirements() { return $this->hasMany(\App\Models\ClassSubjectRequirement::class); }

    public function getCurrentWorkload(int $academicYearId = null): int
    {
        $academicYearId = $academicYearId ?? \App\Models\AcademicYear::where('school_id', $this->school_id)
            ->where('is_active', true)
            ->value('id');
        
        if (!$academicYearId) return 0;

        return $this->classSubjectRequirements()
            ->where('academic_year_id', $academicYearId)
            ->sum('weekly_jp');
    }

    public function getMaxWorkload(): int
    {
        return $this->max_jp_weekly ?? 24;
    }

    public function getRemainingWorkloadCapacity(int $academicYearId = null): int
    {
        return max(0, $this->getMaxWorkload() - $this->getCurrentWorkload($academicYearId));
    }
}
