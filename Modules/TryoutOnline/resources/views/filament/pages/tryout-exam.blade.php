<x-filament-panels::page>

{{-- ═══════════════════════════════════════════════════════════
     GLOBAL STYLES — Mobile First
═══════════════════════════════════════════════════════════ --}}
<style>
    /* ── Reset & Base ── */
    [x-cloak] { display: none !important; }

    /* ── Lock body during exam ── */
    .exam-active body {
        overflow: hidden !important;
        overscroll-behavior: none !important;
        user-select: none !important;
        -webkit-user-select: none !important;
    }

    /* ══════════════════════════════════════════
       PACKAGE SELECTION — mobile first
    ══════════════════════════════════════════ */
    .pkg-card {
        position: relative;
        border: 2px solid #e5e7eb;
        border-radius: 1.25rem;
        padding: 1.25rem;
        cursor: pointer;
        transition: border-color .2s, box-shadow .2s, transform .15s;
        -webkit-tap-highlight-color: transparent;
        background: #fff;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }
    .dark .pkg-card { background: #1f2937; border-color: #374151; }
    .pkg-card:active  { transform: scale(.98); }
    .pkg-card.selected {
        border-color: #f97316;
        box-shadow: 0 0 0 3px rgba(249,115,22,.18), 0 8px 24px rgba(249,115,22,.12);
    }
    .pkg-card__check {
        position: absolute;
        top: 1rem;
        right: 1rem;
        width: 1.5rem;
        height: 1.5rem;
        border-radius: 50%;
        background: #f97316;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 0;
        transform: scale(.6);
        transition: opacity .2s, transform .2s;
    }
    .pkg-card.selected .pkg-card__check { opacity: 1; transform: scale(1); }
    .pkg-meta {
        display: flex;
        gap: 0.75rem; /* Diperbesar agar tidak dempet */
        flex-wrap: wrap;
        margin-top: 1rem; /* Jarak lebih baik dari teks deskripsi */
    }
    .pkg-badge {
        display: inline-flex;
        align-items: center;
        gap: .35rem;
        font-size: .75rem;
        font-weight: 600;
        padding: .3rem .7rem;
        border-radius: 999px;
        background: #f3f4f6;
        color: #374151;
    }
    .dark .pkg-badge { background: #374151; color: #d1d5db; }

    /* ══════════════════════════════════════════
       EXAM LAYOUT — stacked on mobile, sidebar on desktop
    ══════════════════════════════════════════ */

    /* Sticky top bar */
    .exam-topbar {
        position: sticky;
        top: 0;
        z-index: 50;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: .75rem;
        padding: .75rem 1rem;
        background: #fff;
        border-bottom: 1px solid #f3f4f6;
        box-shadow: 0 1px 8px rgba(0,0,0,.06);
    }
    .dark .exam-topbar { background: #111827; border-color: #1f2937; }
    .exam-topbar__label {
        font-size: .7rem;
        font-weight: 700;
        letter-spacing: .08em;
        text-transform: uppercase;
        color: #2563eb;
        background: #eff6ff;
        padding: .3rem .65rem;
        border-radius: .5rem;
    }
    .dark .exam-topbar__label { background: rgba(37,99,235,.15); color: #60a5fa; }
    .exam-timer {
        display: flex;
        align-items: center;
        gap: .4rem;
        padding: .45rem .9rem;
        border-radius: .75rem;
        background: linear-gradient(135deg, #f97316, #ea580c);
        color: #fff;
        font-size: .85rem;
        font-weight: 800;
        white-space: nowrap;
        box-shadow: 0 4px 12px rgba(249,115,22,.3);
        transition: background .4s;
    }
    .exam-timer.warning { background: linear-gradient(135deg, #f59e0b, #d97706); box-shadow: 0 4px 12px rgba(245,158,11,.3); }
    .exam-timer.danger  { background: linear-gradient(135deg, #ef4444, #b91c1c); box-shadow: 0 4px 12px rgba(239,68,68,.3); animation: pulse-danger 1s infinite; }
    @keyframes pulse-danger { 0%,100% { opacity:1 } 50% { opacity:.75 } }

    /* Main grid & Scroll areas */
    .exam-grid {
        display: flex;
        flex-direction: column;
        gap: 1rem;
        padding: 1rem;
        height: calc(100dvh - 60px); /* Kunci tinggi area exam */
        overflow-y: auto; /* Izinkan scroll di HP */
        padding-bottom: 6rem; /* Ruang untuk mobile nav agar tidak tertutup */
    }
    @media (min-width: 1024px) {
        .exam-grid {
            display: grid;
            grid-template-columns: 1fr 280px;
            gap: 1.5rem;
            padding: 1.5rem;
            align-items: start;
            overflow-y: hidden; /* Matikan scroll body di desktop */
        }
        .q-col {
            height: 100%;
            overflow-y: auto; /* Kolom kiri (soal) dapat discroll terpisah */
            padding-right: 0.5rem;
        }
        .sidebar-col {
            height: 100%;
            overflow-y: auto; /* Kolom kanan (navigasi) dapat discroll */
            padding-right: 0.5rem;
        }
    }

    /* Custom Scrollbar */
    .q-col::-webkit-scrollbar, .sidebar-col::-webkit-scrollbar, .exam-grid::-webkit-scrollbar { width: 6px; }
    .q-col::-webkit-scrollbar-thumb, .sidebar-col::-webkit-scrollbar-thumb, .exam-grid::-webkit-scrollbar-thumb { background-color: #cbd5e1; border-radius: 999px; }
    .dark .q-col::-webkit-scrollbar-thumb { background-color: #475569; }

    /* Question card */
    .q-card {
        background: #fff;
        border-radius: 1.25rem;
        border: 1px solid #f3f4f6;
        box-shadow: 0 4px 20px rgba(0,0,0,.06);
        overflow: hidden;
    }
    .dark .q-card { background: #1f2937; border-color: #374151; }
    .q-card__header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        flex-wrap: wrap;
        gap: .75rem;
        padding: 1rem 1.25rem;
        border-bottom: 1px solid #f3f4f6;
    }
    .dark .q-card__header { border-color: #374151; }
    .q-number { font-size: 1.4rem; font-weight: 900; color: #111827; line-height: 1; }
    .dark .q-number { color: #f9fafb; }
    .q-number span { color: #f97316; }
    .q-progress-wrap { display: flex; flex-direction: column; align-items: flex-end; gap: .3rem; }
    .q-progress-text { font-size: .7rem; font-weight: 600; color: #6b7280; }
    .q-progress-bar { width: 120px; height: 6px; border-radius: 999px; background: #f3f4f6; overflow: hidden; }
    .dark .q-progress-bar { background: #374151; }
    .q-progress-fill { height: 100%; border-radius: 999px; background: linear-gradient(90deg, #fb923c, #f97316); transition: width .4s ease; }

    /* Question body */
    .q-body { padding: 1.25rem; }
    .q-text { font-size: 1rem; line-height: 1.7; color: #1f2937; margin-bottom: 1rem; }
    .dark .q-text { color: #e5e7eb; }
    @media (min-width: 768px) { .q-text { font-size: 1.1rem; } }

    /* Option cards */
    .option-list { display: flex; flex-direction: column; gap: .6rem; }
    .option-item {
        display: flex;
        align-items: center;
        gap: .85rem;
        padding: .9rem 1rem;
        border: 2px solid #e5e7eb;
        border-radius: 1rem;
        cursor: pointer;
        transition: border-color .2s, background .2s, transform .15s, box-shadow .2s;
        -webkit-tap-highlight-color: transparent;
        background: #f9fafb;
        min-height: 56px;
    }
    .dark .option-item { background: #111827; border-color: #374151; }
    .option-item:active { transform: scale(.99); }
    .option-item:hover { border-color: #fdba74; background: #fff7ed; }
    .dark .option-item:hover { background: #1f2937; border-color: #f97316; }
    .option-item.selected { border-color: #f97316; background: linear-gradient(135deg, #fff7ed, #ffedd5); box-shadow: 0 4px 14px rgba(249,115,22,.2); }
    .dark .option-item.selected { background: rgba(249,115,22,.12); }
    .option-badge { flex-shrink: 0; width: 2.4rem; height: 2.4rem; border-radius: .65rem; display: flex; align-items: center; justify-content: center; font-size: .85rem; font-weight: 800; background: #e5e7eb; color: #6b7280; transition: background .2s, color .2s; }
    .dark .option-badge { background: #374151; color: #9ca3af; }
    .option-item.selected .option-badge { background: #f97316; color: #fff; box-shadow: 0 3px 8px rgba(249,115,22,.4); }
    .option-text { flex: 1; font-size: .925rem; font-weight: 500; color: #374151; line-height: 1.5; }
    .dark .option-text { color: #d1d5db; }
    .option-item.selected .option-text { color: #9a3412; font-weight: 600; }
    .dark .option-item.selected .option-text { color: #fed7aa; }
    .option-check { flex-shrink: 0; color: #f97316; }

    /* Nav buttons */
    .q-nav { display: flex; gap: .75rem; padding: 1rem 1.25rem; border-top: 1px solid #f3f4f6; }
    .dark .q-nav { border-color: #374151; }
    .btn { display: inline-flex; align-items: center; justify-content: center; gap: .4rem; font-weight: 700; border-radius: .9rem; cursor: pointer; transition: all .2s; border: none; -webkit-tap-highlight-color: transparent; }
    .btn:active { transform: scale(.97); }
    .btn:disabled { opacity: .45; cursor: not-allowed; transform: none; }
    .btn--ghost { background: #f3f4f6; color: #374151; padding: .85rem 1.25rem; }
    .dark .btn--ghost { background: #374151; color: #d1d5db; }
    .btn--ghost:hover:not(:disabled) { background: #e5e7eb; }
    .dark .btn--ghost:hover:not(:disabled) { background: #4b5563; }
    .btn--primary { background: linear-gradient(135deg, #f97316, #ea580c); color: #fff; padding: .85rem 1.25rem; box-shadow: 0 6px 18px rgba(249,115,22,.28); }
    .btn--primary:hover:not(:disabled) { background: linear-gradient(135deg, #ea580c, #c2410c); }
    .btn--danger  { background: linear-gradient(135deg, #dc2626, #b91c1c); color: #fff; padding: .85rem 1.25rem; box-shadow: 0 6px 18px rgba(185,28,28,.28); }
    .btn--danger:hover:not(:disabled) { background: linear-gradient(135deg, #b91c1c, #991b1b); }
    .btn--warning { background: linear-gradient(135deg, #f59e0b, #d97706); color: #fff; padding: .85rem 1.25rem; box-shadow: 0 6px 18px rgba(245,158,11,.24); }
    .btn--warning:hover:not(:disabled) { background: linear-gradient(135deg, #d97706, #b45309); }
    .btn--info    { background: linear-gradient(135deg, #2563eb, #1d4ed8); color: #fff; padding: .85rem 1.25rem; box-shadow: 0 6px 18px rgba(37,99,235,.24); }
    .btn--rank    { background: linear-gradient(135deg, #7c3aed, #6d28d9); color: #fff; padding: .85rem 1.25rem; box-shadow: 0 6px 18px rgba(109,40,217,.24); }

    /* ── Sidebar ── */
    .sidebar-card { background: #fff; border-radius: 1.25rem; border: 1px solid #f3f4f6; box-shadow: 0 4px 20px rgba(0,0,0,.06); padding: 1.25rem; }
    .dark .sidebar-card { background: #1f2937; border-color: #374151; }
    .sidebar-title { display: flex; align-items: center; gap: .5rem; font-size: .8rem; font-weight: 800; letter-spacing: .06em; text-transform: uppercase; color: #6b7280; margin-bottom: 1rem; }

    /* Question number grid */
    .qnav-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(42px, 1fr)); gap: .4rem; margin-bottom: 1rem; }
    .qnav-btn { aspect-ratio: 1; border-radius: .65rem; font-size: .78rem; font-weight: 700; border: none; cursor: pointer; transition: all .18s; background: #f3f4f6; color: #6b7280; -webkit-tap-highlight-color: transparent; }
    .dark .qnav-btn { background: #374151; color: #9ca3af; }
    .qnav-btn:active { transform: scale(.92); }
    .qnav-btn:hover { transform: translateY(-2px); box-shadow: 0 4px 10px rgba(0,0,0,.12); }
    .qnav-btn.answered { background: #dcfce7; color: #15803d; }
    .dark .qnav-btn.answered { background: rgba(21,128,61,.25); color: #4ade80; }
    .qnav-btn.current { background: #f97316; color: #fff; box-shadow: 0 4px 12px rgba(249,115,22,.4); ring: 3px; }

    /* Mobile-only: compact nav strip at bottom */
    .mobile-nav-strip { position: fixed; bottom: 0; left: 0; right: 0; z-index: 45; background: #fff; border-top: 1px solid #f3f4f6; padding: .6rem .75rem env(safe-area-inset-bottom); display: flex; align-items: center; gap: .5rem; box-shadow: 0 -4px 20px rgba(0,0,0,.08); }
    .dark .mobile-nav-strip { background: #111827; border-color: #1f2937; }
    @media (min-width: 1024px) { .mobile-nav-strip { display: none; } }

    /* Fullscreen overlay */
    .fs-overlay { position: fixed; inset: 0; background: #0f172a; z-index: 9999; display: flex; flex-direction: column; align-items: center; justify-content: center; color: #fff; text-align: center; padding: 2rem; }

    /* Modal */
    .modal-backdrop { position: fixed; inset: 0; z-index: 10001; background: rgba(15,23,42,.8); backdrop-filter: blur(8px); display: flex; align-items: flex-end; justify-content: center; padding: 0; }
    @media (min-width: 640px) { .modal-backdrop { align-items: center; padding: 1rem; } }
    .modal-box { background: #fff; width: 100%; max-width: 440px; border-radius: 1.5rem 1.5rem 0 0; padding: 2rem 1.5rem calc(1.5rem + env(safe-area-inset-bottom)); text-align: center; animation: slide-up .25s ease; }
    @media (min-width: 640px) { .modal-box { border-radius: 1.5rem; padding: 2.5rem 2rem; } }
    .dark .modal-box { background: #1f2937; }
    @keyframes slide-up { from { transform: translateY(30px); opacity: 0; } to { transform: translateY(0); opacity: 1; } }

    /* Finished screen & Integrity */
    .finished-shell { max-width: 480px; margin: 0 auto; padding: 1.5rem 1rem; }
    .finished-hero { border-radius: 1.5rem; padding: 2.5rem 1.5rem; text-align: center; color: #fff; background: radial-gradient(circle at top, rgba(255,255,255,.22) 0%, transparent 35%), linear-gradient(135deg, #22c55e 0%, #16a34a 55%, #166534 100%); box-shadow: 0 24px 50px rgba(22,101,52,.28); margin-bottom: 1.25rem; }
    .finished-icon { width: 5rem; height: 5rem; border-radius: 50%; background: rgba(255,255,255,.18); display: flex; align-items: center; justify-content: center; margin: 0 auto 1.25rem; backdrop-filter: blur(6px); }
    .finished-actions { display: flex; flex-direction: column; gap: .75rem; }
    .integrity-badge { display: flex; align-items: flex-start; gap: .65rem; padding: .9rem 1rem; border-radius: 1rem; background: #eff6ff; border: 1px solid #bfdbfe; }
    .dark .integrity-badge { background: rgba(37,99,235,.1); border-color: rgba(37,99,235,.25); }

    /* Start button */
    .btn-start { display: inline-flex; align-items: center; justify-content: center; gap: .5rem; width: 100%; max-width: 320px; padding: 1rem 2rem; border-radius: 1rem; font-size: 1rem; font-weight: 800; color: #fff; border: none; cursor: pointer; background: linear-gradient(135deg, #f97316, #ea580c); box-shadow: 0 12px 28px rgba(249,115,22,.32); transition: all .2s; -webkit-tap-highlight-color: transparent; }
    .btn-start:hover { transform: translateY(-2px); box-shadow: 0 16px 32px rgba(249,115,22,.4); }
    .btn-start:active { transform: scale(.98); }
</style>

@if ($examStarted && !$examFinished)
<style>
    /* Hide Filament chrome during exam */
    .fi-sidebar, .fi-topbar, .fi-header, .fi-sidebar-nav, .fi-section-header, header { display: none !important; }
    .fi-main-ctn { padding-inline-start: 0 !important; }
    .fi-main { max-width: none !important; margin: 0 !important; padding: 0 !important; }
    body { overflow: hidden !important; overscroll-behavior: none; }
    .fi-layout { min-height: 100dvh !important; }
</style>
@endif

{{-- ═══════════════════════════════════════════════════════════
     EXAM JS — fullscreen management
═══════════════════════════════════════════════════════════ --}}
<script>
function examLock() {
    return {
        isFullscreen: true,
        examFinished: @entangle('examFinished'),
        timerClass: 'exam-timer',

        init() {
            this.checkFs();

            const block = (e) => {
                e.preventDefault(); e.stopPropagation();
                this.$wire.incrementWarning('Aksi dilarang: ' + e.type);
                return false;
            };
            ['copy','cut','paste','contextmenu'].forEach(ev => window.addEventListener(ev, block, true));

            window.addEventListener('blur', () => {
                if (!this.examFinished) this.$wire.incrementWarning('Pindah jendela');
            });
            document.addEventListener('visibilitychange', () => {
                if (document.hidden && !this.examFinished) this.$wire.incrementWarning('Tab tersembunyi');
            });
            document.addEventListener('fullscreenchange', () => {
                this.checkFs();
                if (!document.fullscreenElement && !this.examFinished) this.$wire.confirmSubmit();
            });
            setInterval(() => this.checkFs(), 1500);

            window.addEventListener('keydown', (e) => {
                if (this.examFinished) return;
                const blocked = ['F1','F2','F3','F4','F5','F6','F7','F8','F9','F10','F11','F12','PrintScreen'];
                const combos = [
                    e.ctrlKey && 'cvxuspafrCVXUSPAFR'.includes(e.key),
                    e.ctrlKey && e.shiftKey,
                    e.altKey  && ['Tab','F4'].includes(e.key),
                    e.metaKey
                ];
                if (blocked.includes(e.key) || combos.some(Boolean)) {
                    e.preventDefault(); e.stopPropagation();
                    this.$wire.incrementWarning('Tombol dilarang: ' + e.key);
                }
            }, true);

            window.examLockInst = this;
        },

        checkFs() {
            const native = !!(document.fullscreenElement || document.webkitFullscreenElement || document.mozFullScreenElement);
            const visual  = window.innerHeight >= (window.screen.height - 120);
            const mobile  = /Android|webOS|iPhone|iPad|iPod/i.test(navigator.userAgent);
            this.isFullscreen = mobile ? true : (native || visual);
        },

        enterFs() {
            const el  = document.documentElement;
            const rfs = el.requestFullscreen || el.webkitRequestFullscreen || el.mozRequestFullScreen || el.msRequestFullscreen;
            if (rfs) rfs.call(el).then(() => setTimeout(() => this.checkFs(), 500)).catch(() => setTimeout(() => this.checkFs(), 500));
        },

        exitFs() {
            if (document.exitFullscreen)          document.exitFullscreen().catch(()=>{});
            else if (document.webkitExitFullscreen) document.webkitExitFullscreen();
        },

        timerStyle(secs) {
            if (secs < 60)  return 'exam-timer danger';
            if (secs < 300) return 'exam-timer warning';
            return 'exam-timer';
        },

        fmt(s) {
            const m = Math.floor(s / 60), sec = s % 60;
            return m + ':' + String(sec).padStart(2,'0');
        }
    }
}
window.addEventListener('exam-finished', () => {
    if (window.examLockInst) window.examLockInst.exitFs();
});
</script>

{{-- Kalkulasi index pertanyaan yang kosong pertama kali --}}
@php
    $firstUnansweredIndex = null;
    if ($examStarted && !$examFinished && isset($questions)) {
        foreach ($questions as $index => $q) {
            if (!isset($userAnswers[$q->id])) {
                $firstUnansweredIndex = $index;
                break;
            }
        }
    }
@endphp

{{-- ═══════════════════════════════════════════════════════════
     PAGE CONTENT
═══════════════════════════════════════════════════════════ --}}
<div class="{{ $examStarted && !$examFinished ? 'select-none' : '' }}">

    {{-- ── 1. PACKAGE SELECTION ── --}}
    @if (!$examStarted && !$examFinished)
    <div class="max-w-2xl mx-auto px-4 py-8">
        {{-- Header --}}
        <div class="text-center mb-8">
            <div class="inline-flex items-center gap-2 bg-orange-50 dark:bg-orange-900/20 text-orange-600 dark:text-orange-400 px-4 py-1.5 rounded-full text-sm font-bold mb-4">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                Try Out Online
            </div>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-gray-900 dark:text-white">Pilih Paket Ujian</h2>
            <p class="text-gray-500 dark:text-gray-400 mt-2 text-sm">Pilih paket try out lalu klik Mulai</p>
        </div>

        @if ($this->availablePackages->count() > 0)
            <div class="flex flex-col gap-4 mb-8">
               @foreach ($this->availablePackages as $pkg)
<div wire:click="selectPackage({{ $pkg->id }})"
     class="pkg-card {{ $packageId == $pkg->id ? 'selected' : '' }} flex flex-col gap-3">
    
    <div class="pkg-card__check">
        <svg class="w-3.5 h-3.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/>
        </svg>
    </div>

    <div>
        <h3 class="font-bold text-gray-900 dark:text-white pr-8 text-lg flex items-center gap-2">
            {{ $pkg->title }}
            @if ($pkg->access_code)
            <svg class="w-4 h-4 text-orange-500" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/>
            </svg>
            @endif
        </h3>
        @if ($pkg->description)
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1 leading-relaxed">{{ $pkg->description }}</p>
        @endif
    </div>

    <div class="flex flex-wrap items-center gap-2 mt-auto pt-2">
        <span class="pkg-badge">
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ $pkg->duration_minutes }} menit
        </span>
        <span class="pkg-badge">
            <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            Lulus ≥ {{ $pkg->passing_grade }}%
        </span>
    </div>
</div>
@endforeach
            </div>

            @if ($package)
            <div class="flex flex-col items-center gap-6 mt-4">
                @if ($package->access_code)
                <div class="w-full max-w-xs transition-all animate-in fade-in slide-in-from-bottom-2">
                    <label class="block text-xs font-bold text-gray-500 uppercase tracking-wider mb-2 text-center">
                        Kode Akses Diperlukan
                    </label>
                    <div class="relative group">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-gray-400 group-focus-within:text-orange-500 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <input type="text" 
                               wire:model="tokenInput"
                               placeholder="Masukkan Kode Ujian"
                               class="block w-full pl-11 pr-4 py-3.5 bg-white dark:bg-gray-800 border-2 border-gray-200 dark:border-gray-700 rounded-2xl text-center font-bold tracking-[0.2em] text-lg focus:border-orange-500 focus:ring-0 transition-all placeholder:tracking-normal placeholder:font-medium placeholder:text-sm">
                    </div>
                </div>
                @endif

                <button
                    x-on:click="
                        if(document.documentElement.requestFullscreen){
                            document.documentElement.requestFullscreen().catch(()=>{});
                        }
                        $wire.startExam();
                    "
                    class="btn-start">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Mulai Try Out
                </button>
            </div>
            @endif
        @else
            <div class="text-center py-16">
                <div class="w-16 h-16 mx-auto bg-gray-100 dark:bg-gray-800 rounded-2xl flex items-center justify-center mb-4">
                    <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <h3 class="font-bold text-gray-900 dark:text-white mb-1">Tidak Ada Paket</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada paket try out yang tersedia.</p>
            </div>
        @endif
    </div>

    {{-- ── 2. ACTIVE EXAM ── --}}
    @elseif ($examStarted && !$examFinished)
    <div x-data="examLock()" x-init="init()">

        {{-- Sticky Top Bar --}}
        <div class="exam-topbar">
            <span class="exam-topbar__label">Ujian Berlangsung</span>
            <div x-data="{ t: @entangle('timeRemaining') }"
                 x-effect="setInterval(()=>{ if(t>0){t--}else{$wire.timeUp()} }, 1000)"
                 :class="timerStyle(t)"
                 class="exam-timer">
                <svg class="w-4 h-4 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span x-text="fmt(t)"></span>
            </div>
        </div>

        {{-- Fullscreen Enforcement Overlay --}}
        <div x-show="!isFullscreen && !examFinished" class="fs-overlay" x-cloak>
            <div class="w-20 h-20 bg-orange-500/20 rounded-full flex items-center justify-center mb-5">
                <svg class="w-10 h-10 text-orange-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"/>
                </svg>
            </div>
            <h2 class="text-2xl font-extrabold mb-3">Kembali ke Layar Penuh</h2>
            <p class="text-gray-400 text-sm mb-8 max-w-xs">Ujian ini diproteksi. Wajib mode fullscreen untuk melanjutkan.</p>
            <button @click="enterFs()"
                class="px-8 py-3 bg-orange-500 hover:bg-orange-600 rounded-xl font-bold text-white transition mb-3 w-full max-w-xs">
                Aktifkan Layar Penuh
            </button>
            <button wire:click="confirmSubmit" 
                class="px-8 py-3 bg-white/5 hover:bg-red-500/20 border border-white/10 hover:border-red-500/50 rounded-xl font-bold text-gray-400 hover:text-red-400 transition w-full max-w-xs flex items-center justify-center gap-2 mt-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                </svg>
                Selesaikan & Keluar Ujian
            </button>
        </div>

        {{-- Main Grid --}}
        <div class="exam-grid">

            {{-- ── Question Column (SCROLLABLE AREA) ── --}}
            <div class="q-col">
                <div class="q-card">
                    {{-- Header --}}
                    <div class="q-card__header">
                        <div class="q-number">
                            Soal {{ $currentQuestionIndex + 1 }}
                            <span>/ {{ count($questions) }}</span>
                        </div>
                        <div class="q-progress-wrap">
                            <span class="q-progress-text">{{ $this->answeredQuestionsCount }} terjawab</span>
                            <div class="q-progress-bar">
                                <div class="q-progress-fill" style="width:{{ $this->progressPercentage }}%"></div>
                            </div>
                        </div>
                    </div>

                    {{-- Body --}}
                    <div class="q-body">
                        @if ($this->currentQuestion)
                            @if ($this->currentQuestion->question_text)
                            <div class="q-text prose dark:prose-invert max-w-none">
                                {!! $this->currentQuestion->question_text !!}
                            </div>
                            @endif

                            @if ($this->currentQuestion->question_image)
                            <div class="mb-5">
                                <img src="{{ Storage::url($this->currentQuestion->question_image) }}"
                                     class="rounded-xl w-full max-h-72 object-contain bg-gray-50 dark:bg-gray-900 p-2 border border-gray-100 dark:border-gray-700">
                            </div>
                            @endif

                            <div class="option-list">
                                @foreach ($this->currentQuestion->options as $opt)
                                @php $selected = ($userAnswers[$this->currentQuestion->id] ?? null) == $opt->id; @endphp
                                <div wire:click="selectAnswer({{ $this->currentQuestion->id }}, {{ $opt->id }})"
                                     class="option-item {{ $selected ? 'selected' : '' }}">
                                    <div class="option-badge">{{ chr(64 + $opt->order_number) }}</div>
                                    <div class="option-text">{{ $opt->option_text }}</div>
                                    @if ($selected)
                                    <svg class="option-check w-5 h-5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    @endif
                                </div>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    {{-- Desktop nav buttons --}}
                    <div class="q-nav hidden lg:flex">
                        <button wire:click="previousQuestion" class="btn btn--ghost" style="flex:1;"
                            {{ $currentQuestionIndex === 0 ? 'disabled' : '' }}>
                            ← Sebelumnya
                        </button>
                        
                        @if ($currentQuestionIndex === count($questions) - 1)
                            @if ($firstUnansweredIndex !== null)
                                <button wire:click="goToQuestion({{ $firstUnansweredIndex }})" class="btn btn--warning" style="flex:1;">
                                    Ke Soal Kosong →
                                </button>
                            @else
                                <button wire:click="confirmSubmit" class="btn btn--danger" style="flex:1;">
                                    ✓ Selesai
                                </button>
                            @endif
                        @else
                            <button wire:click="nextQuestion" class="btn btn--primary" style="flex:1;">
                                Berikutnya →
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            {{-- ── Sidebar (Desktop only) (SCROLLABLE AREA) ── --}}
            <div class="sidebar-col hidden lg:flex flex-col gap-4">
                <div class="sidebar-card">
                    <div class="sidebar-title">
                        <svg class="w-4 h-4 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        Navigasi Soal
                    </div>
                    <div class="qnav-grid mb-5">
                        @foreach ($questions as $i => $q)
                        <button wire:click="goToQuestion({{ $i }})"
                            class="qnav-btn
                                {{ $currentQuestionIndex === $i ? 'current' : '' }}
                                {{ isset($userAnswers[$q->id]) && $currentQuestionIndex !== $i ? 'answered' : '' }}">
                            {{ $i + 1 }}
                        </button>
                        @endforeach
                    </div>

                    {{-- Legend --}}
                    <div class="flex gap-3 mb-5 text-xs font-semibold text-gray-500">
                        <span class="flex items-center gap-1.5">
                            <span class="w-3 h-3 rounded-sm bg-orange-500 flex-shrink-0"></span> Aktif
                        </span>
                        <span class="flex items-center gap-1.5">
                            <span class="w-3 h-3 rounded-sm bg-green-500 flex-shrink-0"></span> Dijawab
                        </span>
                        <span class="flex items-center gap-1.5">
                            <span class="w-3 h-3 rounded-sm bg-gray-200 dark:bg-gray-600 flex-shrink-0"></span> Belum
                        </span>
                    </div>

                    <button wire:click="confirmSubmit" class="btn btn--danger w-full">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        Selesaikan Ujian
                    </button>
                </div>

                <div class="integrity-badge">
                    <svg class="w-5 h-5 text-blue-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M2.166 4.9L10 1.55l7.834 3.35a1 1 0 01.666.942V15c0 3.313-2.687 6-6 6s-6-2.687-6-6V5.842a1 1 0 01.666-.942z" clip-rule="evenodd"/>
                    </svg>
                    <div>
                        <p class="text-xs font-bold text-blue-800 dark:text-blue-300 mb-0.5">DIAWASI SISTEM</p>
                        <p class="text-xs text-blue-700 dark:text-blue-400 leading-relaxed">Shortcut & klik kanan diblokir. Keluar fullscreen akan menutup soal otomatis.</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── Mobile Bottom Bar ── --}}
        <div class="mobile-nav-strip">
            <button wire:click="previousQuestion" class="btn btn--ghost"
                style="flex:0 0 auto; padding: .7rem 1rem; min-width: 80px;"
                {{ $currentQuestionIndex === 0 ? 'disabled' : '' }}>
                ← Prev
            </button>

            {{-- Scrollable Question Numbers --}}
            <div class="flex-1 overflow-x-auto py-1 px-1 flex gap-1.5 items-center scroll-smooth" style="scrollbar-width: none; -ms-overflow-style: none;">
                <style>
                    .mobile-nav-strip .overflow-x-auto::-webkit-scrollbar { display: none; }
                </style>
                @foreach ($questions as $i => $q)
                <button wire:click="goToQuestion({{ $i }})"
                    class="qnav-btn flex-shrink-0 flex items-center justify-center
                        {{ $currentQuestionIndex === $i ? 'current' : '' }}
                        {{ isset($userAnswers[$q->id]) && $currentQuestionIndex !== $i ? 'answered' : '' }}"
                    style="width: 2.25rem; height: 2.25rem; padding: 0;">
                    {{ $i + 1 }}
                </button>
                @endforeach
            </div>

            @if ($currentQuestionIndex === count($questions) - 1)
                @if ($firstUnansweredIndex !== null)
                    <button wire:click="goToQuestion({{ $firstUnansweredIndex }})" class="btn btn--warning"
                        style="flex:0 0 auto; padding: .7rem .9rem; font-size: .75rem; min-width: 95px;">
                        Ke Kosong
                    </button>
                @else
                    <button wire:click="confirmSubmit" class="btn btn--danger"
                        style="flex:0 0 auto; padding: .7rem .9rem; font-size: .75rem; min-width: 80px;">
                        ✓ Selesai
                    </button>
                @endif
            @else
                <button wire:click="nextQuestion" class="btn btn--primary"
                    style="flex:0 0 auto; padding: .7rem 1rem; min-width: 80px;">
                    Next →
                </button>
            @endif
        </div>

        {{-- ── Confirm Modal ── --}}
        @if ($showConfirmSubmit)
        <div class="modal-backdrop">
            <div class="modal-box">
                <div class="w-16 h-16 bg-red-100 dark:bg-red-900/30 rounded-full flex items-center justify-center mx-auto mb-5">
                    <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-extrabold text-gray-900 dark:text-white mb-2">Selesaikan Ujian?</h3>

                @php
                    $unanswered = count($questions) - $this->answeredQuestionsCount;
                @endphp
                @if ($unanswered > 0)
                <p class="text-sm text-amber-600 dark:text-amber-400 font-semibold mb-2">
                    ⚠️ {{ $unanswered }} soal belum dijawab
                </p>
                @endif
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-7">
                    Ujian yang sudah disubmit tidak dapat diulangi.
                </p>
                <div class="flex gap-3">
                    <button wire:click="cancelSubmit" class="btn btn--ghost" style="flex:1; padding: .85rem 1rem;">Batal</button>
                    <button wire:click="submitExam"   class="btn btn--danger"  style="flex:1; padding: .85rem 1rem;">Ya, Submit!</button>
                </div>
            </div>
        </div>
        @endif

    </div>{{-- /examLock --}}

    {{-- ── 3. FINISHED SCREEN ── --}}
    @elseif ($examFinished)
    <div class="finished-shell">
        <div class="finished-hero">
            <div class="finished-icon">
                <svg class="w-10 h-10" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <h2 class="text-3xl font-extrabold mb-2">Try Out Selesai!</h2>
            <p class="text-green-100 text-sm">Terima kasih telah menyelesaikan ujian 🎉</p>
        </div>

        <div class="finished-actions">
            <a href="{{ \Modules\TryoutOnline\Filament\Pages\TryoutHistory::getUrl() }}"
               class="btn btn--info" style="width:100%; padding: 1rem;">
                Lihat Riwayat & Pembahasan
            </a>
            <a href="{{ \Modules\TryoutOnline\Filament\Pages\TryoutRanking::getUrl() }}"
               class="btn btn--rank" style="width:100%; padding: 1rem;">
                Lihat Ranking
            </a>
            <button wire:click="resetExam"
                class="btn btn--primary" style="width:100%; padding: 1rem;">
                Try Out Baru
            </button>
        </div>
    </div>
    @endif

</div>{{-- /root --}}
</x-filament-panels::page>