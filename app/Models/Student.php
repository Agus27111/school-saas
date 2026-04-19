<?php

namespace App\Models;

use App\Traits\HasSchool;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use HasSchool, SoftDeletes;

    protected $fillable = ['school_id', 'user_id', 'nis', 'birth_date', 'gender', 'address'];

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
        ];
    }

    public function user() { return $this->belongsTo(User::class); }
    public function classes() { return $this->belongsToMany(Classes::class, 'class_students', 'student_id', 'class_id')->withPivot('academic_year_id')->withTimestamps(); }
}
