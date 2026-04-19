<x-filament-panels::page>
    <style>
        .rank-1 { background: linear-gradient(135deg, #ffd700 0%, #ffed4a 100%); }
        .rank-2 { background: linear-gradient(135deg, #c0c0c0 0%, #e8e8e8 100%); }
        .rank-3 { background: linear-gradient(135deg, #cd7f32 0%, #daa06d 100%); }
        .rank-badge {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
            color: white;
            text-shadow: 0 1px 2px rgba(0,0,0,0.2);
        }
        .current-user-row {
            background: linear-gradient(135deg, #dbeafe 0%, #eff6ff 100%);
        }
        .dark .current-user-row {
            background: linear-gradient(135deg, #1e3a5f 0%, #1e40af20 100%);
        }
    </style>

    <div class="space-y-6">
        {{-- Header --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Ranking Try Out</h2>
                    <p class="text-gray-600 dark:text-gray-400">Lihat peringkat peserta try out</p>
                </div>
                <div class="w-12 h-12 bg-gradient-to-br from-yellow-400 to-orange-500 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"></path>
                    </svg>
                </div>
            </div>

            {{-- Package Selector --}}
            @if($this->availablePackages->count() > 0)
                <div class="mb-6">
                    <p class="text-sm font-semibold text-gray-600 dark:text-gray-400 mb-3 uppercase tracking-wider">Pilih Paket Try Out</p>
                    <div class="flex flex-wrap gap-3">
                        @foreach($this->availablePackages as $package)
                            <button 
                                wire:click="selectPackage({{ $package->id }})"
                                class="px-4 py-2 rounded-lg font-medium transition-all duration-200 {{ $selectedPackageId == $package->id ? 'bg-orange-500 text-white shadow-lg' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600' }}"
                            >
                                {{ $package->title }}
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Class Filter --}}
            @if(auth()->user()->hasRole(['super_admin', 'teacher', 'manager']))
                <div class="border-t border-gray-100 dark:border-gray-700 pt-6">
                    <p class="text-sm font-semibold text-gray-600 dark:text-gray-400 mb-3 uppercase tracking-wider">Filter Kelas</p>
                    <div class="flex flex-wrap gap-3">
                        <button 
                            wire:click="selectClass(null)"
                            class="px-4 py-2 rounded-lg font-medium transition-all duration-200 {{ $selectedClassId === null ? 'bg-blue-600 text-white shadow-lg' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600' }}"
                        >
                            Semua Kelas
                        </button>
                        @foreach($this->availableClasses as $class)
                            <button 
                                wire:click="selectClass({{ $class->id }})"
                                class="px-4 py-2 rounded-lg font-medium transition-all duration-200 {{ $selectedClassId == $class->id ? 'bg-blue-600 text-white shadow-lg' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600' }}"
                            >
                                {{ $class->name }}
                            </button>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        {{-- Current User Stats --}}
        @if($this->currentUserBestTryout)
            <div class="bg-gradient-to-r from-blue-500 to-indigo-600 rounded-xl shadow-lg p-6 text-white">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm mb-1">Peringkat Terbaik Anda</p>
                        <div class="flex items-center space-x-4">
                            <span class="text-4xl font-bold">#{{ $this->currentUserRank?->rank ?? '-' }}</span>
                            <div class="border-l border-blue-300 pl-4">
                                <p class="text-2xl font-semibold">{{ number_format($this->currentUserBestTryout->total_score, 1) }}%</p>
                                <p class="text-blue-100 text-sm">Skor Terbaik</p>
                            </div>
                        </div>
                    </div>
                    <div class="text-right">
                        <p class="text-blue-100 text-sm">Waktu Pengerjaan</p>
                        <p class="text-xl font-semibold">
                        {{ $this->currentUserBestTryout->duration_formatted }}
                        </p>
                    </div>
                </div>
            </div>
        @endif

        {{-- Ranking Table --}}
        @if($this->rankings->count() > 0)
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 dark:bg-gray-700">
                            <tr>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Rank</th>
                                <th class="px-6 py-4 text-left text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Peserta</th>
                                <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Skor</th>
                                <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Waktu</th>
                                <th class="px-6 py-4 text-center text-xs font-semibold text-gray-600 dark:text-gray-300 uppercase tracking-wider">Tanggal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                            @foreach($this->rankings as $ranking)
                                <tr class="{{ $ranking->user_id == auth()->id() ? 'current-user-row' : '' }} hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            @if($ranking->rank <= 3)
                                                <div class="rank-badge rank-{{ $ranking->rank }}">
                                                    @if($ranking->rank == 1)
                                                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path>
                                                        </svg>
                                                    @else
                                                        {{ $ranking->rank }}
                                                    @endif
                                                </div>
                                            @else
                                                <div class="rank-badge bg-gray-400">
                                                    {{ $ranking->rank }}
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="w-10 h-10 bg-gradient-to-br from-orange-400 to-orange-600 rounded-full flex items-center justify-center text-white font-semibold mr-3">
                                                {{ strtoupper(substr($ranking->user->name ?? 'U', 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="text-sm font-medium text-gray-900 dark:text-white">
                                                    {{ $ranking->user->name ?? 'Unknown' }}
                                                    @if($ranking->user_id == auth()->id())
                                                        <span class="ml-2 px-2 py-0.5 text-xs bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200 rounded-full">Anda</span>
                                                    @endif
                                                </div>
                                                <div class="text-sm text-gray-500 dark:text-gray-400">{{ $ranking->user->email ?? '' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center">
                                        <span class="px-3 py-1 inline-flex text-lg font-semibold rounded-full {{ $ranking->total_score >= ($this->selectedPackage->passing_grade ?? 70) ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200' }}">
                                            {{ number_format($ranking->total_score, 1) }}%
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-600 dark:text-gray-400">
                                        {{ $ranking->duration_formatted }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-center text-sm text-gray-600 dark:text-gray-400">
                                        {{ $ranking->finished_at->format('d M Y, H:i') }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @else
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-12 text-center">
                <svg class="mx-auto w-16 h-16 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
                <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-2">Belum Ada Ranking</h3>
                <p class="text-gray-500 dark:text-gray-400 mb-6">Belum ada peserta yang menyelesaikan try out ini.</p>
                <a 
                    href="{{ \Modules\TryoutOnline\Filament\Pages\TryoutExam::getUrl() }}"
                    class="inline-flex items-center px-6 py-3 bg-orange-500 text-white rounded-lg hover:bg-orange-600 transition-colors duration-200"
                >
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    Mulai Try Out Sekarang
                </a>
            </div>
        @endif
    </div>
</x-filament-panels::page>

