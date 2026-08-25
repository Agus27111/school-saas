<?php

namespace Modules\Homework\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Models\User;
use App\Models\Classes;

class Homework extends Model
{
    protected $table = 'homeworks';

    protected $fillable = ['teacher_id', 'class_id', 'title', 'description', 'due_date', 'attachment_path'];

    public function teacher(): BelongsTo { return $this->belongsTo(User::class, 'teacher_id'); }
    public function classroom(): BelongsTo { return $this->belongsTo(Classes::class, 'class_id'); }
    public function submissions(): HasMany { return $this->hasMany(HomeworkSubmission::class); }
}
