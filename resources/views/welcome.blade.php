<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EduHUB — Portal Login</title>
    <meta name="description" content="Portal login terpadu untuk EduHUB. Login sebagai siswa, guru, atau manager.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:         #0d0f14;
            --card-bg:    rgba(255,255,255,0.04);
            --border:     rgba(255,255,255,0.08);
            --border-act: rgba(255,255,255,0.18);
            --text:       #f0f2f5;
            --muted:      #7a8494;
            --accent-s:   #f59e0b; /* student  - amber  */
            --accent-t:   #3b82f6; /* teacher  - blue   */
            --accent-m:   #8b5cf6; /* manager  - violet */
            --glow-s:     rgba(245,158,11,.18);
            --glow-t:     rgba(59,130,246,.18);
            --glow-m:     rgba(139,92,246,.18);
        }

        html, body {
            height: 100%;
            font-family: 'Inter', system-ui, sans-serif;
            background: var(--bg);
            color: var(--text);
            overflow-x: hidden;
        }

        /* ── Animated background ── */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background:
                radial-gradient(ellipse 70% 50% at 20% 20%, rgba(245,158,11,.07) 0%, transparent 60%),
                radial-gradient(ellipse 60% 50% at 80% 80%, rgba(59,130,246,.07) 0%, transparent 60%),
                radial-gradient(ellipse 50% 40% at 50% 50%, rgba(139,92,246,.05) 0%, transparent 60%);
            pointer-events: none;
            z-index: 0;
        }

        /* ── Grid noise ── */
        body::after {
            content: '';
            position: fixed;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='60' height='60'%3E%3Crect width='60' height='60' fill='none'/%3E%3Cpath d='M60 0L0 0 0 60' stroke='rgba(255,255,255,.025)' stroke-width='1' fill='none'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 0;
        }

        /* ── Layout ── */
        .wrapper {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem 1rem;
        }

        /* ── Logo / Header ── */
        .brand {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 2.5rem;
            animation: fadeDown .6s ease both;
        }

        .brand-icon {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 24px rgba(245,158,11,.4);
            flex-shrink: 0;
        }

        .brand-icon svg { width: 24px; height: 24px; color: #fff; }

        .brand-text h1 {
            font-size: 1.35rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            line-height: 1.2;
        }

        .brand-text span {
            font-size: 0.78rem;
            color: var(--muted);
            font-weight: 400;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }

        /* ── Card ── */
        .card {
            width: 100%;
            max-width: 460px;
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 20px;
            backdrop-filter: blur(20px);
            overflow: hidden;
            box-shadow:
                0 0 0 1px rgba(255,255,255,.04),
                0 24px 64px rgba(0,0,0,.4);
            animation: fadeUp .6s ease .1s both;
        }

        /* ── Tab bar ── */
        .tabs {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            border-bottom: 1px solid var(--border);
        }

        .tab {
            padding: 1rem 0.5rem;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0.4rem;
            font-size: 0.8rem;
            font-weight: 500;
            color: var(--muted);
            border: none;
            background: none;
            transition: color .2s, background .2s;
            user-select: none;
            position: relative;
        }

        .tab:not(:last-child) { border-right: 1px solid var(--border); }

        .tab-icon {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            transition: background .25s, box-shadow .25s, transform .25s;
            background: rgba(255,255,255,.06);
        }

        .tab-icon svg { width: 18px; height: 18px; }

        /* Active states per role */
        .tab.active-s { color: var(--accent-s); }
        .tab.active-t { color: var(--accent-t); }
        .tab.active-m { color: var(--accent-m); }

        .tab.active-s .tab-icon {
            background: rgba(245,158,11,.15);
            box-shadow: 0 0 14px rgba(245,158,11,.25);
            transform: translateY(-2px);
        }
        .tab.active-t .tab-icon {
            background: rgba(59,130,246,.15);
            box-shadow: 0 0 14px rgba(59,130,246,.25);
            transform: translateY(-2px);
        }
        .tab.active-m .tab-icon {
            background: rgba(139,92,246,.15);
            box-shadow: 0 0 14px rgba(139,92,246,.25);
            transform: translateY(-2px);
        }

        /* Active underline */
        .tab::after {
            content: '';
            position: absolute;
            bottom: -1px;
            left: 20%;
            right: 20%;
            height: 2px;
            border-radius: 2px;
            opacity: 0;
            transition: opacity .25s;
        }
        .tab.active-s::after { background: var(--accent-s); opacity: 1; }
        .tab.active-t::after { background: var(--accent-t); opacity: 1; }
        .tab.active-m::after { background: var(--accent-m); opacity: 1; }

        /* ── Panel Content ── */
        .panel {
            display: none;
            padding: 2rem;
            animation: panelIn .28s ease both;
        }
        .panel.show { display: block; }

        @keyframes panelIn {
            from { opacity:0; transform: translateY(10px); }
            to   { opacity:1; transform: translateY(0); }
        }

        .panel-header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.75rem;
        }

        .role-badge {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        .role-badge svg { width: 22px; height: 22px; }

        .badge-s { background: linear-gradient(135deg, #f59e0b, #d97706); box-shadow: 0 4px 16px rgba(245,158,11,.35); }
        .badge-t { background: linear-gradient(135deg, #3b82f6, #2563eb); box-shadow: 0 4px 16px rgba(59,130,246,.35); }
        .badge-m { background: linear-gradient(135deg, #8b5cf6, #7c3aed); box-shadow: 0 4px 16px rgba(139,92,246,.35); }

        .panel-header-text h2 {
            font-size: 1.1rem;
            font-weight: 700;
            letter-spacing: -0.01em;
        }

        .panel-header-text p {
            font-size: 0.82rem;
            color: var(--muted);
            margin-top: 2px;
        }

        /* ── CTA Button ── */
        .btn-login {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.6rem;
            width: 100%;
            padding: 0.9rem 1.5rem;
            border-radius: 12px;
            border: none;
            font-family: inherit;
            font-size: 0.95rem;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            transition: transform .2s, box-shadow .2s, filter .2s;
            letter-spacing: -0.01em;
            color: #fff;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            filter: brightness(1.1);
        }

        .btn-login:active { transform: translateY(0); }

        .btn-s {
            background: linear-gradient(135deg, #f59e0b, #d97706);
            box-shadow: 0 4px 20px rgba(245,158,11,.35);
        }
        .btn-t {
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            box-shadow: 0 4px 20px rgba(59,130,246,.35);
        }
        .btn-m {
            background: linear-gradient(135deg, #8b5cf6, #6d28d9);
            box-shadow: 0 4px 20px rgba(139,92,246,.35);
        }

        .btn-login svg { width: 18px; height: 18px; }

        /* ── Info Box (siswa) ── */
        .info-box {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            padding: 0.85rem 1rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
            font-size: 0.82rem;
            line-height: 1.5;
        }

        .info-box-s { background: rgba(245,158,11,.08); border: 1px solid rgba(245,158,11,.2); color: #fcd34d; }
        .info-box-t { background: rgba(59,130,246,.08); border: 1px solid rgba(59,130,246,.2); color: #93c5fd; }
        .info-box-m { background: rgba(139,92,246,.08); border: 1px solid rgba(139,92,246,.2); color: #c4b5fd; }
        .info-box svg { flex-shrink: 0; width: 16px; height: 16px; margin-top: 2px; }

        /* ── Divider ── */
        .divider {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin: 1.5rem 0;
            color: var(--muted);
            font-size: 0.75rem;
        }
        .divider::before,
        .divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: var(--border);
        }

        /* ── Role features list ── */
        .features {
            list-style: none;
            margin-bottom: 1.5rem;
            display: flex;
            flex-direction: column;
            gap: 0.6rem;
        }

        .features li {
            display: flex;
            align-items: center;
            gap: 0.65rem;
            font-size: 0.83rem;
            color: #c0c8d8;
        }

        .feat-dot {
            width: 6px;
            height: 6px;
            border-radius: 50%;
            flex-shrink: 0;
        }

        .dot-s { background: var(--accent-s); }
        .dot-t { background: var(--accent-t); }
        .dot-m { background: var(--accent-m); }

        /* ── Footer ── */
        .footer {
            text-align: center;
            margin-top: 2rem;
            font-size: 0.78rem;
            color: var(--muted);
            animation: fadeUp .6s ease .3s both;
        }

        /* ── Animations ── */
        @keyframes fadeDown {
            from { opacity:0; transform: translateY(-16px); }
            to   { opacity:1; transform: translateY(0); }
        }
        @keyframes fadeUp {
            from { opacity:0; transform: translateY(16px); }
            to   { opacity:1; transform: translateY(0); }
        }

        /* ── Floating orbs ── */
        .orb {
            position: fixed;
            border-radius: 50%;
            filter: blur(80px);
            pointer-events: none;
            z-index: 0;
            animation: orb-float 8s ease-in-out infinite;
        }
        .orb-1 {
            width: 300px; height: 300px; top: -80px; left: -80px;
            background: rgba(245,158,11,.08);
            animation-delay: 0s;
        }
        .orb-2 {
            width: 400px; height: 400px; bottom: -100px; right: -100px;
            background: rgba(59,130,246,.08);
            animation-delay: -3s;
        }
        .orb-3 {
            width: 250px; height: 250px; top: 50%; left: 50%;
            background: rgba(139,92,246,.06);
            animation-delay: -6s;
        }
        @keyframes orb-float {
            0%,100% { transform: translate(0,0) scale(1); }
            33%      { transform: translate(20px,-20px) scale(1.05); }
            66%      { transform: translate(-20px,15px) scale(.95); }
        }

        /* Responsive */
        @media (max-width: 480px) {
            .panel { padding: 1.5rem; }
            .tab { font-size: 0.72rem; padding: 0.85rem 0.25rem; }
            .tab-icon { width: 30px; height: 30px; }
        }
    </style>
</head>
<body>
    <!-- Floating orbs -->
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>

    <div class="wrapper">

        <!-- Brand -->
        <div class="brand">
            <div class="brand-icon">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z"/>
                </svg>
            </div>
            <div class="brand-text">
                <h1>EduHUB</h1>
                <span>Sistem Manajemen Sekolah Terpadu</span>
            </div>
        </div>

        <!-- Card -->
        <div class="card">

            <!-- Tab bar -->
            <div class="tabs" role="tablist">
                <button class="tab active-s" id="tab-s" role="tab" aria-selected="true" aria-controls="panel-s" onclick="switchTab('s')">
                    <div class="tab-icon">
                        <!-- Student icon -->
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14v7m-7-3.5V10.5M19 10.5V17.5"/>
                        </svg>
                    </div>
                    Siswa
                </button>

                <button class="tab" id="tab-t" role="tab" aria-selected="false" aria-controls="panel-t" onclick="switchTab('t')">
                    <div class="tab-icon">
                        <!-- Teacher icon -->
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    Guru
                </button>

                <button class="tab" id="tab-m" role="tab" aria-selected="false" aria-controls="panel-m" onclick="switchTab('m')">
                    <div class="tab-icon">
                        <!-- Manager icon -->
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    Manager
                </button>
            </div>

            <!-- ── SISWA PANEL ── -->
            <div class="panel show" id="panel-s" role="tabpanel">
                <div class="panel-header">
                    <div class="role-badge badge-s">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" color="#fff">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14v7"/>
                        </svg>
                    </div>
                    <div class="panel-header-text">
                        <h2>Portal Siswa</h2>
                        <p>Akses materi, jadwal & tryout online</p>
                    </div>
                </div>

                <div class="info-box info-box-s">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Login menggunakan <strong>NIS (Nomor Induk Siswa)</strong> dan password yang diberikan oleh pihak sekolah.</span>
                </div>

                <ul class="features">
                    <li><span class="feat-dot dot-s"></span> Lihat jadwal pelajaran harian</li>
                    <li><span class="feat-dot dot-s"></span> Akses materi & video tutorial</li>
                    <li><span class="feat-dot dot-s"></span> Ikuti tryout & ujian online</li>
                    <li><span class="feat-dot dot-s"></span> Lihat ranking & hasil nilai</li>
                </ul>

                <a href="/student/login" class="btn-login btn-s" id="btn-student-login">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                    </svg>
                    Masuk sebagai Siswa
                </a>
            </div>

            <!-- ── GURU PANEL ── -->
            <div class="panel" id="panel-t" role="tabpanel">
                <div class="panel-header">
                    <div class="role-badge badge-t">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" color="#fff">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div class="panel-header-text">
                        <h2>Portal Guru</h2>
                        <p>Kelola kelas, materi & penilaian siswa</p>
                    </div>
                </div>

                <div class="info-box info-box-t">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Login menggunakan <strong>Email</strong> dan password akun guru yang telah didaftarkan oleh admin.</span>
                </div>

                <ul class="features">
                    <li><span class="feat-dot dot-t"></span> Kelola jadwal mengajar</li>
                    <li><span class="feat-dot dot-t"></span> Upload materi & video tutorial</li>
                    <li><span class="feat-dot dot-t"></span> Buat & monitor tryout online</li>
                    <li><span class="feat-dot dot-t"></span> Lihat ranking & progress siswa</li>
                </ul>

                <a href="/teacher/login" class="btn-login btn-t" id="btn-teacher-login">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                    </svg>
                    Masuk sebagai Guru
                </a>
            </div>

            <!-- ── MANAGER PANEL ── -->
            <div class="panel" id="panel-m" role="tabpanel">
                <div class="panel-header">
                    <div class="role-badge badge-m">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" color="#fff">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <div class="panel-header-text">
                        <h2>Portal Manager</h2>
                        <p>Kelola data sekolah, guru & siswa</p>
                    </div>
                </div>

                <div class="info-box info-box-m">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>Login menggunakan <strong>Email</strong> dan password akun manager yang telah ditentukan oleh super admin.</span>
                </div>

                <ul class="features">
                    <li><span class="feat-dot dot-m"></span> Manajemen data siswa & guru</li>
                    <li><span class="feat-dot dot-m"></span> Atur kelas & tahun akademik</li>
                    <li><span class="feat-dot dot-m"></span> Generate jadwal otomatis</li>
                    <li><span class="feat-dot dot-m"></span> Monitor aktivitas sekolah</li>
                </ul>

                <a href="/manager/login" class="btn-login btn-m" id="btn-manager-login">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                    </svg>
                    Masuk sebagai Manager
                </a>
            </div>

        </div><!-- .card -->

        <!-- Footer -->
        <div class="footer">
            <p><a href="/" style="color:var(--muted); text-decoration:none;">← Kembali ke Beranda</a></p>
            <p style="margin-top:.4rem;">© {{ date('Y') }} EduHUB. All rights reserved.</p>
            @if(config('app.env') !== 'production')
            <p style="margin-top:.4rem; color: rgba(255,255,255,.2);">
                Super Admin: <a href="/dashboard/login" style="color:rgba(255,255,255,.3); text-decoration:none;">/dashboard/login</a>
            </p>
            @endif
        </div>

    </div>

    <script>
        function switchTab(role) {
            // Remove all active classes
            ['s','t','m'].forEach(r => {
                document.getElementById('tab-' + r).className = 'tab';
                document.getElementById('panel-' + r).classList.remove('show');
            });

            // Activate selected
            document.getElementById('tab-' + role).classList.add('active-' + role);
            // Force re-animation
            const panel = document.getElementById('panel-' + role);
            panel.classList.remove('show');
            void panel.offsetWidth; // reflow
            panel.classList.add('show');
        }
    </script>
</body>
</html>
