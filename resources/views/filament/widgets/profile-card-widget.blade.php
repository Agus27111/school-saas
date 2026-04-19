@php
    $user = $this->getUser();
    $name = $user->name;
    $school = $user->school?->name;
    $specialization = $this->getSpecialization();
    $photoUrl = $this->getAvatarUrl();
    $greeting = $this->getGreeting();
    $isPro = $user->hasRole('super_admin'); 
@endphp

<x-filament-widgets::widget>
    <div class="relative rounded-xl bg-white p-6 shadow-sm ring-1 ring-gray-950/5 dark:bg-gray-900 dark:ring-white/10">
        <div class="flex items-center gap-x-4">
            {{-- Foto Profil Melingkar --}}
            <div class="flex-shrink-0">
                <div class="h-16 w-16 overflow-hidden rounded-full border-2 border-gray-200 dark:border-gray-700 shadow-sm">
                    <img
                        src="{{ $photoUrl }}"
                        alt="{{ $name }}"
                        class="h-full w-full object-cover"
                    />
                </div>
            </div>

            {{-- Informasi Profil --}}
            <div class="flex-1">
                <h2 class="text-sm font-medium text-gray-500 dark:text-gray-400">
                    {{ $greeting }},
                </h2>
                <div class="flex items-center gap-x-2 mt-1">
                    <p class="text-lg font-semibold tracking-tight text-gray-950 dark:text-white">
                        {{ $name }}
                    </p>
                    @if($isPro)
                        <span class="inline-flex items-center gap-x-1.5 rounded-md bg-green-100 px-1.5 py-0.5 text-xs font-medium text-green-800 dark:bg-green-900/30 dark:text-green-400">
                            PRO
                        </span>
                    @endif
                </div>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    {{ $specialization }} @if($school) • {{ $school }} @endif
                </p>
            </div>

            {{-- Sign Out Button --}}
            <div class="hidden sm:block">
                <form action="{{ filament()->getLogoutUrl() }}" method="post">
                    @csrf
                    <button type="submit" class="text-sm font-medium text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200 transition-colors">
                        Sign out
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-filament-widgets::widget>
