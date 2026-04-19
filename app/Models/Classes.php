<?php

namespace App\Models;

use App\Traits\HasSchool;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Classes extends Model
{
    use HasSchool, SoftDeletes;

    protected $fillable = ['school_id', 'academic_year_id', 'name', 'grade', 'homeroom_teacher_id'];

    public function academicYear() { return $this->belongsTo(AcademicYear::class); }
    public function homeroomTeacher() { return $this->belongsTo(Teacher::class, 'homeroom_teacher_id'); }
    public function classStudents() { return $this->hasMany(ClassStudent::class, 'class_id'); }
    public function students() { return $this->belongsToMany(Student::class, 'class_students', 'class_id', 'student_id')->withPivot('academic_year_id')->withTimestamps(); }
    public function schedules() { return $this->hasMany(Schedule::class, 'class_id'); }
    public function subjectRequirements() { return $this->hasMany(ClassSubjectRequirement::class, 'class_id'); }
}
