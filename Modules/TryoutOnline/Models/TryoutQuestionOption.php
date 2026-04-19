<?php

namespace Modules\TryoutOnline\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TryoutQuestionOption extends Model
{
    use HasFactory;

    protected $fillable = [
        'tryout_question_id',
        'option_text',
        'is_correct',
        'order_number',
    ];

    protected $casts = [
        'is_correct' => 'boolean',
    ];

    /**
     * Get the question that owns the option.
     */
    public function question(): BelongsTo
    {
        return $this->belongsTo(TryoutQuestion::class, 'tryout_question_id');
    }

    /**
     * Get the user answers that selected this option.
     */
    public function userAnswers(): HasMany
    {
        return $this->hasMany(TryoutUserAnswer::class);
    }
}