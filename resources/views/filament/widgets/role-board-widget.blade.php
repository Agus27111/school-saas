<x-filament-widgets::widget>
    <div class="overflow-hidden rounded-[2rem] p-6 text-white shadow-2xl bg-gradient-to-br {{ $accent }} relative group"
         style="background: linear-gradient(135deg, {{ $gradient_from }} 0%, {{ $gradient_to }} 100%);">
        
        {{-- Floating Role Badge for Mobile --}}
        <div class="absolute top-4 right-4 lg:hidden">
             <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-white/20 backdrop-blur-md border border-white/30 shadow-sm">
                {{ $role }}
             </span>
        </div>

        <div class="flex items-center md:items-start lg:items-center gap-4 md:gap-6 relative z-10">
            {{-- Foto Profil --}}
            <div class="flex-shrink-0 relative">
                <div class="h-16 w-16 md:h-20 md:w-20 overflow-hidden rounded-full border-2 md:border-4 border-white/20 shadow-lg backdrop-blur-sm">
                    <img
                        src="{{ $avatar_url }}"
                        alt="{{ $name }}"
                        class="h-full w-full object-cover"
                    />
                </div>
            </div>

            {{-- Informasi --}}
            <div class="flex-1 text-left">
                <div class="text-[10px] md:text-[11px] font-medium md:font-semibold uppercase tracking-[0.1em] md:tracking-[0.2em] text-white/70 mb-0.5">
                    {{ $greeting }},
                </div>
                <h2 class="text-xl md:text-3xl font-bold md:font-extrabold tracking-tight mb-1 md:mb-2 leading-tight">
                    {{ $name }}
                </h2>
                
                <div class="flex flex-wrap items-center gap-2 mb-2 md:mb-4">
                    <span class="inline-flex items-center px-2 py-0.5 md:px-3 md:py-1 rounded-full text-[10px] md:text-xs font-medium md:font-semibold bg-white/10 backdrop-blur-md border border-white/10">
                        {{ $specialization }}
                    </span>
                    <span class="hidden md:inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-black/10 backdrop-blur-sm border border-white/5">
                        {{ $role }}
                    </span>
                </div>

                <p class="max-w-xl text-xs md:text-sm leading-relaxed text-white/80 hidden xs:block">
                    {{ $description }}
                </p>
            </div>

            {{-- Status Badge (Desktop Only) --}}
            <div class="hidden lg:block rounded-2xl bg-white/10 p-5 backdrop-blur-xl border border-white/20 shadow-2xl shrink-0 text-center min-w-[140px]">
                <div class="text-[10px] font-bold uppercase tracking-[0.25em] text-white/60 mb-2">Role Aktif</div>
                <div class="text-2xl font-black tracking-tighter">{{ $role }}</div>
            </div>
        </div>
        
        <!-- Decorative subtle pattern overlay -->
        <div class="absolute inset-0 opacity-10 pointer-events-none mix-blend-overlay" 
             style="background-image: url('data:image/svg+xml,%3Csvg width=\"24\" height=\"24\" viewBox=\"0 0 24 24\" xmlns=\"http://www.w3.org/2000/svg\"%3E%3Cpath d=\"M12 2C6.48 2 2 6.48 2 12s4.48 10 10 10 10-4.48 10-10S17.52 2 12 2zm0 18c-4.41 0-8-3.59-8-8s3.59-8 8-8 8 3.59 8 8-3.59 8-8 8z\" fill=\"%23ffffff\" fill-opacity=\"1\" fill-rule=\"evenodd\"/%3E%3C/svg%3E');"></div>
    </div>
</x-filament-widgets::widget>