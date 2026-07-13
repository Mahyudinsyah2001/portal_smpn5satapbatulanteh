<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>SMPN 5 SATAP BATULANTEH — Portal Resmi</title>
    <meta name="description" content="Portal resmi SMPN 5 SATAP BATULANTEH Kab. Sumbawa. Sistem Informasi Manajemen Sekolah.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800;900&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* ═══ RESET ═══ */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html { scroll-behavior: smooth; }
        body { font-family: 'Inter', sans-serif; color: #1e293b; background: #f8fafc; -webkit-font-smoothing: antialiased; }
        a { text-decoration: none; }

        /* ═══ COLORS (match panels) ═══ */
        :root {
            --navy:      #1e3a8a;
            --navy-dark: #172554;
            --navy-mid:  #0f2557;
            --gold:      #fbbf24;
            --gold-dark: #f59e0b;
            --white:     #ffffff;
        }

        /* ═══ ANIMATIONS ═══ */
        @keyframes fadeUp   { from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:translateY(0)} }
        @keyframes fadeIn   { from{opacity:0} to{opacity:1} }
        @keyframes slideDown{ from{opacity:0;transform:translateY(-12px)} to{opacity:1;transform:translateY(0)} }
        @keyframes shimmer  { 0%{background-position:-200% center} 100%{background-position:200% center} }
        @keyframes float    { 0%,100%{transform:translateY(0)} 50%{transform:translateY(-10px)} }
        @keyframes pulse    { 0%,100%{opacity:.7} 50%{opacity:1} }
        @keyframes spin     { from{transform:rotate(0deg)} to{transform:rotate(360deg)} }

        /* ═══ NAVBAR ═══ */
        .navbar {
            position: fixed; top: 0; left: 0; right: 0; z-index: 100;
            background: rgba(15,37,87,0.92);
            backdrop-filter: blur(14px);
            border-bottom: 1px solid rgba(251,191,36,0.15);
            animation: slideDown 0.5s ease both;
            transition: all 0.3s;
        }
        .navbar.scrolled {
            background: rgba(23,37,84,0.98);
            box-shadow: 0 4px 20px rgba(0,0,0,0.25);
        }
        .nav-inner {
            max-width: 1200px; margin: 0 auto;
            padding: 0 32px; height: 70px;
            display: flex; align-items: center; justify-content: space-between;
        }
        .nav-brand {
            display: flex; align-items: center; gap: 10px;
        }
        .nav-logo {
            width: 44px; height: 44px; flex-shrink: 0;
        }
        .nav-logo img {
            width: 100%; height: 100%; object-fit: contain;
            mix-blend-mode: luminosity;
            filter: brightness(2) saturate(0.8);
            transition: filter 0.3s;
        }
        .nav-brand:hover .nav-logo img { filter: brightness(2.2) saturate(1); }
        .nav-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 15px; font-weight: 800;
            color: #fff; letter-spacing: 0.2px;
            line-height: 1.25;
        }
        .nav-title span {
            display: block; font-size: 11px; font-weight: 500;
            color: rgba(255,255,255,0.5); text-transform: uppercase; letter-spacing: 1px;
        }
        .nav-links {
            display: flex; align-items: center; gap: 6px;
        }
        .nav-link {
            font-size: 13.5px; font-weight: 500; color: rgba(255,255,255,0.72);
            padding: 7px 14px; border-radius: 8px;
            transition: all 0.2s;
        }
        .nav-link:hover { color: #fff; background: rgba(255,255,255,0.08); }
        .nav-btn-masuk {
            font-size: 13.5px; font-weight: 600; color: rgba(255,255,255,0.85);
            padding: 7px 14px; border-radius: 8px; transition: all 0.2s;
        }
        .nav-btn-masuk:hover { color: var(--gold); }
        .nav-btn-ppdb {
            font-size: 13.5px; font-weight: 700;
            color: var(--navy-dark);
            background: linear-gradient(135deg, var(--gold), var(--gold-dark));
            padding: 9px 22px; border-radius: 100px;
            box-shadow: 0 4px 14px rgba(245,158,11,0.4);
            transition: all 0.25s;
        }
        .nav-btn-ppdb:hover { transform: translateY(-2px); box-shadow: 0 6px 20px rgba(245,158,11,0.5); }
        .nav-btn-dashboard {
            font-size: 13.5px; font-weight: 700; color: #fff;
            background: var(--navy); border: 1px solid rgba(255,255,255,0.2);
            padding: 9px 22px; border-radius: 100px; transition: all 0.25s;
        }
        .nav-btn-dashboard:hover { background: rgba(255,255,255,0.15); transform: translateY(-1px); }

        /* ═══ HERO ═══ */
        .hero {
            min-height: 100vh;
            background: linear-gradient(155deg, var(--navy-mid) 0%, var(--navy) 50%, #1e40af 100%);
            position: relative; overflow: hidden;
            display: flex; flex-direction: column; align-items: center; justify-content: center;
            padding: 100px 32px 60px;
            text-align: center;
        }
        /* Decorative rings */
        .hero-ring {
            position: absolute; border-radius: 50%; border: 1px solid rgba(255,255,255,0.05);
            pointer-events: none;
        }
        .hero-ring-1 { width: 700px; height: 700px; top: 50%; left: 50%; transform: translate(-50%,-50%); animation: spin 60s linear infinite; }
        .hero-ring-2 { width: 500px; height: 500px; top: 50%; left: 50%; transform: translate(-50%,-50%); animation: spin 40s linear infinite reverse; }
        .hero-blob-1 { position: absolute; top: -80px; right: -80px; width: 400px; height: 400px; border-radius: 50%; background: rgba(59,130,246,0.1); filter: blur(40px); }
        .hero-blob-2 { position: absolute; bottom: -100px; left: -80px; width: 350px; height: 350px; border-radius: 50%; background: rgba(251,191,36,0.07); filter: blur(50px); }
        .hero-dots {
            position: absolute; inset: 0;
            background-image: radial-gradient(circle, rgba(255,255,255,0.04) 1px, transparent 1px);
            background-size: 28px 28px;
        }

        .hero-content { position: relative; z-index: 2; max-width: 780px; margin: 0 auto; }

        .hero-badge {
            display: inline-flex; align-items: center; gap: 8px;
            background: rgba(251,191,36,0.12); border: 1px solid rgba(251,191,36,0.3);
            color: var(--gold); font-size: 13px; font-weight: 600;
            padding: 7px 18px; border-radius: 100px;
            margin-bottom: 28px; letter-spacing: 0.4px;
            animation: fadeUp 0.6s ease 0.1s both;
        }

        .hero-logo-wrap {
            width: 130px; height: 130px; margin: 0 auto 28px;
            position: relative; animation: float 4s ease-in-out infinite, fadeUp 0.7s ease 0.2s both;
        }
        .hero-logo-wrap::before {
            content: ''; position: absolute; inset: -8px;
            border-radius: 50%; border: 2px solid rgba(251,191,36,0.25);
            animation: pulse 3s ease infinite;
        }
        .hero-logo-wrap img {
            width: 100%; height: 100%; object-fit: contain;
            filter: drop-shadow(0 6px 20px rgba(0,0,0,0.5)) brightness(1.1);
        }

        .hero-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(28px, 5vw, 52px);
            font-weight: 900; color: #fff;
            line-height: 1.15; letter-spacing: -0.5px;
            margin-bottom: 16px;
            animation: fadeUp 0.6s ease 0.3s both;
        }
        .hero-title-gold {
            background: linear-gradient(90deg, var(--gold), #fde68a, var(--gold));
            background-size: 200% auto;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: shimmer 3s linear infinite;
        }

        .hero-sub {
            font-size: 17px; color: rgba(255,255,255,0.65);
            max-width: 560px; margin: 0 auto 36px;
            line-height: 1.7;
            animation: fadeUp 0.6s ease 0.4s both;
        }

        .hero-actions {
            display: flex; flex-wrap: wrap; gap: 14px; justify-content: center;
            animation: fadeUp 0.6s ease 0.5s both;
        }
        .btn-primary {
            display: inline-flex; align-items: center; gap: 8px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 15px; font-weight: 700; color: var(--navy-dark);
            background: linear-gradient(135deg, var(--gold), var(--gold-dark));
            padding: 14px 32px; border-radius: 100px;
            box-shadow: 0 6px 24px rgba(245,158,11,0.45);
            transition: all 0.25s;
        }
        .btn-primary:hover { transform: translateY(-3px); box-shadow: 0 10px 32px rgba(245,158,11,0.55); }
        .btn-secondary {
            display: inline-flex; align-items: center; gap: 8px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 15px; font-weight: 700; color: #fff;
            background: rgba(255,255,255,0.08); border: 1.5px solid rgba(255,255,255,0.2);
            padding: 14px 32px; border-radius: 100px;
            backdrop-filter: blur(4px); transition: all 0.25s;
        }
        .btn-secondary:hover { background: rgba(255,255,255,0.15); transform: translateY(-3px); }

        /* Hero stats bar */
        .hero-stats {
            display: flex; gap: 40px; justify-content: center; flex-wrap: wrap;
            margin-top: 56px;
            padding-top: 40px;
            border-top: 1px solid rgba(255,255,255,0.1);
            animation: fadeUp 0.6s ease 0.6s both;
        }
        .hero-stat { text-align: center; }
        .hero-stat-num {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 32px; font-weight: 900; color: var(--gold); line-height: 1;
        }
        .hero-stat-lbl { font-size: 13px; color: rgba(255,255,255,0.55); margin-top: 4px; font-weight: 500; }

        /* ═══ FEATURES / INFO SECTION ═══ */
        .section {
            padding: 80px 32px;
        }
        .section-inner { max-width: 1100px; margin: 0 auto; }
        .section-label {
            display: inline-flex; align-items: center; gap: 8px;
            font-size: 12px; font-weight: 700; color: var(--navy);
            background: rgba(30,58,138,0.07); border: 1px solid rgba(30,58,138,0.15);
            padding: 5px 14px; border-radius: 100px; letter-spacing: 1px; text-transform: uppercase;
            margin-bottom: 14px;
        }
        .section-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: clamp(22px, 3.5vw, 36px);
            font-weight: 800; color: #0f172a; margin-bottom: 14px;
        }
        .section-sub { font-size: 16px; color: #64748b; max-width: 520px; line-height: 1.7; }

        /* Feature cards */
        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 20px; margin-top: 48px;
        }
        .feature-card {
            background: #fff; border: 1px solid #e2e8f0; border-radius: 16px;
            padding: 28px 24px;
            box-shadow: 0 2px 12px rgba(0,0,0,0.04);
            transition: all 0.25s;
        }
        .feature-card:hover { transform: translateY(-4px); box-shadow: 0 12px 32px rgba(30,58,138,0.1); border-color: #bfdbfe; }
        .feature-icon {
            width: 48px; height: 48px; border-radius: 12px;
            background: linear-gradient(135deg, var(--navy), #2563eb);
            display: flex; align-items: center; justify-content: center;
            margin-bottom: 16px;
            box-shadow: 0 4px 12px rgba(30,58,138,0.25);
        }
        .feature-icon svg { color: #fff; }
        .feature-title { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 700; color: #0f172a; margin-bottom: 8px; }
        .feature-desc { font-size: 13.5px; color: #64748b; line-height: 1.65; }

        /* ═══ QUICK STATS ═══ */
        .stats-section {
            background: linear-gradient(135deg, var(--navy-mid), var(--navy));
            padding: 60px 32px;
        }
        .stats-inner { max-width: 900px; margin: 0 auto; }
        .stats-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap: 24px;
        }
        .stat-card {
            text-align: center; padding: 30px 20px;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
            border-radius: 16px; backdrop-filter: blur(4px);
            transition: all 0.25s;
        }
        .stat-card:hover { background: rgba(255,255,255,0.1); transform: translateY(-3px); }
        .stat-num {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 40px; font-weight: 900; color: var(--gold); line-height: 1;
        }
        .stat-lbl { font-size: 13px; color: rgba(255,255,255,0.6); margin-top: 8px; font-weight: 500; }

        /* ═══ FOOTER ═══ */
        footer {
            background: var(--navy-dark);
            border-top: 1px solid rgba(251,191,36,0.15);
            padding: 56px 32px 32px;
        }
        .footer-inner {
            max-width: 1100px; margin: 0 auto;
            display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 40px;
        }
        .footer-brand { display: flex; align-items: flex-start; gap: 12px; margin-bottom: 14px; }
        .footer-logo { width: 50px; height: 50px; flex-shrink: 0; }
        .footer-logo img { width: 100%; height: 100%; object-fit: contain; mix-blend-mode: luminosity; filter: brightness(2); opacity: 0.9; }
        .footer-name { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 16px; font-weight: 800; color: #fff; line-height: 1.3; }
        .footer-name span { display: block; font-size: 11px; font-weight: 500; color: rgba(255,255,255,0.45); letter-spacing: 0.8px; margin-top: 2px; }
        .footer-desc { font-size: 13.5px; color: rgba(255,255,255,0.45); line-height: 1.7; }
        .footer-h { font-size: 12px; font-weight: 700; color: rgba(255,255,255,0.5); text-transform: uppercase; letter-spacing: 1.2px; margin-bottom: 16px; }
        .footer-link { display: block; font-size: 13.5px; color: rgba(255,255,255,0.5); margin-bottom: 10px; transition: color 0.2s; }
        .footer-link:hover { color: var(--gold); }
        .footer-contact { font-size: 13.5px; color: rgba(255,255,255,0.5); margin-bottom: 10px; display: flex; align-items: flex-start; gap: 8px; }
        .footer-divider { border-color: rgba(255,255,255,0.08); margin: 36px 0 20px; }
        .footer-copy { text-align: center; font-size: 12.5px; color: rgba(255,255,255,0.35); }
        .footer-copy strong { color: var(--gold); font-weight: 700; }

        /* ═══ RESPONSIVE ═══ */
        @media(max-width: 768px) {
            .nav-links { display: none; }
            .hero { padding: 90px 20px 48px; }
            .footer-inner { grid-template-columns: 1fr; }
            .section { padding: 56px 20px; }
        }
    </style>
</head>
<body>

<!-- ══════════ NAVBAR ══════════ -->
<nav class="navbar" id="navbar">
    <div class="nav-inner">
        <!-- Brand -->
        <div class="nav-brand">
            <div class="nav-logo">
                <img src="{{ asset('images/logo.png') }}" alt="Logo SMPN 5">
            </div>
            <div class="nav-title">
                SMPN 5 SATAP BATULANTEH
                <span>Kab. Sumbawa — NTB</span>
            </div>
        </div>

        <!-- Links -->
        <div class="nav-links">
            <a href="#" class="nav-link">Beranda</a>
            <a href="#profil" class="nav-link">Profil</a>
            <a href="#galeri" class="nav-link">Galeri</a>
            <a href="#berita" class="nav-link">Berita</a>

            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}" class="nav-btn-dashboard">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="nav-btn-masuk">Masuk</a>
                    <a href="{{ route('ppdb.index') }}" class="nav-btn-ppdb">Daftar PPDB</a>
                @endauth
            @endif
        </div>
    </div>
</nav>

<!-- ══════════ HERO ══════════ -->
<section class="hero">
    <div class="hero-ring hero-ring-1"></div>
    <div class="hero-ring hero-ring-2"></div>
    <div class="hero-blob-1"></div>
    <div class="hero-blob-2"></div>
    <div class="hero-dots"></div>

    <div class="hero-content">
        <div class="hero-badge">
            <svg width="14" height="14" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
            Selamat Datang di Portal Resmi
        </div>

        <!-- Logo -->
        <div class="hero-logo-wrap">
            <img src="{{ asset('images/logo.png') }}" alt="Logo SMPN 5 SATAP Batulanteh">
        </div>

        <h1 class="hero-title">
            Portal Resmi<br>
            <span class="hero-title-gold">SMPN 5 SATAP BATULANTEH</span>
        </h1>

        <p class="hero-sub">
            Sistem Informasi Manajemen Sekolah terpadu untuk mendukung pendidikan berkualitas. Akses data akademik, PPDB, dan layanan digital sekolah dalam satu platform.
        </p>

        <div class="hero-actions">
            <a href="{{ route('ppdb.index') }}" class="btn-primary">
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Daftar PPDB Sekarang
            </a>
            <a href="#profil" class="btn-secondary">
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                Pelajari Lebih Lanjut
            </a>
        </div>

        <!-- Stats row -->
        <div class="hero-stats">
            <div class="hero-stat">
                <div class="hero-stat-num">450+</div>
                <div class="hero-stat-lbl">Siswa Aktif</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-num">32</div>
                <div class="hero-stat-lbl">Tenaga Pendidik</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-num">15+</div>
                <div class="hero-stat-lbl">Fasilitas Modern</div>
            </div>
            <div class="hero-stat">
                <div class="hero-stat-num">50+</div>
                <div class="hero-stat-lbl">Prestasi Diraih</div>
            </div>
        </div>
    </div>
</section>

<!-- ══════════ FEATURES ══════════ -->
<section class="section" id="profil">
    <div class="section-inner">
        <div style="text-align:center; margin-bottom:8px;">
            <div class="section-label" style="display:inline-flex;">📚 Layanan Digital</div>
        </div>
        <h2 class="section-title" style="text-align:center;">Fitur Unggulan Sistem</h2>
        <p class="section-sub" style="text-align:center; margin:0 auto 0;">Platform manajemen sekolah lengkap untuk Admin, Guru, dan Siswa dalam satu sistem.</p>

        <div class="feature-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                </div>
                <div class="feature-title">PPDB Online</div>
                <div class="feature-desc">Pendaftaran Peserta Didik Baru secara digital. Mudah, cepat, dan dapat dipantau secara real-time.</div>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                </div>
                <div class="feature-title">Manajemen Nilai</div>
                <div class="feature-desc">Guru input nilai secara digital. Siswa dapat memantau perkembangan nilai raport secara transparan.</div>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <div class="feature-title">E-Learning</div>
                <div class="feature-desc">Materi belajar digital, pengumpulan tugas online, dan diskusi kelas yang interaktif.</div>
            </div>
            <div class="feature-card">
                <div class="feature-icon">
                    <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                </div>
                <div class="feature-title">Administrasi SPP</div>
                <div class="feature-desc">Manajemen tagihan dan riwayat pembayaran SPP siswa yang mudah dipantau kapan saja.</div>
            </div>
        </div>
    </div>
</section>

<!-- ══════════ STATS ══════════ -->
<section class="stats-section" id="galeri">
    <div class="stats-inner">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-num">450+</div>
                <div class="stat-lbl">Siswa Aktif</div>
            </div>
            <div class="stat-card">
                <div class="stat-num">32</div>
                <div class="stat-lbl">Tenaga Pendidik</div>
            </div>
            <div class="stat-card">
                <div class="stat-num">15+</div>
                <div class="stat-lbl">Fasilitas</div>
            </div>
            <div class="stat-card">
                <div class="stat-num">50+</div>
                <div class="stat-lbl">Prestasi</div>
            </div>
        </div>
    </div>
</section>

<!-- ══════════ FOOTER ══════════ -->
<footer id="berita">
    <div class="footer-inner">
        <div>
            <div class="footer-brand">
                <div class="footer-logo">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo">
                </div>
                <div class="footer-name">
                    SMPN 5 SATAP BATULANTEH
                    <span>Kab. Sumbawa, NTB</span>
                </div>
            </div>
            <p class="footer-desc">Sistem Informasi Manajemen Sekolah terpadu untuk mendukung pendidikan berkualitas di SMPN 5 SATAP BATULANTEH.</p>
        </div>

        <div>
            <div class="footer-h">Tautan Cepat</div>
            <a href="#" class="footer-link">Profil Sekolah</a>
            <a href="{{ route('ppdb.index') }}" class="footer-link">PPDB Online</a>
            <a href="{{ route('login') }}" class="footer-link">Login Portal</a>
        </div>

        <div>
            <div class="footer-h">Kontak</div>
            <div class="footer-contact">📍 Batulanteh, Kab. Sumbawa, NTB</div>
            <div class="footer-contact">📞 +62 812 3456 7890</div>
            <div class="footer-contact">✉️ info@smpn5satapbatulanteh.sch.id</div>
        </div>
    </div>

    <hr class="footer-divider">
    <div class="footer-copy">
        &copy; {{ date('Y') }} <strong>SMPN 5 SATAP BATULANTEH</strong> · Kab. Sumbawa, Nusa Tenggara Barat. Hak Cipta Dilindungi.
    </div>
</footer>

<script>
// Navbar scroll effect
window.addEventListener('scroll', () => {
    const nav = document.getElementById('navbar');
    if (window.scrollY > 30) nav.classList.add('scrolled');
    else nav.classList.remove('scrolled');
});
</script>
</body>
</html>
