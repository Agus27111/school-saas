<?php

namespace Modules\TryoutOnline\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TryoutQuestion extends Model
{
    use HasFactory;

    protected $fillable = [
        'tryout_package_id',
        'question_text',
        'explanation',
        'question_image',
        'question_type',
        'order_number',
        'points',
    ];

    /**
     * Get the tryout package that owns the question.
     */
    public function tryoutPackage(): BelongsTo
    {
        return $this->belongsTo(TryoutPackage::class);
    }

    /**
     * Get the options for the question.
     */
    public function options(): HasMany
    {
        return $this->hasMany(TryoutQuestionOption::class)->orderBy('order_number');
    }

    /**
     * Get the user answers for the question.
     */
    public function userAnswers(): HasMany
    {
        return $this->hasMany(TryoutUserAnswer::class);
    }

    /**
     * Get the correct option for the question.
     */
    public function correctOption()
    {
        return $this->options()->where('is_correct', true)->first();
    }
}