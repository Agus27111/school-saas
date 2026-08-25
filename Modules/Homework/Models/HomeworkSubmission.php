<?php

namespace Modules\Homework\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\User;

class HomeworkSubmission extends Model
{
    protected $fillable = ['homework_id', 'student_id', 'submission_path', 'note', 'grade'];

    public function homework(): BelongsTo { return $this->belongsTo(Homework::class); }
    public function student(): BelongsTo { return $this->belongsTo(User::class, 'student_id'); }
}
