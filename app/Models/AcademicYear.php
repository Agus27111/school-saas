<?php

namespace App\Models;

use App\Traits\HasSchool;
use Illuminate\Database\Eloquent\Model;

class AcademicYear extends Model
{
    use HasSchool;

    protected $fillable = ['school_id', 'name', 'start_date', 'end_date', 'is_active'];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function classes() { return $this->hasMany(Classes::class); }
    public function classStudents() { return $this->hasMany(ClassStudent::class); }
    public function schedules() { return $this->hasMany(Schedule::class); }
    public function scheduleSlots() { return $this->hasMany(ScheduleSlot::class); }
    public function classSubjectRequirements() { return $this->hasMany(ClassSubjectRequirement::class); }
}
