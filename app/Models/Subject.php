<?php

namespace App\Models;

use App\Traits\HasSchool;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Subject extends Model
{
    use HasSchool, SoftDeletes;

    protected $fillable = ['school_id', 'name', 'code', 'default_jp'];

    protected $casts = [
        'default_jp' => 'integer',
    ];

    public function teachers() { return $this->belongsToMany(Teacher::class, 'teacher_subjects'); }
    public function schedules() { return $this->hasMany(Schedule::class); }
    public function classSubjectRequirements() { return $this->hasMany(ClassSubjectRequirement::class); }
}
