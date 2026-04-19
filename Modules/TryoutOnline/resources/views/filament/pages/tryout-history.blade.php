<x-filament-panels::page>
    <style>
        .correct-answer {
            background: linear-gradient(135deg, #dcfce7 0%, #bbf7d0 100%);
            border-color: #22c55e;
        }

        .dark .correct-answer {
            background: linear-gradient(135deg, #14532d40 0%, #16a34a20 100%);
        }

        .wrong-answer {
            background: linear-gradient(135deg, #fee2e2 0%, #fecaca 100%);
            border-color: #ef4444;
        }

        .dark .wrong-answer {
            background: linear-gradient(135deg, #7f1d1d40 0%, #dc262620 100%);
        }

        .unanswered {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            border-color: #f59e0b;
        }

        .dark .unanswered {
            background: linear-gradient(135deg, #78350f40 0%, #d9770620 100%);
        }
    </style>

    <div class="space-y-6">
        @if (!$showReview)
            {{-- History List View --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                {{-- Tryout List --}}
                <div class="lg:col-span-1">
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Riwayat Try Out</h3>

                        @if ($this->userTryouts->count() > 0)
                            <div class="space-y-3 max-h-[500px] overflow-y-auto">
                                @foreach ($this->userTryouts as $tryout)
                                    <div wire:click="selectTryout({{ $tryout->id }})"
                                        class="p-4 rounded-lg border-2 cursor-pointer transition-all duration-200 {{ $selectedTryoutId == $tryout->id ? 'border-orange-500 bg-orange-50 dark:bg-orange-900/20' : 'border-gray-200 dark:border-gray-600 hover:border-orange-300' }}">
                                        <div class="flex items-start justify-between mb-2">
                                            <h4 class="font-medium text-gray-900 dark:text-white text-sm">
                                                {{ $tryout->tryoutPackage->title }}</h4>
                                            <span
                                                class="px-2 py-0.5 text-xs rounded-full {{ $tryout->total_score >= $tryout->tryoutPackage->passing_grade ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' }}">
                                                {{ number_format($tryout->total_score, 1) }}%
                                            </span>
                                        </div>
                                        <p class="text-xs text-gray-500 dark:text-gray-400">
                                            {{ $tryout->finished_at->format('d M Y, H:i') }}
                                        </p>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8">
                                <svg class="mx-auto w-12 h-12 text-gray-400 mb-3" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <p class="text-gray-500 dark:text-gray-400 text-sm">Belum ada riwayat try out</p>
                                <a href="{{ \Modules\TryoutOnline\Filament\Pages\TryoutExam::getUrl() }}"
                                    class="mt-3 inline-block text-orange-500 hover:text-orange-600 text-sm font-medium">
                                    Mulai Try Out
                                </a>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Detail View --}}
                <div class="lg:col-span-2">
                    @if ($this->selectedTryout)
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                            {{-- Header --}}
                            <div class="flex items-start justify-between mb-6">
                                <div>
                                    <h2 class="text-xl font-bold text-gray-900 dark:text-white">
                                        {{ $this->selectedTryout->tryoutPackage->title }}</h2>
                                    <p class="text-gray-600 dark:text-gray-400 text-sm">
                                        {{ $this->selectedTryout->finished_at->format('d M Y, H:i') }}</p>
                                </div>
                                <div class="text-right">
                                    @php
                                        $passed =
                                            $this->selectedTryout->total_score >=
                                            $this->selectedTryout->tryoutPackage->passing_grade;
                                    @endphp
                                    <div class="text-3xl font-bold {{ $passed ? 'text-green-600' : 'text-red-600' }}">
                                        {{ number_format($this->selectedTryout->total_score, 1) }}%
                                    </div>
                                    <span
                                        class="px-3 py-1 text-sm rounded-full {{ $passed ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' }}">
                                        {{ $passed ? 'LULUS' : 'TIDAK LULUS' }}
                                    </span>
                                </div>
                            </div>

                            {{-- Statistics --}}
                            @if ($this->statistics)
                                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                                    <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 text-center">
                                        <div class="text-2xl font-bold text-gray-900 dark:text-white">
                                            {{ $this->statistics['total'] }}</div>
                                        <div class="text-xs text-gray-600 dark:text-gray-400">Total Soal</div>
                                    </div>
                                    <div class="bg-green-50 dark:bg-green-900/30 rounded-lg p-4 text-center">
                                        <div class="text-2xl font-bold text-green-600 dark:text-green-400">
                                            {{ $this->statistics['correct'] }}</div>
                                        <div class="text-xs text-gray-600 dark:text-gray-400">Benar</div>
                                    </div>
                                    <div class="bg-red-50 dark:bg-red-900/30 rounded-lg p-4 text-center">
                                        <div class="text-2xl font-bold text-red-600 dark:text-red-400">
                                            {{ $this->statistics['wrong'] }}</div>
                                        <div class="text-xs text-gray-600 dark:text-gray-400">Salah</div>
                                    </div>
                                    <div class="bg-yellow-50 dark:bg-yellow-900/30 rounded-lg p-4 text-center">
                                        <div class="text-2xl font-bold text-yellow-600 dark:text-yellow-400">
                                            {{ $this->statistics['unanswered'] }}</div>
                                        <div class="text-xs text-gray-600 dark:text-gray-400">Tidak Dijawab</div>
                                    </div>
                                </div>
                            @endif

                            {{-- Info Cards --}}
                            <div class="grid grid-cols-2 gap-4 mb-6">
                                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                                    <div class="flex items-center">
                                        <svg class="w-5 h-5 text-gray-500 mr-2" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <span class="text-sm text-gray-600 dark:text-gray-400">Waktu Pengerjaan</span>
                                    </div>
                                    <div class="text-lg font-semibold text-gray-900 dark:text-white mt-1">
                                        {{ $this->selectedTryout->duration_formatted }}
                                    </div>
                                </div>
                                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                                    <div class="flex items-center">
                                        <svg class="w-5 h-5 text-gray-500 mr-2" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        <span class="text-sm text-gray-600 dark:text-gray-400">Passing Grade</span>
                                    </div>
                                    <div class="text-lg font-semibold text-gray-900 dark:text-white mt-1">
                                        {{ $this->selectedTryout->tryoutPackage->passing_grade }}%
                                    </div>
                                </div>
                            </div>

                            {{-- Action Button --}}
                            @if ($this->selectedTryout->tryoutPackage->show_explanation)
                            <button wire:click="viewReview"
                                class="w-full px-6 py-3 bg-gradient-to-r from-orange-500 to-orange-600 text-white rounded-lg hover:from-orange-600 hover:to-orange-700 transition-all duration-200 font-medium">
                                <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                    </path>
                                </svg>
                                Lihat Pembahasan Lengkap
                            </button>
                            @else
                            <div class="p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg">
                                <p class="text-sm text-amber-700 dark:text-amber-400 font-medium text-center">
                                    <svg class="w-5 h-5 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                    Pembahasan sedang dikunci oleh pengajar.
                                </p>
                            </div>
                            @endif
                        </div>
                    @else
                        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-12 text-center">
                            <svg class="mx-auto w-16 h-16 text-gray-400 mb-4" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                                </path>
                            </svg>
                            <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">Pilih Riwayat</h3>
                            <p class="text-gray-500 dark:text-gray-400">Pilih riwayat try out di sebelah kiri untuk
                                melihat detail</p>
                        </div>
                    @endif
                </div>
            </div>
        @else
            {{-- Review View --}}
            <div class="space-y-6">
                {{-- Header --}}
                <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <button wire:click="backToHistory"
                                class="mr-4 p-2 rounded-lg bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 transition-colors">
                                <svg class="w-5 h-5 text-gray-600 dark:text-gray-400" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M15 19l-7-7 7-7"></path>
                                </svg>
                            </button>
                            <div>
                                <h2 class="text-xl font-bold text-gray-900 dark:text-white">Pembahasan:
                                    {{ $this->selectedTryout->tryoutPackage->title }}</h2>
                                <p class="text-gray-600 dark:text-gray-400 text-sm">Skor:
                                    {{ number_format($this->selectedTryout->total_score, 1) }}%</p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4 text-sm">
                            <div class="flex items-center">
                                <div class="w-4 h-4 bg-green-500 rounded mr-2"></div>
                                <span class="text-gray-600 dark:text-gray-400">Benar</span>
                            </div>
                            <div class="flex items-center">
                                <div class="w-4 h-4 bg-red-500 rounded mr-2"></div>
                                <span class="text-gray-600 dark:text-gray-400">Salah</span>
                            </div>
                            <div class="flex items-center">
                                <div class="w-4 h-4 bg-yellow-500 rounded mr-2"></div>
                                <span class="text-gray-600 dark:text-gray-400">Tidak Dijawab</span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Questions Review --}}
                @foreach ($this->reviewData as $index => $data)
                    <div
                        class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6 {{ $data['is_correct'] ? 'correct-answer border-2' : ($data['is_answered'] ? 'wrong-answer border-2' : 'unanswered border-2') }}">
                        <div class="flex items-start justify-between mb-4">
                            <div class="flex items-center">
                                <span
                                    class="w-8 h-8 rounded-full flex items-center justify-center font-semibold text-white mr-3 {{ $data['is_correct'] ? 'bg-green-500' : ($data['is_answered'] ? 'bg-red-500' : 'bg-yellow-500') }}">
                                    {{ $index + 1 }}
                                </span>
                                <span
                                    class="text-sm font-medium {{ $data['is_correct'] ? 'text-green-700 dark:text-green-400' : ($data['is_answered'] ? 'text-red-700 dark:text-red-400' : 'text-yellow-700 dark:text-yellow-400') }}">
                                    {{ $data['is_correct'] ? 'Benar' : ($data['is_answered'] ? 'Salah' : 'Tidak Dijawab') }}
                                </span>
                            </div>
                            <span class="text-sm text-gray-500 dark:text-gray-400">{{ $data['question']->points }}
                                poin</span>
                        </div>

                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">
                            {{ $data['question']->question_text }}
                        </h3>

                        @if ($data['question']->question_image)
                            <div class="mb-6">
                                <img src="{{ Storage::url($data['question']->question_image) }}" alt="Question Image"
                                    class="rounded-lg max-h-80 w-auto shadow-sm border dark:border-gray-700">
                            </div>
                        @endif

                        <div class="space-y-2">
                            @foreach ($data['options'] as $option)
                                @php
                                    $isSelected = $data['selected_option_id'] == $option->id;
                                    $isCorrect = $option->is_correct;

                                    $optionClass = 'border-gray-200 dark:border-gray-600';
                                    if ($isCorrect) {
                                        $optionClass = 'border-green-500 bg-green-50 dark:bg-green-900/20';
                                    } elseif ($isSelected && !$isCorrect) {
                                        $optionClass = 'border-red-500 bg-red-50 dark:bg-red-900/20';
                                    }
                                @endphp
                                <div class="border-2 rounded-lg p-3 {{ $optionClass }}">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center">
                                            <span
                                                class="w-6 h-6 rounded-full border-2 mr-3 flex items-center justify-center {{ $isCorrect ? 'border-green-500 bg-green-500 text-white' : ($isSelected ? 'border-red-500 bg-red-500 text-white' : 'border-gray-400') }}">
                                                @if ($isCorrect)
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                    </svg>
                                                @elseif($isSelected)
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor"
                                                        viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                    </svg>
                                                @endif
                                            </span>
                                            <span
                                                class="{{ $isCorrect ? 'text-green-700 dark:text-green-400 font-medium' : ($isSelected ? 'text-red-700 dark:text-red-400' : 'text-gray-900 dark:text-white') }}">
                                                {{ chr(65 + $option->order_number - 1) }}. {{ $option->option_text }}
                                            </span>
                                        </div>
                                        @if ($isCorrect)
                                            <span
                                                class="text-xs px-2 py-1 bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200 rounded-full">Jawaban
                                                Benar</span>
                                        @elseif($isSelected)
                                            <span
                                                class="text-xs px-2 py-1 bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200 rounded-full">Jawaban
                                                Anda</span>
                                        @endif
                                    </div>
                                </div>
                            @endforeach

                            @if ($data['explanation'])
                            <div class="mt-4 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg border border-blue-200 dark:border-blue-800">
                                <div class="flex items-center gap-2 mb-2">
                                    <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <h4 class="font-bold text-blue-900 dark:text-blue-300 text-sm">Pembahasan:</h4>
                                </div>
                                <div class="text-sm text-blue-800 dark:text-blue-400 leading-relaxed">
                                    {!! nl2br(e($data['explanation'])) !!}
                                </div>
                            </div>
                            @endif
                        </div>
                    </div>
                @endforeach

                {{-- Back Button --}}
                <div class="text-center">
                    <button wire:click="backToHistory"
                        class="px-6 py-3 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors duration-200">
                        <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M15 19l-7-7 7-7"></path>
                        </svg>
                        Kembali ke Riwayat
                    </button>
                </div>
            </div>
        @endif
    </div>
</x-filament-panels::page>
