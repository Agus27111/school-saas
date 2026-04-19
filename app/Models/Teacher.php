<?php

namespace App\Models;

use App\Traits\HasSchool;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Teacher extends Model
{
    use HasSchool, SoftDeletes;

    protected $fillable = ['school_id', 'user_id', 'nip', 'phone', 'specialization', 'max_jp_weekly'];

    public function user() { return $this->belongsTo(User::class); }
    public function subjects() { return $this->belongsToMany(Subject::class, 'teacher_subjects'); }
    public function schedules() { return $this->hasMany(Schedule::class); }
}
