<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ClassStudent extends Model
{
    protected $fillable = ['class_id', 'student_id', 'academic_year_id'];

    public function classes() { return $this->belongsTo(Classes::class, 'class_id'); }
    public function student() { return $this->belongsTo(Student::class); }
    public function academicYear() { return $this->belongsTo(AcademicYear::class); }
}
