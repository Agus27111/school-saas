<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>EduHUB — Sistem Manajemen Sekolah Terpadu</title>
    <meta name="description" content="EduHUB, platform manajemen sekolah terpadu: kelola siswa, guru, jadwal, hingga tryout online dalam satu aplikasi.">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        :root {
            /* Clean SaaS Palette */
            --bg-body: #FAFAFB;
            --bg-surface: #FFFFFF;
            --border-light: #E4E4E7;
            --border-hover: #D4D4D8;

            --text-heading: #09090B;
            --text-body: #52525B;
            --text-muted: #A1A1AA;

            --brand-primary: #2563EB;
            --brand-hover: #1D4ED8;
            --brand-soft: #EFF6FF;

            --radius-sm: 8px;
            --radius-md: 12px;
            --radius-lg: 20px;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
            background-color: var(--bg-body);
            color: var(--text-body);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
        }

        /* ── Utility ── */
        .container {
            max-width: 1120px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }

        /* ── Navbar ── */
        nav {
            position: sticky;
            top: 0;
            z-index: 50;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid var(--border-light);
        }

        .nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 4.5rem;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            color: var(--text-heading);
        }

        .logo-mark {
            width: 32px;
            height: 32px;
            background-color: var(--brand-primary);
            border-radius: var(--radius-sm);
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .logo-mark svg {
            width: 18px;
            height: 18px;
            color: #fff;
        }

        .logo-name {
            font-weight: 700;
            font-size: 1.25rem;
            letter-spacing: -0.02em;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 2rem;
        }

        .nav-links a {
            color: var(--text-body);
            text-decoration: none;
            font-size: 0.9rem;
            font-weight: 500;
            transition: color 0.2s;
        }

        .nav-links a:hover { color: var(--text-heading); }

        /* ── Buttons ── */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            padding: 0.6rem 1.25rem;
            border-radius: var(--radius-sm);
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s;
            border: 1px solid transparent;
        }

        .btn-primary {
            background-color: var(--brand-primary);
            color: #fff;
            box-shadow: 0 2px 4px rgba(37, 99, 235, 0.1);
        }

        .btn-primary:hover {
            background-color: var(--brand-hover);
        }

        .btn-outline {
            background-color: transparent;
            border-color: var(--border-light);
            color: var(--text-heading);
        }

        .btn-outline:hover {
            background-color: var(--bg-body);
            border-color: var(--border-hover);
        }

        .btn-lg {
            padding: 0.8rem 1.75rem;
            font-size: 1rem;
        }

        /* ── Hero Section ── */
        .hero {
            padding: 7rem 0 6rem;
            text-align: center;
            position: relative;
        }

        /* Subtle grid background instead of glowing orbs */
        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background-image: radial-gradient(var(--border-light) 1px, transparent 1px);
            background-size: 32px 32px;
            opacity: 0.5;
            z-index: -1;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.35rem 0.85rem;
            border-radius: 100px;
            border: 1px solid var(--border-light);
            background: var(--bg-surface);
            color: var(--text-body);
            font-size: 0.85rem;
            font-weight: 500;
            margin-bottom: 1.5rem;
        }

        .hero h1 {
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 700;
            color: var(--text-heading);
            line-height: 1.1;
            letter-spacing: -0.03em;
            max-width: 800px;
            margin: 0 auto 1.25rem;
        }

        .hero p.sub {
            max-width: 600px;
            margin: 0 auto 2.5rem;
            font-size: 1.1rem;
            color: var(--text-body);
        }

        .hero-actions {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
        }

        .hero-stats {
            display: flex;
            justify-content: center;
            gap: 4rem;
            margin-top: 5rem;
            padding-top: 3rem;
            border-top: 1px solid var(--border-light);
        }

        .stat { display: flex; flex-direction: column; gap: 0.25rem; }
        .stat b { font-size: 2rem; font-weight: 700; color: var(--text-heading); letter-spacing: -0.02em; line-height: 1; }
        .stat span { font-size: 0.9rem; color: var(--text-muted); font-weight: 500; }

        /* ── Sections ── */
        section { padding: 6rem 0; }

        .sec-head {
            text-align: center;
            max-width: 600px;
            margin: 0 auto 4rem;
        }

        .sec-head h2 {
            font-size: 2.25rem;
            font-weight: 700;
            color: var(--text-heading);
            letter-spacing: -0.02em;
            margin-bottom: 1rem;
        }

        /* ── Bento/Card Grid ── */
        .grid {
            display: grid;
            gap: 1.5rem;
        }
        .grid-3 { grid-template-columns: repeat(3, 1fr); }

        .card {
            background: var(--bg-surface);
            border: 1px solid var(--border-light);
            border-radius: var(--radius-md);
            padding: 2rem;
            transition: box-shadow 0.2s, border-color 0.2s;
        }

        .card:hover {
            border-color: var(--border-hover);
            box-shadow: 0 10px 30px -10px rgba(0,0,0,0.05);
        }

        .card-icon {
            width: 48px;
            height: 48px;
            border-radius: var(--radius-sm);
            background: var(--brand-soft);
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
        }

        .card-icon svg {
            width: 24px;
            height: 24px;
            color: var(--brand-primary);
        }

        .card h3 {
            font-size: 1.15rem;
            font-weight: 600;
            color: var(--text-heading);
            margin-bottom: 0.75rem;
        }

        .card p {
            font-size: 0.95rem;
        }

        /* ── Roles Section (Different Background) ── */
        #peran {
            background-color: var(--bg-surface);
            border-top: 1px solid var(--border-light);
            border-bottom: 1px solid var(--border-light);
        }

        .roles .card {
            background: var(--bg-body);
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* ── CTA Section ── */
        .cta-band {
            background-color: var(--text-heading);
            border-radius: var(--radius-lg);
            padding: 5rem 2rem;
            text-align: center;
            color: #fff;
        }

        .cta-band h2 {
            font-size: 2.5rem;
            font-weight: 700;
            letter-spacing: -0.02em;
            color: #fff;
        }

        .cta-band p {
            color: var(--text-muted);
            margin: 1.25rem auto 2.5rem;
            max-width: 500px;
            font-size: 1.1rem;
        }

        /* ── Footer ── */
        footer {
            padding: 3rem 0;
            border-top: 1px solid var(--border-light);
            background-color: var(--bg-surface);
        }

        .foot-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        .foot-links {
            display: flex;
            gap: 1.5rem;
        }

        .foot-links a {
            color: var(--text-muted);
            text-decoration: none;
        }

        .foot-links a:hover {
            color: var(--text-heading);
        }

        /* Responsive */
        @media (max-width: 860px) {
            .grid-3 { grid-template-columns: 1fr; }
            .nav-links { display: none; }
            .hero-stats { flex-direction: column; gap: 2rem; text-align: center; }
            .hero h1 { font-size: 2.25rem; }
        }
    </style>
</head>
<body>

    <!-- Navbar -->
    <nav>
        <div class="container nav-inner">
            <a href="/" class="logo">
                <div class="logo-mark">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 14v7"/>
                    </svg>
                </div>
                <span class="logo-name">EduHUB</span>
            </a>
            <div class="nav-links">
                <a href="#fitur">Fitur Utama</a>
                <a href="#peran">Akses Peran</a>
                <a href="#tentang">Tentang Sistem</a>
            </div>
            <a href="/portal" class="btn btn-primary">Masuk Portal</a>
        </div>
    </nav>

    <!-- Hero -->
    <header class="hero container">
        <div class="hero-badge">
            Sistem Informasi Akademik Terpadu
        </div>
        <h1>Manajemen Sekolah,<br>Tanpa Kerumitan.</h1>
        <p class="sub">
            EduHUB mengintegrasikan data siswa, jadwal guru, hingga evaluasi ujian dalam satu lingkungan kerja yang bersih, cepat, dan mudah dipahami.
        </p>
        <div class="hero-actions">
            <a href="/portal" class="btn btn-primary btn-lg">Mulai Gunakan</a>
            <a href="#fitur" class="btn btn-outline btn-lg">Pelajari Fitur</a>
        </div>

        <div class="hero-stats">
            <div class="stat"><b>3</b><span>Akses Portal Spesifik</span></div>
            <div class="stat"><b>100%</b><span>Data Terpusat & Aman</span></div>
            <div class="stat"><b>24/7</b><span>Monitoring Akademik</span></div>
        </div>
    </header>

    <!-- Features -->
    <section class="container" id="fitur">
        <div class="sec-head">
            <h2>Kendalikan Seluruh Aspek Akademik</h2>
            <p>Dirancang khusus untuk meringankan beban administratif guru dan staf sekolah, bukan menambahkannya.</p>
        </div>
        <div class="grid grid-3">
            <div class="card">
                <div class="card-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <h3>Pangkalan Data Siswa</h3>
                <p>Kelola mutasi, presensi, dan riwayat siswa. Mendukung impor data langsung dari spreadsheet standar.</p>
            </div>
            <div class="card">
                <div class="card-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3>Penjadwalan Otomatis</h3>
                <p>Algoritma pencegah bentrok untuk menyusun jadwal mengajar dan alokasi Jam Pelajaran (JP) dengan presisi.</p>
            </div>
            <div class="card">
                <div class="card-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h3>CBT & Evaluasi Belajar</h3>
                <p>Sistem ujian online terintegrasi dengan pengacakan soal, pemantauan realtime, dan rekapitulasi nilai otomatis.</p>
            </div>
        </div>
    </section>

    <!-- Roles -->
    <section id="peran">
        <div class="container">
            <div class="sec-head">
                <h2>Ruang Kerja Sesuai Peran</h2>
                <p>Setiap entitas mendapatkan akses antarmuka yang difokuskan pada tugas dan kebutuhan masing-masing.</p>
            </div>
            <div class="grid grid-3 roles">
                <div class="card">
                    <div class="card-icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14l9-5-9-5-9 5 9 5z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 14v7"/>
                        </svg>
                    </div>
                    <h3>Portal Siswa</h3>
                    <p>Akses jadwal pelajaran, tugas harian, pelaporan nilai (rapor), dan pelaksanaan ujian jarak jauh.</p>
                </div>
                <div class="card">
                    <div class="card-icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <h3>Portal Guru</h3>
                    <p>Manajemen absensi kelas, unggah materi pembelajaran, perancangan soal CBT, dan input nilai.</p>
                </div>
                <div class="card">
                    <div class="card-icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                    <h3>Administrator</h3>
                    <p>Kendali penuh atas pengaturan tahun ajaran, manajemen pengguna, kurikulum, dan rekapitulasi data.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="container" id="tentang">
        <div class="cta-band">
            <h2>Digitalisasi Sekolah Dimulai dari Sini</h2>
            <p>Tinggalkan cara manual. Gabung dengan ekosistem akademik yang terstruktur dan mudah digunakan.</p>
            <a href="/portal" class="btn btn-primary btn-lg" style="background: #fff; color: #09090B;">Masuk ke Portal</a>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container foot-inner">
            <span>&copy; 2024 EduHUB. Hak cipta dilindungi.</span>
            <div class="foot-links">
                <a href="#fitur">Fitur</a>
                <a href="#peran">Peran</a>
                <a href="/bantuan">Pusat Bantuan</a>
            </div>
        </div>
    </footer>

</body>
</html>
