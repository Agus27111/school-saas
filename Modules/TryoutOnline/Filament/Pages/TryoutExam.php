<?php

namespace Modules\TryoutOnline\Filament\Pages;

use Filament\Pages\Page;
use UnitEnum;
use BackedEnum;
use Modules\TryoutOnline\Models\TryoutPackage;
use Modules\TryoutOnline\Models\TryoutQuestion;
use Modules\TryoutOnline\Models\TryoutQuestionOption;
use Modules\TryoutOnline\Models\TryoutUserTryout;
use Modules\TryoutOnline\Models\TryoutUserAnswer;
use Filament\Notifications\Notification;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Computed;
use Filament\Facades\Filament;

class TryoutExam extends Page
{
    public static function shouldRegisterNavigation(): bool
    {
        return auth()->user()->hasAnyRole(['super_admin', 'teacher', 'student']);
    }
    protected string $view = 'tryout-online::filament.pages.tryout-exam';

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $navigationLabel = 'Try Out Online';

    protected static string | UnitEnum | null $navigationGroup = 'Try Out';

    protected static ?int $navigationSort = 1;

    protected static ?string $slug = 'tryout-exam';

    protected static ?string $title = 'Try Out Online';

    // Properties untuk exam
    public $packageId = null;
    public $package = null;
    public $questions = [];
    public $currentQuestionIndex = 0;
    public $userAnswers = [];
    public $userTryout = null;
    public $examStarted = false;
    public $examFinished = false;
    public $timeRemaining = 0; // akan diset dari database
    public $showConfirmSubmit = false;
    public $cheatingWarnings = 0;
    public $examLocked = false;
    public $tokenInput = ''; // property baru untuk token

    protected $rules = [
        'userAnswers.*' => 'nullable|exists:tryout_question_options,id',
    ];

    public function mount($package = null)
    {
        if ($package) {
            $this->packageId = $package;
            $this->loadPackage();
        }
    }

    public function loadPackage()
    {
        $this->package = TryoutPackage::with(['questions.options'])
            ->where('id', $this->packageId)
            ->where('is_active', true)
            ->first();

        if (!$this->package) {
            Notification::make()
                ->title('Paket Try Out Tidak Ditemukan')
                ->body('Paket try out yang dipilih tidak tersedia')
                ->danger()
                ->send();
            return redirect(static::getUrl());
        }

        // Set duration dari database (convert menit ke detik)
        $this->timeRemaining = $this->package->duration_minutes * 60;

        // Cek jika sudah ada sesi yang berjalan
        $existingTryout = TryoutUserTryout::where('user_id', Auth::id())
            ->where('tryout_package_id', $this->packageId)
            ->where('status', 'in_progress')
            ->first();

        if ($existingTryout && $existingTryout->question_order) {
            // Jika ada sesi, gunakan urutan yang tersimpan
            $order = $existingTryout->question_order;
            $this->questions = TryoutQuestion::with('options')
                ->where('tryout_package_id', $this->packageId)
                ->findMany($order)
                ->sortBy(fn($q) => array_search($q->id, $order))
                ->values();
        } else {
            // Sesi baru atau tidak diacak
            $query = $this->package->questions()->with('options');
            
            if ($this->package->is_randomized) {
                // Jangan shuffle di sini dulu jika BELUM startExam
                // Tapi kita butuh list pertanyaan untuk inisialisasi userAnswers
                $this->questions = $query->orderBy('order_number')->get();
            } else {
                $this->questions = $query->orderBy('order_number')->get();
            }
        }

        // Initialize user answers array
        foreach ($this->questions as $question) {
            $this->userAnswers[$question->id] = null;
        }
    }


    public function selectPackage($packageId)
    {
        $this->packageId = $packageId;
        $this->tokenInput = ''; // Reset token saat ganti paket
        $this->loadPackage();
    }

    public function startExam()
    {
        if (!$this->package) {
            Notification::make()
                ->title('Pilih Paket Try Out')
                ->body('Silakan pilih paket try out terlebih dahulu')
                ->warning()
                ->send();
            return;
        }

        // Verifikasi token jika diperlukan
        if ($this->package->access_code && $this->tokenInput !== $this->package->access_code) {
            Notification::make()
                ->title('Kode Akses Salah')
                ->body('Kode akses yang Anda masukkan tidak valid.')
                ->danger()
                ->send();
            return;
        }

        // Prevent re-attempt if already completed (unless teacher)
        if (!Auth::user()->hasRole('teacher')) {
            $completedTryout = TryoutUserTryout::where('user_id', Auth::id())
                ->where('tryout_package_id', $this->packageId)
                ->where('status', 'completed')
                ->first();

            if ($completedTryout) {
                Notification::make()
                    ->title('Paket Sudah Dikerjakan')
                    ->body('Anda sudah pernah mengerjakan paket try out ini dan tidak dapat mengulanginya.')
                    ->warning()
                    ->send();
                return;
            }
        }

        // Check if user already has active tryout for this package
        $existingTryout = TryoutUserTryout::where('user_id', Auth::id())
            ->where('tryout_package_id', $this->packageId)
            ->where('status', 'in_progress')
            ->first();

        if ($existingTryout) {
            $this->userTryout = $existingTryout;

            // Calculate remaining time based on started_at
            $startedAt = Carbon::parse($this->userTryout->started_at);
            $totalDurationSeconds = $this->package->duration_minutes * 60;
            $elapsedSeconds = (int) $startedAt->diffInSeconds(now());
            $this->timeRemaining = (int) max(0, $totalDurationSeconds - $elapsedSeconds);

            // If time is up, auto submit
            if ($this->timeRemaining <= 0) {
                $this->timeUp();
                return;
            }

            // Load saved order if exists
            if ($this->userTryout->question_order) {
                $order = $this->userTryout->question_order;
                $this->questions = TryoutQuestion::with('options')
                    ->where('tryout_package_id', $this->packageId)
                    ->findMany($order)
                    ->sortBy(fn($q) => array_search($q->id, $order))
                    ->values();
            }

            // Load existing answers
            $existingAnswers = TryoutUserAnswer::where('tryout_user_tryout_id', $this->userTryout->id)->get();
            foreach ($existingAnswers as $answer) {
                $this->userAnswers[$answer->tryout_question_id] = $answer->tryout_question_option_id;
            }
        } else {
            $currentClassId = Auth::user()?->currentClass()?->id;

            // Generate question order
            $questions = $this->package->questions()->orderBy('order_number')->get();
            $questionIds = $questions->pluck('id')->toArray();
            
            if ($this->package->is_randomized) {
                shuffle($questionIds);
                // Re-sort questions based on shuffled IDs
                $this->questions = $questions->sortBy(fn($q) => array_search($q->id, $questionIds))->values();
            } else {
                $this->questions = $questions;
            }

            // Create new tryout session
            $this->userTryout = TryoutUserTryout::create([
                'user_id' => Auth::id(),
                'tryout_package_id' => $this->packageId,
                'class_id' => $currentClassId,
                'started_at' => now(),
                'status' => 'in_progress',
                'question_order' => $this->package->is_randomized ? $questionIds : null,
            ]);

            // Set full duration for new tryout
            $this->timeRemaining = $this->package->duration_minutes * 60;
        }

        $this->cheatingWarnings = $this->userTryout->cheating_warnings ?? 0;
        $this->examStarted = true;
        $this->currentQuestionIndex = 0;
    }

    public function incrementWarning($reason = 'Tab switch or window blurred')
    {
        if (!$this->userTryout || $this->examFinished) {
            return;
        }

        $this->cheatingWarnings++;
        
        $this->userTryout->update([
            'cheating_warnings' => $this->cheatingWarnings
        ]);

        // Record incident in log table
        $this->userTryout->cheatingLogs()->create([
            'reason' => $reason,
        ]);

        Notification::make()
            ->title('Pelanggaran Terdeteksi!')
            ->body("Aktivitas mencurigakan terdeteksi: {$reason}. Semua aktivitas Anda dicatat oleh sistem.")
            ->danger()
            ->persistent()
            ->send();

        // Notifikasi ke Guru (Database Notification)
        $teacher = $this->package->teacher;
        if ($teacher) {
            Notification::make()
                ->title('Peringatan Kecurangan!')
                ->body("Siswa **" . Auth::user()->name . "** terdeteksi melakukan pelanggaran pada paket: **" . $this->package->title . "**. (Alasan: $reason)")
                ->warning()
                ->sendToDatabase($teacher);
        }
            
        // Optional: uncomment below to auto-submit on first violation
        // $this->submitExam();
    }

    public function goToQuestion($index)
    {
        if ($index >= 0 && $index < count($this->questions)) {
            $this->currentQuestionIndex = $index;
        }
    }

    public function nextQuestion()
    {
        if ($this->currentQuestionIndex < count($this->questions) - 1) {
            $this->currentQuestionIndex++;
        }
    }

    public function previousQuestion()
    {
        if ($this->currentQuestionIndex > 0) {
            $this->currentQuestionIndex--;
        }
    }

    public function selectAnswer($questionId, $optionId)
    {
        $this->userAnswers[$questionId] = $optionId;

        // Save answer to database
        if ($this->userTryout) {
            TryoutUserAnswer::updateOrCreate(
                [
                    'tryout_user_tryout_id' => $this->userTryout->id,
                    'tryout_question_id' => $questionId,
                ],
                [
                    'tryout_question_option_id' => $optionId,
                    'answered_at' => now(),
                ]
            );
        }
    }

    public function confirmSubmit()
    {
        $this->showConfirmSubmit = true;
    }

    public function cancelSubmit()
    {
        $this->showConfirmSubmit = false;
    }

    public function submitExam()
    {
        if (!$this->userTryout) {
            return;
        }

        DB::transaction(function () {
            // Calculate score
            $totalQuestions = $this->questions->count();
            $correctAnswers = 0;

            foreach ($this->questions as $question) {
                $userAnswerId = $this->userAnswers[$question->id] ?? null;
                if ($userAnswerId) {
                    $correctOption = $question->options()->where('is_correct', true)->first();
                    if ($correctOption && $correctOption->id == $userAnswerId) {
                        $correctAnswers++;
                    }
                }
            }

            $score = $totalQuestions ? (($correctAnswers / $totalQuestions) * 100) : 0;

            // Update tryout session
            $this->userTryout->update([
                'finished_at' => now(),
                'total_score' => $score,
                'status' => 'completed',
            ]);
        });

        $this->examFinished = true;
        $this->showConfirmSubmit = false;

        // Dispatch events to unlock exam
        $this->dispatch('exam-finished');
        $this->dispatch('unlock-exam');

        Notification::make()
            ->title('Try Out Selesai')
            ->body('Try out berhasil diselesaikan dengan skor: ' . number_format($this->userTryout->total_score, 1) . '%')
            ->success()
            ->send();
    }

    public function timeUp()
    {
        // Auto submit when time is up
        $this->submitExam();
    }

    public function resetExam()
    {
        $this->examStarted = false;
        $this->examFinished = false;
        $this->currentQuestionIndex = 0;
        $this->userAnswers = [];
        $this->userTryout = null;
        $this->showConfirmSubmit = false;

        if ($this->package) {
            // Reset duration dari database
            $this->timeRemaining = $this->package->duration_minutes * 60;
            foreach ($this->questions as $question) {
                $this->userAnswers[$question->id] = null;
            }
        }
    }

    #[Computed]
    public function getCurrentQuestionProperty()
    {
        return $this->questions[$this->currentQuestionIndex] ?? null;
    }

    #[Computed]
    public function getAnsweredQuestionsCountProperty()
    {
        return collect($this->userAnswers)->filter()->count();
    }

    #[Computed]
    public function getProgressPercentageProperty()
    {
        if (empty($this->questions)) {
            return 0;
        }
        return count($this->questions) ? ($this->answeredQuestionsCount / count($this->questions)) * 100 : 0;
    }

    #[Computed]
    public function getCorrectAnswersCountProperty()
    {
        $correctCount = 0;
        foreach ($this->questions as $question) {
            $userAnswerId = $this->userAnswers[$question->id] ?? null;
            if ($userAnswerId) {
                $correctOption = $question->options()->where('is_correct', true)->first();
                if ($correctOption && $correctOption->id == $userAnswerId) {
                    $correctCount++;
                }
            }
        }
        return $correctCount;
    }

    #[Computed]
    public function getAvailablePackagesProperty()
    {
        $query = TryoutPackage::where('is_active', true);
        $user = Auth::user();

        if ($user->hasRole('super_admin')) {
            // See all
        } elseif ($user->hasRole('teacher')) {
            $query->where('teacher_id', $user->id);
        } elseif ($user->hasRole('manager') || $user->hasRole('student')) {
            if ($user->school_id) {
                $query->whereHas('teacher', function ($q) use ($user) {
                    $q->where('school_id', $user->school_id);
                });
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        return $query->with('subject')->orderBy('title')->get();
    }
}
