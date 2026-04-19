<?php

namespace Modules\TryoutOnline\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\Subject;
use App\Models\User;

class TryoutPackage extends Model
{
    use HasFactory;

    protected $fillable = [
        'teacher_id',
        'subject_id',
        'title',
        'description',
        'access_code',
        'duration_minutes',
        'passing_grade',
        'show_explanation',
        'is_randomized',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'show_explanation' => 'boolean',
        'is_randomized' => 'boolean',
    ];

    /**
     * Get the teacher who owns this package.
     */
    public function teacher(): BelongsTo
    {
        return $this->belongsTo(User::class, 'teacher_id');
    }

    /**
     * Get the subject assigned to this package.
     */
    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    /**
     * Scope to packages owned by a specific teacher.
     */
    public function scopeOwnedByTeacher($query, int $teacherId)
    {
        return $query->where('teacher_id', $teacherId);
    }

    /**
     * Get the questions for the tryout package.
     */
    public function questions(): HasMany
    {
        return $this->hasMany(TryoutQuestion::class)->orderBy('order_number');
    }

    /**
     * Get the user tryouts for the package.
     */
    public function userTryouts(): HasMany
    {
        return $this->hasMany(TryoutUserTryout::class);
    }

    /**
     * Get the rankings for the package.
     */
    public function rankings(): HasMany
    {
        return $this->hasMany(TryoutRanking::class)->orderBy('rank');
    }
}
