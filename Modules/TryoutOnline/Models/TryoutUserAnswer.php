<?php

namespace Modules\TryoutOnline\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TryoutUserAnswer extends Model
{
    use HasFactory;

    protected $fillable = [
        'tryout_user_tryout_id',
        'tryout_question_id',
        'tryout_question_option_id',
        'answer_text',
        'is_correct',
        'points_earned',
        'answered_at',
    ];

    protected $casts = [
        'is_correct' => 'boolean',
        'answered_at' => 'datetime',
    ];

    /**
     * Get the user tryout that owns the answer.
     */
    public function userTryout(): BelongsTo
    {
        return $this->belongsTo(TryoutUserTryout::class, 'tryout_user_tryout_id');
    }

    /**
     * Get the question that was answered.
     */
    public function question(): BelongsTo
    {
        return $this->belongsTo(TryoutQuestion::class, 'tryout_question_id');
    }

    /**
     * Get the selected option (for multiple choice).
     */
    public function selectedOption(): BelongsTo
    {
        return $this->belongsTo(TryoutQuestionOption::class, 'tryout_question_option_id');
    }
}