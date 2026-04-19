@php
    $schedules = $this->getSchedules();
    $currentDay = $this->getCurrentDay();
    $days = $this->getDays();
    $activeAcademicYear = $this->getActiveAcademicYear();
    $user = Auth::user();
    $currentClass = $user->hasRole('student') ? $user->currentClass() : null;
@endphp

<x-filament-widgets::widget>
    <div x-data="{ activeDay: '{{ $currentDay }}' }" class="sched-wrap">

        {{-- ══════════════ HEADER ══════════════ --}}
        <div class="sched-header">
            <div class="sched-header-left">
                <span class="sched-icon-wrap">
                    <x-heroicon-s-calendar-days class="sched-icon" />
                </span>
                <div>
                    <h2 class="sched-title">{{ $user->hasRole('student') ? 'Jadwal Kelas' : 'Jadwal Mengajar' }}</h2>
                    <p class="sched-subtitle">
                        @if($currentClass)
                            Kelas {{ $currentClass->name }} •
                        @endif
                        {{ now()->translatedFormat('l, d F Y') }}
                    </p>
                </div>
            </div>

            {{-- Pill today badge --}}
            <span class="sched-today-pill">
                <span class="sched-today-dot"></span>
                {{ $activeAcademicYear->name ?? 'Semester Aktif' }}
            </span>
        </div>

        {{-- ══════════════ DAY TABS ══════════════ --}}
        <div class="sched-day-bar" role="tablist">
            @foreach($days as $day)
                @php $short = strtoupper(substr($day, 0, 3)); @endphp
                <button
                    role="tab"
                    :aria-selected="activeDay === '{{ $day }}'"
                    @click="activeDay = '{{ $day }}'"
                    :class="activeDay === '{{ $day }}' ? 'sched-day-btn--active' : 'sched-day-btn--idle'"
                    class="sched-day-btn"
                >
                    <span class="sched-day-short">{{ $short }}</span>
                    <span class="sched-day-full">{{ $day }}</span>
                    <span
                        x-show="activeDay === '{{ $day }}'"
                        class="sched-day-underline"
                        aria-hidden="true"
                    ></span>
                </button>
            @endforeach
        </div>

        {{-- ══════════════ CONTENT PANELS ══════════════ --}}
        <div class="sched-body">
            @foreach($days as $day)
                <div
                    x-show="activeDay === '{{ $day }}'"
                    x-transition:enter="sched-panel-enter"
                    x-transition:enter-start="sched-panel-enter-start"
                    x-transition:enter-end="sched-panel-enter-end"
                    class="sched-panel"
                >
                    @if(isset($schedules[$day]) && count($schedules[$day]) > 0)
                        <div class="sched-grid">
                            @foreach($schedules[$day] as $index => $item)
                                @php
                                    $start = \Carbon\Carbon::parse($item['start_time']);
                                    $end   = \Carbon\Carbon::parse($item['end_time']);
                                    $dur   = $start->diffInMinutes($end);
                                @endphp

                                <div class="sched-card">

                                    {{-- Left accent stripe --}}
                                    <div class="sched-card-stripe"></div>

                                    {{-- Card body --}}
                                    <div class="sched-card-body">

                                        {{-- Row 1: time + index --}}
                                        <div class="sched-card-top">
                                            <div class="sched-time-badge">
                                                <x-heroicon-m-clock class="sched-time-icon" />
                                                {{ $start->format('H:i') }}
                                                <span class="sched-time-sep">–</span>
                                                {{ $end->format('H:i') }}
                                            </div>
                                            <span class="sched-dur-pill">{{ $dur }} mnt</span>
                                        </div>

                                        {{-- Row 2: subject --}}
                                        <h3 class="sched-subject">
                                            {{ $item['subject']['name'] ?? 'Mata Pelajaran' }}
                                        </h3>

                                        {{-- Row 3: meta chips --}}
                                        <div class="sched-meta">
                                            <span class="sched-chip">
                                                <x-heroicon-m-map-pin class="sched-chip-icon" />
                                                {{ $item['room'] ?? '—' }}
                                            </span>

                                            @if(Auth::user()->hasRole('student'))
                                                <span class="sched-chip">
                                                    <x-heroicon-m-user class="sched-chip-icon" />
                                                    {{ $item['teacher']['user']['name'] ?? 'Guru' }}
                                                </span>
                                            @else
                                                <span class="sched-chip">
                                                    <x-heroicon-m-academic-cap class="sched-chip-icon" />
                                                    {{ $item['classes']['name'] ?? 'Semua Kelas' }}
                                                </span>
                                            @endif
                                        </div>

                                    </div>{{-- /card-body --}}
                                </div>{{-- /card --}}
                            @endforeach
                        </div>{{-- /grid --}}

                    @else
                        {{-- ── Empty state ── --}}
                        <div class="sched-empty">
                            <div class="sched-empty-icon-wrap">
                                <x-heroicon-o-moon class="sched-empty-icon" />
                            </div>
                            <p class="sched-empty-title">Tidak ada jadwal</p>
                            <p class="sched-empty-desc">
                                Hari {{ $day }} tidak memiliki pelajaran yang terdaftar. Nikmati waktu Anda!
                            </p>
                        </div>
                    @endif

                </div>{{-- /panel --}}
            @endforeach
        </div>{{-- /body --}}

    </div>{{-- /wrap --}}

    {{-- ══════════════════════════════════════════
         STYLES  –  mobile-first, BEM-ish classes
    ══════════════════════════════════════════ --}}
    <style>
    /* ── Root wrap ───────────────────────────── */
    .sched-wrap {
        font-family: 'Plus Jakarta Sans', 'Nunito', ui-sans-serif, system-ui, sans-serif;
        background: #fff;
        border-radius: 1.25rem;
        box-shadow:
            0 0 0 1px rgba(0,0,0,.06),
            0 4px 24px -4px rgba(0,0,0,.10);
        overflow: hidden;
    }
    .dark .sched-wrap {
        background: #111827;
        box-shadow:
            0 0 0 1px rgba(255,255,255,.07),
            0 4px 24px -4px rgba(0,0,0,.4);
    }

    /* ── Header ──────────────────────────────── */
    .sched-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: .75rem;
        padding: 1.25rem 1.25rem .75rem;
        border-bottom: 1px solid #f3f4f6;
    }
    .dark .sched-header { border-bottom-color: #1f2937; }

    .sched-header-left {
        display: flex;
        align-items: center;
        gap: .875rem;
    }

    .sched-icon-wrap {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 2.75rem;
        height: 2.75rem;
        border-radius: .875rem;
        background: linear-gradient(135deg, #4f46e5, #6366f1);
        box-shadow: 0 4px 14px -2px rgba(99,102,241,.45);
        flex-shrink: 0;
    }
    .sched-icon { width: 1.375rem; height: 1.375rem; color: #fff; }

    .sched-title {
        font-size: 1.125rem;
        font-weight: 800;
        letter-spacing: -.03em;
        color: #111827;
        line-height: 1.2;
    }
    .dark .sched-title { color: #f9fafb; }

    .sched-subtitle {
        font-size: .75rem;
        font-weight: 500;
        color: #9ca3af;
        margin-top: .15rem;
    }

    .sched-today-pill {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        padding: .3rem .8rem;
        border-radius: 9999px;
        background: #eff6ff;
        color: #3b82f6;
        font-size: .65rem;
        font-weight: 700;
        letter-spacing: .06em;
        text-transform: uppercase;
        white-space: nowrap;
    }
    .dark .sched-today-pill { background: #1e3a5f; color: #60a5fa; }

    .sched-today-dot {
        width: .45rem;
        height: .45rem;
        border-radius: 50%;
        background: #3b82f6;
        animation: dot-pulse 2s ease-in-out infinite;
    }
    @keyframes dot-pulse {
        0%,100% { opacity: 1; transform: scale(1); }
        50%      { opacity: .5; transform: scale(.8); }
    }

    /* ── Day tab bar ─────────────────────────── */
    .sched-day-bar {
        display: flex;
        overflow-x: auto;
        -webkit-overflow-scrolling: touch;
        scrollbar-width: none;
        padding: .5rem 1.25rem;
        gap: .25rem;
        background: #f9fafb;
        border-bottom: 1px solid #f3f4f6;
    }
    .sched-day-bar::-webkit-scrollbar { display: none; }
    .dark .sched-day-bar { background: #0f172a; border-bottom-color: #1f2937; }

    .sched-day-btn {
        position: relative;
        display: flex;
        flex-direction: column;
        align-items: center;
        padding: .5rem .9rem;
        border-radius: .625rem;
        border: none;
        background: transparent;
        cursor: pointer;
        flex-shrink: 0;
        transition: background .15s, color .15s;
        line-height: 1;
    }

    .sched-day-btn--idle .sched-day-short { color: #6b7280; }
    .sched-day-btn--idle .sched-day-full  { color: #9ca3af; }
    .sched-day-btn--idle:hover { background: #f3f4f6; }
    .dark .sched-day-btn--idle:hover { background: #1f2937; }
    .dark .sched-day-btn--idle .sched-day-short { color: #9ca3af; }

    .sched-day-btn--active { background: #fff; box-shadow: 0 1px 4px rgba(0,0,0,.10); }
    .sched-day-btn--active .sched-day-short { color: #4f46e5; font-weight: 800; }
    .sched-day-btn--active .sched-day-full  { color: #4f46e5; }
    .dark .sched-day-btn--active { background: #1f2937; }
    .dark .sched-day-btn--active .sched-day-short,
    .dark .sched-day-btn--active .sched-day-full  { color: #818cf8; }

    .sched-day-short {
        font-size: .75rem;
        font-weight: 700;
        letter-spacing: .04em;
        text-transform: uppercase;
        transition: color .15s;
    }
    .sched-day-full {
        font-size: .6rem;
        font-weight: 500;
        color: #d1d5db;
        margin-top: .15rem;
        transition: color .15s;
    }
    .sched-day-underline {
        position: absolute;
        bottom: -1px;
        left: 25%;
        right: 25%;
        height: 2.5px;
        border-radius: 2px 2px 0 0;
        background: #4f46e5;
    }
    .dark .sched-day-underline { background: #818cf8; }

    /* ── Body / Panel ────────────────────────── */
    .sched-body { padding: 1.25rem; }

    .sched-panel-enter       { transition: opacity .2s ease, transform .2s ease; }
    .sched-panel-enter-start { opacity: 0; transform: translateY(10px); }
    .sched-panel-enter-end   { opacity: 1; transform: translateY(0); }

    /* ── Schedule grid ───────────────────────── */
    .sched-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: .875rem;
    }
    @media (min-width: 640px)  { .sched-grid { grid-template-columns: repeat(2, 1fr); } }
    @media (min-width: 1024px) { .sched-grid { grid-template-columns: repeat(3, 1fr); } }
    @media (min-width: 1280px) { .sched-grid { grid-template-columns: repeat(4, 1fr); } }

    /* ── Card ────────────────────────────────── */
    .sched-card {
        position: relative;
        display: flex;
        border-radius: .875rem;
        background: #fff;
        box-shadow: 0 1px 3px rgba(0,0,0,.06), 0 1px 8px rgba(0,0,0,.04);
        border: 1px solid #f3f4f6;
        overflow: hidden;
        transition: box-shadow .2s, transform .2s, border-color .2s;
    }
    .sched-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 24px -4px rgba(79,70,229,.18);
        border-color: #c7d2fe;
    }
    .dark .sched-card {
        background: #1e293b;
        border-color: #334155;
    }
    .dark .sched-card:hover {
        border-color: #6366f1;
        box-shadow: 0 8px 24px -4px rgba(99,102,241,.25);
    }

    .sched-card-stripe {
        width: 4px;
        flex-shrink: 0;
        background: linear-gradient(180deg, #6366f1, #4f46e5);
    }

    .sched-card-body {
        flex: 1;
        padding: 1rem 1rem 1rem .875rem;
        display: flex;
        flex-direction: column;
        gap: .625rem;
        min-width: 0;
    }

    /* ── Card top row ────────────────────────── */
    .sched-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .5rem;
    }

    .sched-time-badge {
        display: inline-flex;
        align-items: center;
        gap: .3rem;
        font-size: .7rem;
        font-weight: 700;
        color: #4f46e5;
        background: #eef2ff;
        border-radius: 6px;
        padding: .25rem .6rem;
        white-space: nowrap;
        letter-spacing: .01em;
    }
    .dark .sched-time-badge { background: #312e81; color: #a5b4fc; }
    .sched-time-icon { width: .75rem; height: .75rem; flex-shrink: 0; }
    .sched-time-sep  { opacity: .6; }

    .sched-dur-pill {
        font-size: .6rem;
        font-weight: 700;
        color: #9ca3af;
        background: #f9fafb;
        border-radius: 6px;
        padding: .25rem .5rem;
        white-space: nowrap;
        letter-spacing: .02em;
        border: 1px solid #f3f4f6;
    }
    .dark .sched-dur-pill { background: #0f172a; border-color: #334155; color: #6b7280; }

    /* ── Subject name ────────────────────────── */
    .sched-subject {
        font-size: .9375rem;
        font-weight: 800;
        color: #111827;
        line-height: 1.3;
        letter-spacing: -.02em;
        /* truncate long names on small widths */
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    .dark .sched-subject { color: #f1f5f9; }
    .sched-card:hover .sched-subject { color: #4f46e5; }
    .dark .sched-card:hover .sched-subject { color: #a5b4fc; }

    /* ── Meta chips ──────────────────────────── */
    .sched-meta {
        display: flex;
        flex-wrap: wrap;
        gap: .375rem;
        margin-top: .125rem;
    }

    .sched-chip {
        display: inline-flex;
        align-items: center;
        gap: .3rem;
        font-size: .7rem;
        font-weight: 600;
        color: #6b7280;
        background: #f9fafb;
        border: 1px solid #f3f4f6;
        border-radius: 6px;
        padding: .25rem .55rem;
        max-width: 100%;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }
    .dark .sched-chip { background: #0f172a; border-color: #334155; color: #9ca3af; }
    .sched-chip-icon { width: .75rem; height: .75rem; flex-shrink: 0; }

    /* ── Empty state ─────────────────────────── */
    .sched-empty {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 3.5rem 1.5rem;
        text-align: center;
    }

    .sched-empty-icon-wrap {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 4rem;
        height: 4rem;
        border-radius: 1.25rem;
        background: #f9fafb;
        border: 1px solid #f3f4f6;
        margin-bottom: 1.25rem;
    }
    .dark .sched-empty-icon-wrap { background: #1e293b; border-color: #334155; }

    .sched-empty-icon { width: 2rem; height: 2rem; color: #d1d5db; }
    .dark .sched-empty-icon { color: #475569; }

    .sched-empty-title {
        font-size: 1rem;
        font-weight: 800;
        color: #374151;
        letter-spacing: -.02em;
    }
    .dark .sched-empty-title { color: #e2e8f0; }

    .sched-empty-desc {
        margin-top: .5rem;
        font-size: .8125rem;
        color: #9ca3af;
        max-width: 22rem;
        line-height: 1.6;
    }
    </style>
</x-filament-widgets::widget>