<div>
    <div class="space-y-6">
        @if($this->homeworks->isEmpty())
            <div class="text-center py-12">
                <p class="text-gray-500">Belum ada tugas yang diberikan.</p>
            </div>
        @else
            <div class="grid gap-4">
                @foreach($this->homeworks as $homework)
                    @php
                        $submission = $homework->submissions->first();
                        $isLate = now()->isAfter($homework->due_date);
                    @endphp
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <h3 class="text-lg font-semibold text-gray-900">{{ $homework->title }}</h3>
                                <p class="text-sm text-gray-500 mt-1">Kelas: {{ $homework->classroom->name }}</p>
                                <p class="text-sm text-gray-700 mt-2">{{ $homework->description }}</p>
                                
                                @if($homework->attachment_path)
                                    <a href="{{ Storage::url($homework->attachment_path) }}" 
                                       target="_blank"
                                       class="text-sm text-blue-600 hover:underline mt-2 inline-block">
                                        📎 Lihat Lampiran Soal
                                    </a>
                                @endif

                                <div class="mt-3 flex items-center gap-4 text-sm">
                                    <span class="text-gray-600">
                                        Batas: {{ $homework->due_date->format('d M Y H:i') }}
                                    </span>
                                    @if($isLate && !$submission)
                                        <span class="px-2 py-1 bg-red-100 text-red-700 rounded">Terlambat</span>
                                    @endif
                                </div>
                            </div>

                            <div class="ml-4">
                                @if($submission)
                                    <div class="text-center">
                                        <span class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-medium">
                                            ✓ Sudah Dikumpulkan
                                        </span>
                                        @if($submission->grade)
                                            <p class="mt-2 text-2xl font-bold text-gray-900">{{ $submission->grade }}</p>
                                            <p class="text-xs text-gray-500">Nilai</p>
                                            @if($submission->note)
                                                <p class="mt-2 text-sm text-gray-600 italic">{{ $submission->note }}</p>
                                            @endif
                                        @else
                                            <p class="mt-2 text-sm text-gray-500">Belum dinilai</p>
                                        @endif
                                    </div>
                                @else
                                    <button 
                                        wire:click="selectHomework({{ $homework->id }})"
                                        class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                                        Kumpulkan Tugas
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    @if($selectedHomeworkId)
        @php
            $selectedHw = $this->homeworks->firstWhere('id', $selectedHomeworkId);
        @endphp
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
            <div class="bg-white rounded-lg p-6 max-w-2xl w-full mx-4">
                <h3 class="text-xl font-semibold mb-4">Kumpulkan Tugas: {{ $selectedHw->title }}</h3>
                
                <form wire:submit="submitHomework">
                    {{ $this->form }}
                    
                    <div class="mt-6 flex justify-end gap-3">
                        <button 
                            type="button"
                            wire:click="cancelSubmit"
                            class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg hover:bg-gray-300">
                            Batal
                        </button>
                        <button 
                            type="submit"
                            class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                            Kumpulkan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
