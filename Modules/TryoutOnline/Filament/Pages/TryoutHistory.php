<?php

namespace Modules\TryoutOnline\Filament\Pages;

use Filament\Pages\Page;
use UnitEnum;
use BackedEnum;
use Modules\TryoutOnline\Models\TryoutPackage;
use Modules\TryoutOnline\Models\TryoutQuestion;
use Modules\TryoutOnline\Models\TryoutUserAnswer;
use Modules\TryoutOnline\Models\TryoutUserTryout;
use Illuminate\Support\Facades\Auth;

class TryoutHistory extends Page
{
    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()->hasAnyRole(['super_admin', 'teacher', 'student']);
    }
    protected string $view = 'tryout-online::filament.pages.tryout-history';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationLabel = 'Riwayat';

    protected static string | UnitEnum | null $navigationGroup = 'Try Out';

    protected static ?int $navigationSort = 2;

    protected static ?string $slug = 'tryout-history';

    protected static ?string $title = 'Riwayat Try Out';

    public $selectedTryoutId = null;
    public $showReview = false;

    public function mount()
    {
        // Default ke tryout terakhir user
        $lastTryout = TryoutUserTryout::where('user_id', Auth::id())
            ->where('status', 'completed')
            ->orderByDesc('finished_at')
            ->first();
            
        if ($lastTryout) {
            $this->selectedTryoutId = $lastTryout->id;
        }
    }

    public function selectTryout($tryoutId)
    {
        $this->selectedTryoutId = $tryoutId;
        $this->showReview = false;
    }

    public function viewReview()
    {
        $this->showReview = true;
    }

    public function backToHistory()
    {
        $this->showReview = false;
    }

    public function getUserTryoutsProperty()
    {
        return TryoutUserTryout::with('tryoutPackage')
            ->where('user_id', Auth::id())
            ->where('status', 'completed')
            ->orderByDesc('finished_at')
            ->get();
    }

    public function getSelectedTryoutProperty()
    {
        if (!$this->selectedTryoutId) {
            return null;
        }
        return TryoutUserTryout::with(['tryoutPackage.questions.options', 'userAnswers.selectedOption', 'userAnswers.question'])
            ->find($this->selectedTryoutId);
    }

    public function getReviewDataProperty()
    {
        if (!$this->selectedTryout) {
            return collect();
        }

        $tryout = $this->selectedTryout;
        $order = $tryout->question_order;
        
        if ($order) {
            $questions = TryoutQuestion::with('options')
                ->where('tryout_package_id', $tryout->tryout_package_id)
                ->findMany($order)
                ->sortBy(fn($q) => array_search($q->id, $order))
                ->values();
        } else {
            $questions = $tryout->tryoutPackage->questions()->with('options')->orderBy('order_number')->get();
        }
        
        $userAnswers = $tryout->userAnswers->keyBy('tryout_question_id');

        return $questions->map(function ($question) use ($userAnswers) {
            $userAnswer = $userAnswers->get($question->id);
            $correctOption = $question->options->where('is_correct', true)->first();
            $selectedOption = $userAnswer ? $question->options->where('id', $userAnswer->tryout_question_option_id)->first() : null;
            
            return [
                'question' => $question,
                'options' => $question->options,
                'selected_option_id' => $userAnswer?->tryout_question_option_id,
                'selected_option' => $selectedOption,
                'correct_option' => $correctOption,
                'is_correct' => $selectedOption && $correctOption && $selectedOption->id === $correctOption->id,
                'is_answered' => $userAnswer !== null,
                'explanation' => $question->explanation,
            ];
        });
    }

    public function getStatisticsProperty()
    {
        if (!$this->selectedTryout) {
            return null;
        }

        $reviewData = $this->reviewData;
        $totalQuestions = $reviewData->count();
        $answeredQuestions = $reviewData->where('is_answered', true)->count();
        $correctAnswers = $reviewData->where('is_correct', true)->count();
        $wrongAnswers = $answeredQuestions - $correctAnswers;
        $unanswered = $totalQuestions - $answeredQuestions;

        return [
            'total' => $totalQuestions,
            'answered' => $answeredQuestions,
            'correct' => $correctAnswers,
            'wrong' => $wrongAnswers,
            'unanswered' => $unanswered
        ];
    }
}

