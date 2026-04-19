<x-filament-panels::page>
@include('tutorial::components.styles')

<style>
@import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Fraunces:ital,wght@0,700;1,500&display=swap');

:root {
    --lms-accent:    #ea580c;
    --lms-accent-lt: #fff7ed;
    --lms-accent-dk: #c2410c;
    --lms-card-bg:   #ffffff;
    --lms-card-bdr:  #e2e8f0;
    --lms-text:      #0f172a;
    --lms-muted:     #64748b;
    --lms-subtle:    #f8fafc;
    --lms-radius:    16px;
    --lms-font:      'DM Sans', sans-serif;
    --lms-head:      'Fraunces', serif;
}
.dark {
    --lms-card-bg:   #1e293b;
    --lms-card-bdr:  #334155;
    --lms-text:      #f1f5f9;
    --lms-muted:     #94a3b8;
    --lms-subtle:    #0f172a;
    --lms-accent-lt: #431407;
}

.lms-wrap { font-family: var(--lms-font); }

/* Hero */
.lms-hero {
    position: relative;
    overflow: hidden;
    border-radius: var(--lms-radius);
    padding: 52px 40px 44px;
    background: var(--lms-subtle);
    border: 1px solid var(--lms-card-bdr);
}
.lms-hero::before {
    content: '';
    position: absolute;
    top: -80px; right: -80px;
    width: 320px; height: 320px;
    border-radius: 50%;
    background: radial-gradient(circle, #fed7aa44 0%, transparent 70%);
    pointer-events: none;
}
.lms-hero::after {
    content: '';
    position: absolute;
    bottom: -40px; left: 40%;
    width: 200px; height: 200px;
    border-radius: 50%;
    background: radial-gradient(circle, #bfdbfe33 0%, transparent 70%);
    pointer-events: none;
}
.lms-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 12px;
    border-radius: 20px;
    background: var(--lms-accent-lt);
    color: var(--lms-accent);
    font-size: 11px;
    font-weight: 600;
    letter-spacing: .07em;
    text-transform: uppercase;
    margin-bottom: 18px;
}
.lms-hero-title {
    font-family: var(--lms-head);
    font-size: clamp(1.75rem, 3.5vw, 2.75rem);
    font-weight: 700;
    color: var(--lms-text);
    line-height: 1.15;
    margin-bottom: 10px;
}
.lms-hero-title em { font-style: italic; color: var(--lms-accent); }
.lms-hero-sub {
    font-size: .9375rem;
    color: var(--lms-muted);
    margin-bottom: 32px;
    max-width: 440px;
}
.lms-search-wrap { max-width: 500px; position: relative; }
.lms-search-input {
    width: 100%;
    padding: 13px 44px 13px 46px;
    border-radius: 12px;
    border: 1.5px solid var(--lms-card-bdr);
    background: var(--lms-card-bg);
    color: var(--lms-text);
    font-family: var(--lms-font);
    font-size: .9375rem;
    outline: none;
    transition: border-color .18s, box-shadow .18s;
    box-shadow: 0 1px 4px rgba(0,0,0,.06);
}
.lms-search-input::placeholder { color: var(--lms-muted); }
.lms-search-input:focus {
    border-color: var(--lms-accent);
    box-shadow: 0 0 0 3px #ea580c1a;
}
.lms-search-ico {
    position: absolute; left: 15px; top: 50%;
    transform: translateY(-50%);
    width: 17px; height: 17px;
    color: var(--lms-muted); pointer-events: none;
}
.lms-search-clear {
    position: absolute; right: 12px; top: 50%;
    transform: translateY(-50%);
    width: 26px; height: 26px;
    border-radius: 50%; border: none;
    background: var(--lms-card-bdr);
    color: var(--lms-muted);
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; transition: background .15s, color .15s;
}
.lms-search-clear:hover { background: #fee2e2; color: #dc2626; }

/* Results bar */
.lms-results-bar {
    display: flex; align-items: center; gap: 8px;
    padding: 10px 16px; border-radius: 10px;
    background: var(--lms-accent-lt);
    border: 1px solid #fed7aa;
    font-size: .875rem;
    color: var(--lms-accent-dk);
}
.dark .lms-results-bar { border-color: #7c2d12; }

/* Section header */
.lms-sec-head {
    display: flex; align-items: baseline;
    justify-content: space-between;
    margin-bottom: 18px;
}
.lms-sec-title {
    font-family: var(--lms-head);
    font-size: 1.2rem; font-weight: 700;
    color: var(--lms-text);
}
.lms-sec-count { font-size: .8125rem; color: var(--lms-muted); }

/* Grid */
.lms-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(250px, 1fr));
    gap: 18px;
}

/* Card */
.lms-card {
    background: var(--lms-card-bg);
    border: 1px solid var(--lms-card-bdr);
    border-radius: var(--lms-radius);
    overflow: hidden;
    cursor: pointer;
    display: flex; flex-direction: column;
    transition: transform .2s, box-shadow .2s, border-color .2s;
}
.lms-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 16px 40px rgba(0,0,0,.1);
    border-color: #fdba74;
}
.lms-card:active { transform: translateY(-1px); }

/* Thumb */
.lms-thumb {
    height: 124px; position: relative;
    display: flex; align-items: center; justify-content: center;
    background: #1e293b; overflow: hidden;
}
.lms-thumb-dots {
    position: absolute; inset: 0; opacity: .07;
    background-image: radial-gradient(circle at 1px 1px, #fff 1px, transparent 0);
    background-size: 18px 18px;
}
.lms-thumb-orb {
    position: absolute; bottom: -36px; right: -36px;
    width: 110px; height: 110px; border-radius: 50%; opacity: .4;
}
.lms-thumb-orb2 {
    position: absolute; top: -20px; left: -20px;
    width: 70px; height: 70px; border-radius: 50%; opacity: .2;
}
.lms-play {
    position: relative; z-index: 2;
    width: 42px; height: 42px; border-radius: 50%;
    background: rgba(255,255,255,.15);
    border: 1.5px solid rgba(255,255,255,.25);
    display: flex; align-items: center; justify-content: center;
    transition: background .2s, transform .2s;
}
.lms-card:hover .lms-play { background: rgba(255,255,255,.28); transform: scale(1.1); }
.lms-play svg { width: 18px; height: 18px; color: #fff; margin-left: 2px; }
.lms-vid-badge {
    position: absolute; top: 10px; right: 10px; z-index: 2;
    padding: 2px 8px; border-radius: 20px;
    background: rgba(0,0,0,.5);
    backdrop-filter: blur(4px);
    color: #fff; font-size: 11px; font-weight: 600;
    border: 1px solid rgba(255,255,255,.12);
}
.lms-status-dot {
    position: absolute; top: 10px; left: 10px; z-index: 2;
    width: 8px; height: 8px; border-radius: 50%;
    border: 1.5px solid rgba(255,255,255,.5);
}

/* Body */
.lms-body {
    padding: 16px 18px 18px;
    display: flex; flex-direction: column; flex: 1; gap: 12px;
}
.lms-title {
    font-size: .9375rem; font-weight: 600;
    color: var(--lms-text); line-height: 1.45;
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
    min-height: 2.6em;
}
.lms-meta {
    display: flex; align-items: center; gap: 14px;
}
.lms-meta-item {
    display: flex; align-items: center; gap: 4px;
    font-size: 11.5px; color: var(--lms-muted);
}
.lms-meta-item svg { width: 12px; height: 12px; flex-shrink: 0; }

/* Progress */
.lms-prog-labels {
    display: flex; justify-content: space-between;
    font-size: 11px; color: var(--lms-muted);
    margin-bottom: 5px;
}
.lms-prog-labels span:last-child { font-weight: 600; color: var(--lms-accent); }
.lms-prog-track {
    height: 4px; border-radius: 99px;
    background: var(--lms-card-bdr); overflow: hidden;
}
.lms-prog-fill {
    height: 100%; border-radius: 99px;
    background: linear-gradient(90deg, #fb923c, #ea580c);
    transition: width .4s ease;
}

/* CTA */
.lms-cta {
    display: flex; align-items: center;
    justify-content: center; gap: 6px;
    padding: 10px 16px; border-radius: 10px;
    border: none; width: 100%; margin-top: auto;
    background: var(--lms-accent-lt);
    color: var(--lms-accent);
    font-family: var(--lms-font);
    font-size: 13px; font-weight: 600;
    cursor: pointer; transition: background .18s, color .18s;
}
.lms-card:hover .lms-cta { background: var(--lms-accent); color: #fff; }
.lms-cta svg { width: 13px; height: 13px; }

/* Empty */
.lms-empty {
    grid-column: 1 / -1;
    text-align: center; padding: 72px 32px;
    background: var(--lms-card-bg);
    border: 1.5px dashed var(--lms-card-bdr);
    border-radius: var(--lms-radius);
}
.lms-empty-ico {
    width: 60px; height: 60px; border-radius: 50%;
    background: var(--lms-subtle);
    display: flex; align-items: center;
    justify-content: center; margin: 0 auto 18px;
}
.lms-empty-ico svg { width: 26px; height: 26px; color: var(--lms-muted); }
.lms-empty-title {
    font-family: var(--lms-head);
    font-size: 1.2rem; font-weight: 700;
    color: var(--lms-text); margin-bottom: 8px;
}
.lms-empty-desc {
    font-size: .875rem; color: var(--lms-muted);
    max-width: 340px; margin: 0 auto 24px; line-height: 1.65;
}
.lms-empty-btn {
    display: inline-flex; align-items: center; gap: 6px;
    padding: 10px 20px; border-radius: 10px;
    border: none; background: var(--lms-accent); color: #fff;
    font-family: var(--lms-font); font-size: 13px; font-weight: 600;
    cursor: pointer; transition: background .18s;
}
.lms-empty-btn:hover { background: var(--lms-accent-dk); }
.lms-empty-btn svg { width: 13px; height: 13px; }

.lms-pager { display: flex; justify-content: center; }

/* Accent palettes per card */
.lms-card[data-c="0"] .lms-thumb-orb  { background: #f97316; }
.lms-card[data-c="0"] .lms-thumb-orb2 { background: #fbbf24; }
.lms-card[data-c="1"] .lms-thumb-orb  { background: #0ea5e9; }
.lms-card[data-c="1"] .lms-thumb-orb2 { background: #38bdf8; }
.lms-card[data-c="2"] .lms-thumb-orb  { background: #a855f7; }
.lms-card[data-c="2"] .lms-thumb-orb2 { background: #e879f9; }
.lms-card[data-c="3"] .lms-thumb-orb  { background: #10b981; }
.lms-card[data-c="3"] .lms-thumb-orb2 { background: #34d399; }
.lms-card[data-c="4"] .lms-thumb-orb  { background: #f43f5e; }
.lms-card[data-c="4"] .lms-thumb-orb2 { background: #fb7185; }

.lms-card[data-c="0"] .lms-status-dot { background: #f97316; }
.lms-card[data-c="1"] .lms-status-dot { background: #0ea5e9; }
.lms-card[data-c="2"] .lms-status-dot { background: #a855f7; }
.lms-card[data-c="3"] .lms-status-dot { background: #10b981; }
.lms-card[data-c="4"] .lms-status-dot { background: #f43f5e; }

@media (max-width: 640px) {
    .lms-hero { padding: 32px 20px 28px; }
    .lms-grid { grid-template-columns: 1fr 1fr; gap: 12px; }
}
@media (max-width: 400px) {
    .lms-grid { grid-template-columns: 1fr; }
}
</style>

<div class="lms-wrap space-y-6">

    {{-- Hero --}}
    <div class="lms-hero">
        <div class="lms-eyebrow">
            <x-heroicon-o-academic-cap class="w-3 h-3" />
            Learning Center
        </div>
        <h1 class="lms-hero-title">
            Tingkatkan skill Anda<br>dengan <em>tutorial terbaik</em>
        </h1>
        <p class="lms-hero-sub">Video berkualitas tinggi — belajar kapan saja, di mana saja.</p>

        <div class="lms-search-wrap">
            <x-heroicon-o-magnifying-glass class="lms-search-ico" />
            <input
                type="text"
                wire:model.live.debounce.300ms="search"
                placeholder="Cari tutorial…"
                class="lms-search-input"
            />
            @if($search)
                <button wire:click="clearSearch" class="lms-search-clear" aria-label="Hapus">
                    <x-heroicon-o-x-mark class="w-3.5 h-3.5" />
                </button>
            @endif
        </div>
    </div>

    {{-- Results bar --}}
    @if($search)
        <div class="lms-results-bar">
            <x-heroicon-o-funnel class="w-4 h-4 flex-shrink-0" />
            <span>
                <strong>{{ $this->tutorials->total() }}</strong> hasil untuk
                "<strong>{{ $search }}</strong>"
            </span>
        </div>
    @endif

    {{-- Grid --}}
    <div>
        @if(!$search)
            <div class="lms-sec-head">
                <span class="lms-sec-title">Semua Tutorial</span>
                <span class="lms-sec-count">{{ $this->tutorials->total() }} tersedia</span>
            </div>
        @endif

        <div class="lms-grid">
            @forelse($this->tutorials as $i => $tutorial)
                @php $progress = $tutorial->getUserProgress(); @endphp
                <div
                    class="lms-card"
                    data-c="{{ $i % 5 }}"
                    wire:click="$dispatch('navigate-to-tutorial', { tutorialId: {{ $tutorial->id }} })"
                >
                    <div class="lms-thumb">
                        <div class="lms-thumb-dots"></div>
                        <div class="lms-thumb-orb"></div>
                        <div class="lms-thumb-orb2"></div>

                        <div class="lms-status-dot"></div>

                        <div class="lms-vid-badge">
                            {{ $tutorial->tutorialVideos->count() }}
                            {{ $tutorial->tutorialVideos->count() > 1 ? 'Videos' : 'Video' }}
                        </div>

                        <div class="lms-play">
                            <x-heroicon-s-play />
                        </div>
                    </div>

                    <div class="lms-body">
                        <h3 class="lms-title">{{ $tutorial->name }}</h3>

                        <div class="lms-meta">
                            <span class="lms-meta-item">
                                <x-heroicon-o-clock />
                                {{ $tutorial->tutorialVideos->count() * 10 }} mnt
                            </span>
                            <span class="lms-meta-item">
                                <x-heroicon-o-calendar />
                                {{ $tutorial->created_at->format('M Y') }}
                            </span>
                        </div>

                        <div>
                            <div class="lms-prog-labels">
                                <span>Progress</span>
                                <span>{{ $progress }}%</span>
                            </div>
                            <div class="lms-prog-track">
                                <div class="lms-prog-fill" style="width: {{ $progress }}%"></div>
                            </div>
                        </div>

                        <button class="lms-cta">
                            <x-heroicon-o-play />
                            {{ $progress > 0 ? 'Lanjutkan' : 'Mulai Belajar' }}
                        </button>
                    </div>
                </div>
            @empty
                <div class="lms-empty">
                    <div class="lms-empty-ico">
                        <x-heroicon-o-academic-cap />
                    </div>
                    <h3 class="lms-empty-title">
                        @if($search) Tidak ada hasil @else Belum ada tutorial @endif
                    </h3>
                    <p class="lms-empty-desc">
                        @if($search)
                            Coba gunakan kata kunci lain atau hapus filter pencarian.
                        @else
                            Tutorial akan segera hadir. Pantau terus untuk update terbaru!
                        @endif
                    </p>
                    @if($search)
                        <button wire:click="clearSearch" class="lms-empty-btn">
                            <x-heroicon-o-x-mark />
                            Hapus Pencarian
                        </button>
                    @endif
                </div>
            @endforelse
        </div>
    </div>

    {{-- Pagination --}}
    @if($this->tutorials->hasPages())
        <div class="lms-pager">
            {{ $this->tutorials->links() }}
        </div>
    @endif

</div>
</x-filament-panels::page>