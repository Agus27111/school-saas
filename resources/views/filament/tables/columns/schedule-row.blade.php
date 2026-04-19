{{--
    Path: resources/views/filament/tables/columns/schedule-row.blade.php

    Warna dot per mata pelajaran
--}}
@php
    $subjectColors = [
        'Matematika'       => '#2563eb',
        'Bahasa Indonesia' => '#7c3aed',
        'IPA'              => '#059669',
        'IPS'              => '#d97706',
        'Bahasa Inggris'   => '#db2777',
        'PPKN'             => '#dc2626',
        'Penjaskes'        => '#0891b2',
        'Seni Budaya'      => '#7c3aed',
        'TIK'              => '#4f46e5',
        'Agama'            => '#65a30d',
    ];

    $subjectName = $getRecord()->subject?->name ?? '—';
    $color       = $subjectColors[$subjectName] ?? '#6b7280';
    $startTime   = $getRecord()->start_time
                    ? \Carbon\Carbon::parse($getRecord()->start_time)->format('H:i')
                    : '—';
    $endTime     = $getRecord()->end_time
                    ? \Carbon\Carbon::parse($getRecord()->end_time)->format('H:i')
                    : '—';
    $className   = $getRecord()->classes?->name ?? '—';
    $teacherName = $getRecord()->teacher?->user?->name ?? '—';
    $room        = $getRecord()->room ?? null;
    $period      = $getRecord()->slot?->period_number ?? '—';

    // Warna JP badge (amber)
    $jpBg   = '#fffbeb';
    $jpText = '#92400e';
@endphp

<div class="schedule-row-card">
    {{-- Kolom waktu --}}
    <div class="src-time">
        <span class="src-time-start">{{ $startTime }}</span>
        <div class="src-time-line"></div>
        <span class="src-time-end">{{ $endTime }}</span>
    </div>

    {{-- Kolom utama --}}
    <div class="src-main">
        <div class="src-top">
            <div class="src-subject-wrap">
                <span class="src-dot" style="background: {{ $color }}"></span>
                <span class="src-subject-name">{{ $subjectName }}</span>
            </div>
            <span class="src-jp-badge" style="background: {{ $jpBg }}; color: {{ $jpText }}">
                JP {{ $period }}
            </span>
        </div>

        <div class="src-meta">
            {{-- Guru --}}
            <span class="src-meta-item">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="none"
                     stroke="currentColor" stroke-width="1.4" class="src-icon">
                    <path d="M8 8a3 3 0 100-6 3 3 0 000 6zM2 14s0-4 6-4 6 4 6 4"/>
                </svg>
                {{ $teacherName }}
            </span>

            <span class="src-dot-sep"></span>

            {{-- Kelas --}}
            <span class="src-meta-item">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="none"
                     stroke="currentColor" stroke-width="1.4" class="src-icon">
                    <path d="M3 2h10a1 1 0 011 1v10a1 1 0 01-1 1H3a1 1 0 01-1-1V3a1 1 0 011-1zM5 2v12"/>
                </svg>
                {{ $className }}
            </span>

            @if ($room)
                <span class="src-dot-sep"></span>

                {{-- Ruangan --}}
                <span class="src-meta-item">
                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 16 16" fill="none"
                         stroke="currentColor" stroke-width="1.4" class="src-icon">
                        <path d="M8 2C5.8 2 4 3.8 4 6c0 3 4 8 4 8s4-5 4-8c0-2.2-1.8-4-4-4z"/>
                        <circle cx="8" cy="6" r="1.5"/>
                    </svg>
                    {{ $room }}
                </span>
            @endif
        </div>
    </div>
</div>

@once
<style>
.schedule-row-card {
    display: flex;
    align-items: flex-start;
    gap: 14px;
    padding: 4px 2px;
    width: 100%;
}

/* ── Kolom waktu ─────────────────────────── */
.src-time {
    display: flex;
    flex-direction: column;
    align-items: center;
    min-width: 42px;
    flex-shrink: 0;
    padding-top: 2px;
}

.src-time-start {
    font-size: 0.875rem;
    font-weight: 600;
    color: rgb(37 99 235);         /* primary blue */
    line-height: 1;
    white-space: nowrap;
}

.dark .src-time-start {
    color: rgb(96 165 250);
}

.src-time-line {
    width: 1px;
    flex: 1;
    min-height: 16px;
    margin: 4px 0;
    background: rgb(203 213 225);
}

.dark .src-time-line {
    background: rgb(71 85 105);
}

.src-time-end {
    font-size: 0.72rem;
    color: rgb(100 116 139);
    line-height: 1;
    white-space: nowrap;
}

.dark .src-time-end {
    color: rgb(148 163 184);
}

/* ── Kolom utama ─────────────────────────── */
.src-main {
    flex: 1;
    min-width: 0;
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.src-top {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
}

.src-subject-wrap {
    display: flex;
    align-items: center;
    gap: 7px;
    min-width: 0;
}

.src-dot {
    width: 9px;
    height: 9px;
    border-radius: 50%;
    flex-shrink: 0;
}

.src-subject-name {
    font-size: 0.9375rem;
    font-weight: 600;
    color: rgb(15 23 42);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.dark .src-subject-name {
    color: rgb(241 245 249);
}

.src-jp-badge {
    display: inline-flex;
    align-items: center;
    padding: 3px 9px;
    border-radius: 9999px;
    font-size: 0.72rem;
    font-weight: 600;
    flex-shrink: 0;
    white-space: nowrap;
}

.dark .src-jp-badge {
    background: rgb(120 53 15) !important;
    color: rgb(253 230 138) !important;
}

/* ── Meta row ────────────────────────────── */
.src-meta {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: wrap;
}

.src-meta-item {
    display: inline-flex;
    align-items: center;
    gap: 4px;
    font-size: 0.78rem;
    color: rgb(100 116 139);
}

.dark .src-meta-item {
    color: rgb(148 163 184);
}

.src-icon {
    width: 11px;
    height: 11px;
    flex-shrink: 0;
    color: rgb(148 163 184);
}

.src-dot-sep {
    width: 3px;
    height: 3px;
    border-radius: 50%;
    background: rgb(203 213 225);
    flex-shrink: 0;
}

.dark .src-dot-sep {
    background: rgb(71 85 105);
}

/* ── Responsive: stack on mobile ─────────── */
@media (max-width: 640px) {
    .src-top {
        flex-wrap: wrap;
        gap: 4px;
    }

    .src-meta {
        gap: 4px;
    }
}
</style>
@endonce