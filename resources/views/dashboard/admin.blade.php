<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:15px;font-weight:700;color:#0f172a;margin:0;">
                Beranda Dashboard
            </h2>
            <p style="font-size:12px;color:#64748b;margin-top:2px;">
                Sistem Informasi Manajemen Sekolah SD dan SMP
            </p>
        </div>
    </x-slot>

    @php
        $totalSiswa    = \App\Models\Student::count() ?? 125;
        $totalGuru     = \App\Models\Teacher::count() ?? 32;
        $pendaftarPPDB = \App\Models\StudentRegistration::count() ?? 18;
        $totalKelas    = 12;
    @endphp

    <style>
        /* ══ KEYFRAMES ══ */
        @keyframes fadeInUp   { from{opacity:0;transform:translateY(22px)} to{opacity:1;transform:translateY(0)} }
        @keyframes fadeInLeft { from{opacity:0;transform:translateX(-18px)} to{opacity:1;transform:translateX(0)} }
        @keyframes fadeInRight{ from{opacity:0;transform:translateX(18px)} to{opacity:1;transform:translateX(0)} }
        @keyframes slideDown  { from{opacity:0;transform:translateY(-14px)} to{opacity:1;transform:translateY(0)} }
        @keyframes pulseGlow  { 0%,100%{box-shadow:0 0 0 0 rgba(255,255,255,0.35)} 50%{box-shadow:0 0 0 6px rgba(255,255,255,0)} }
        @keyframes barGrow    { from{width:0%} }
        @keyframes pulseRing  { 0%{transform:scale(1);opacity:.7} 70%{transform:scale(1.5);opacity:0} 100%{transform:scale(1.5);opacity:0} }
        @keyframes shimmerSlide { 0%{transform:translateX(-100%)} 100%{transform:translateX(200%)} }
        @keyframes bounceCard { 0%{transform:scale(.92);opacity:0} 60%{transform:scale(1.03)} 100%{transform:scale(1);opacity:1} }
        @keyframes rowIn { from{opacity:0;transform:translateX(-10px)} to{opacity:1;transform:translateX(0)} }

        /* ══ UTILS ══ */
        .au { animation-fill-mode: both; }
        .anim-up    { animation: fadeInUp 0.5s ease both; }
        .anim-left  { animation: fadeInLeft 0.5s ease both; }
        .anim-right { animation: fadeInRight 0.5s ease both; }
        .anim-down  { animation: slideDown 0.4s ease both; }

        .d0{animation-delay:.00s} .d1{animation-delay:.08s} .d2{animation-delay:.16s}
        .d3{animation-delay:.24s} .d4{animation-delay:.32s} .d5{animation-delay:.40s}
        .d6{animation-delay:.48s} .d7{animation-delay:.56s} .d8{animation-delay:.64s}

        /* ══ INFO BAR ══ */
        .info-bar {
            display:flex; align-items:center; gap:12px;
            padding:12px 18px;
            background:linear-gradient(135deg,#eff6ff,#dbeafe);
            border:1px solid #bfdbfe; border-radius:8px;
            margin-bottom:22px;
        }
        .info-bar p { font-size:13px; color:#1e40af; }
        .info-bar strong { font-weight:600; }

        /* ══ METRIC CARDS — SOLID BOLD ══ */
        .metrics {
            display:grid;
            grid-template-columns:repeat(4,1fr);
            gap:14px;
            margin-bottom:22px;
        }
        @media(max-width:1100px){.metrics{grid-template-columns:repeat(2,1fr)}}

        .metric {
            border-radius:14px;
            padding:22px;
            position:relative;
            overflow:hidden;
            color:#fff;
            transition:transform 0.25s ease, box-shadow 0.25s ease;
            cursor:default;
        }
        .metric:hover { transform:translateY(-6px) scale(1.015); }

        .metric.m-red    { background:linear-gradient(135deg,#ef4444,#b91c1c); box-shadow:0 6px 24px rgba(239,68,68,0.4); }
        .metric.m-yellow { background:linear-gradient(135deg,#f59e0b,#b45309); box-shadow:0 6px 24px rgba(245,158,11,0.4); }
        .metric.m-green  { background:linear-gradient(135deg,#22c55e,#15803d); box-shadow:0 6px 24px rgba(34,197,94,0.4); }
        .metric.m-blue   { background:linear-gradient(135deg,#3b82f6,#1e40af); box-shadow:0 6px 24px rgba(59,130,246,0.4); }

        .metric:hover.m-red    { box-shadow:0 14px 36px rgba(239,68,68,0.55); }
        .metric:hover.m-yellow { box-shadow:0 14px 36px rgba(245,158,11,0.55); }
        .metric:hover.m-green  { box-shadow:0 14px 36px rgba(34,197,94,0.55); }
        .metric:hover.m-blue   { box-shadow:0 14px 36px rgba(59,130,246,0.55); }

        .metric-circle {
            position:absolute; right:-24px; bottom:-24px;
            width:110px; height:110px; border-radius:50%;
            background:rgba(255,255,255,0.1);
            transition:transform 0.4s ease;
        }
        .metric-circle-2 {
            position:absolute; right:30px; bottom:-38px;
            width:75px; height:75px; border-radius:50%;
            background:rgba(255,255,255,0.06);
        }
        .metric:hover .metric-circle { transform:scale(1.3); }

        .metric-icon {
            width:42px; height:42px; border-radius:10px;
            background:rgba(255,255,255,0.22);
            display:flex; align-items:center; justify-content:center;
            margin-bottom:16px; transition:transform 0.3s ease;
        }
        .metric:hover .metric-icon { transform:scale(1.15) rotate(-6deg); }

        .metric-label {
            font-size:12px; font-weight:600;
            color:rgba(255,255,255,0.8);
            text-transform:uppercase; letter-spacing:.6px; margin-bottom:5px;
        }
        .metric-value {
            font-family:'Plus Jakarta Sans',sans-serif;
            font-size:34px; font-weight:800; color:#fff;
            line-height:1; margin-bottom:10px;
        }
        .metric-value span { font-size:14px; font-weight:400; opacity:.7; }

        .metric-note {
            display:inline-flex; align-items:center; gap:5px;
            font-size:12px; font-weight:600;
            padding:4px 11px;
            background:rgba(255,255,255,0.22);
            border-radius:20px; color:#fff;
            border:1px solid rgba(255,255,255,0.3);
            transition:background .2s;
        }
        .metric:hover .metric-note { background:rgba(255,255,255,0.32); }

        .pulse-wrap { position:absolute; top:16px; right:16px; }
        .pulse-dot {
            width:10px; height:10px; border-radius:50%;
            background:rgba(255,255,255,0.9); position:relative;
        }
        .pulse-dot::before {
            content:''; position:absolute; inset:-3px; border-radius:50%;
            background:rgba(255,255,255,0.4);
            animation:pulseRing 2s ease-out infinite;
        }

        /* ══ SECTION HEAD ══ */
        .section-head { display:flex; align-items:center; justify-content:space-between; margin-bottom:14px; }
        .section-title { font-family:'Plus Jakarta Sans',sans-serif; font-size:14px; font-weight:700; color:#0f172a; }
        .section-link {
            font-size:12.5px; font-weight:500; color:#1d4ed8;
            display:inline-flex; align-items:center; gap:3px;
            transition:gap 0.18s; text-decoration:none;
        }
        .section-link:hover { gap:7px; }

        /* ══ BOTTOM GRID ══ */
        .bot-grid { display:grid; grid-template-columns:1fr 340px; gap:14px; }
        @media(max-width:960px){.bot-grid{grid-template-columns:1fr}}
        .bot-left  { display:flex; flex-direction:column; gap:14px; }
        .bot-right { display:flex; flex-direction:column; gap:14px; }

        /* ══ QUICK ACCESS — COLORED CARDS ══ */
        .qa-grid { display:grid; grid-template-columns:repeat(2,1fr); gap:12px; }

        .qa {
            display:flex; align-items:flex-start; gap:14px;
            padding:18px; border-radius:12px;
            text-decoration:none; color:#fff;
            position:relative; overflow:hidden;
            transition:transform 0.25s ease, box-shadow 0.25s ease;
        }
        .qa:hover { transform:translateY(-4px) scale(1.015); }

        /* Shimmer on hover */
        .qa::after {
            content:''; position:absolute; top:0; left:0;
            width:50%; height:100%;
            background:linear-gradient(90deg,transparent,rgba(255,255,255,0.15),transparent);
            transform:translateX(-100%);
        }
        .qa:hover::after { animation:shimmerSlide 0.6s ease; }

        .qa.qa-red    { background:linear-gradient(135deg,#ef4444,#b91c1c); box-shadow:0 4px 18px rgba(239,68,68,0.35); }
        .qa.qa-yellow { background:linear-gradient(135deg,#f59e0b,#b45309); box-shadow:0 4px 18px rgba(245,158,11,0.35); }
        .qa.qa-green  { background:linear-gradient(135deg,#22c55e,#15803d); box-shadow:0 4px 18px rgba(34,197,94,0.35); }
        .qa.qa-slate  { background:linear-gradient(135deg,#475569,#334155); box-shadow:0 4px 18px rgba(71,85,105,0.35); }

        .qa:hover.qa-red    { box-shadow:0 10px 28px rgba(239,68,68,0.5); }
        .qa:hover.qa-yellow { box-shadow:0 10px 28px rgba(245,158,11,0.5); }
        .qa:hover.qa-green  { box-shadow:0 10px 28px rgba(34,197,94,0.5); }
        .qa:hover.qa-slate  { box-shadow:0 10px 28px rgba(71,85,105,0.5); }

        .qa-icon {
            width:44px; height:44px; border-radius:10px;
            background:rgba(255,255,255,0.2);
            display:flex; align-items:center; justify-content:center;
            flex-shrink:0; transition:transform 0.25s ease;
        }
        .qa:hover .qa-icon { transform:rotate(-8deg) scale(1.12); }

        .qa-title { font-family:'Plus Jakarta Sans',sans-serif; font-size:13.5px; font-weight:700; color:#fff; margin-bottom:4px; }
        .qa-desc  { font-size:12px; color:rgba(255,255,255,0.75); line-height:1.5; }
        .qa-tag   {
            display:inline-flex; margin-top:8px;
            font-size:11px; font-weight:700;
            padding:3px 10px; border-radius:20px;
            background:rgba(255,255,255,0.2);
            border:1px solid rgba(255,255,255,0.3);
            color:#fff;
        }
        .qa-pending {
            position:absolute; top:10px; right:10px;
            background:rgba(255,255,255,0.25);
            border:1px solid rgba(255,255,255,0.35);
            color:#fff; font-size:10px; font-weight:700;
            padding:2px 8px; border-radius:20px;
        }

        /* ══ CAPACITY TABLE CARD ══ */
        .cap-card {
            background:#fff;
            border:1px solid #e2e8f0;
            border-radius:12px;
            padding:20px;
            transition:box-shadow 0.2s;
        }
        .cap-card:hover { box-shadow:0 4px 18px rgba(0,0,0,0.07); }

        .data-table { width:100%; border-collapse:collapse; }
        .data-table th {
            font-size:11px; font-weight:600; color:#64748b;
            text-transform:uppercase; letter-spacing:.5px;
            padding:8px 0; border-bottom:1px solid #e2e8f0; text-align:left;
        }
        .data-table td {
            padding:11px 0; font-size:13px; color:#334155;
            border-bottom:1px solid #f1f5f9; vertical-align:middle;
        }
        .data-table tr:last-child td { border-bottom:none; }
        .data-table tbody tr { transition:background 0.15s; animation:rowIn 0.4s ease both; }
        .data-table tbody tr:hover td { background:#f8fafc; }

        .prog-track { height:6px; background:#f1f5f9; border-radius:10px; overflow:hidden; }
        .prog-fill  { height:100%; border-radius:10px; animation:barGrow 1s ease both; }

        .pill { display:inline-flex; align-items:center; font-size:11.5px; font-weight:600; padding:3px 10px; border-radius:4px; }
        .pill-green  { background:#f0fdf4; color:#059669; border:1px solid #bbf7d0; }
        .pill-amber  { background:#fffbeb; color:#b45309; border:1px solid #fde68a; }
        .pill-red    { background:#fff1f2; color:#be123c; border:1px solid #fecdd3; }

        /* ══ ACTIVITY LOG — COLORED ══ */
        .act-card {
            background:#fff;
            border:1px solid #e2e8f0;
            border-radius:12px; padding:20px;
            transition:box-shadow 0.2s;
        }
        .act-card:hover { box-shadow:0 4px 16px rgba(0,0,0,0.06); }

        .act-item {
            display:flex; align-items:flex-start; gap:12px;
            padding:10px 8px; border-radius:8px;
            border-bottom:1px solid #f1f5f9;
            transition:background 0.15s;
            animation:rowIn 0.4s ease both;
        }
        .act-item:last-child { border-bottom:none; }
        .act-item:hover { background:#f8fafc; }

        .act-icon {
            width:32px; height:32px; border-radius:8px;
            display:flex; align-items:center; justify-content:center;
            flex-shrink:0; transition:transform 0.2s;
        }
        .act-item:hover .act-icon { transform:scale(1.1); }

        .act-title { font-size:13px; font-weight:600; color:#1e293b; margin-bottom:2px; }
        .act-sub   { font-size:12px; color:#64748b; }
        .act-time  { margin-left:auto; font-size:11px; color:#94a3b8; white-space:nowrap; flex-shrink:0; }

        /* ══ RIGHT BOTTOM CARDS ══ */
        .summary-card {
            border-radius:12px; padding:20px;
            border:1px solid #e2e8f0;
            background:#fff;
            transition:box-shadow 0.2s;
        }
        .summary-card:hover { box-shadow:0 4px 16px rgba(0,0,0,0.06); }

        .mini-stat {
            padding:14px; border-radius:10px;
            text-align:center;
            transition:transform 0.2s, box-shadow 0.2s;
            cursor:default;
        }
        .mini-stat:hover { transform:scale(1.06); }

        .mini-stat.red    { background:linear-gradient(135deg,#ef4444,#b91c1c); box-shadow:0 4px 14px rgba(239,68,68,0.35); }
        .mini-stat.green  { background:linear-gradient(135deg,#22c55e,#15803d); box-shadow:0 4px 14px rgba(34,197,94,0.35); }
        .mini-stat .mval  { font-family:'Plus Jakarta Sans',sans-serif; font-size:22px; font-weight:800; color:#fff; }
        .mini-stat .mlbl  { font-size:11px; color:rgba(255,255,255,0.75); margin-top:4px; }

        .ops-row {
            display:flex; align-items:center; justify-content:space-between;
            padding:9px 0; border-bottom:1px solid #f1f5f9;
            animation:rowIn 0.4s ease both;
        }
        .ops-row:last-child { border-bottom:none; }
        .ops-row span { font-size:13px; color:#334155; }

        .pill-ops-green  { background:#f0fdf4; color:#059669; border:1px solid #bbf7d0; font-size:11px; font-weight:600; padding:3px 10px; border-radius:4px; }
        .pill-ops-amber  { background:#fffbeb; color:#b45309; border:1px solid #fde68a; font-size:11px; font-weight:600; padding:3px 10px; border-radius:4px; }

        /* Support card */
        .support-card {
            border-radius:12px; padding:18px;
            background:linear-gradient(135deg,#1d4ed8,#1e40af);
            color:#fff;
            transition:transform 0.2s, box-shadow 0.2s;
        }
        .support-card:hover {
            transform:translateY(-3px);
            box-shadow:0 10px 28px rgba(29,78,216,0.45);
        }

        .btn-white {
            display:inline-flex; align-items:center; gap:7px;
            padding:9px 16px; background:#fff; color:#1d4ed8;
            font-size:12.5px; font-weight:700;
            border:none; border-radius:8px; cursor:pointer;
            transition:all 0.18s; text-decoration:none;
        }
        .btn-white:hover {
            background:#eff6ff;
            box-shadow:0 4px 12px rgba(255,255,255,0.3);
        }

        .divider { height:1px; background:#e2e8f0; margin:14px 0; }
    </style>

    <!-- ══ INFO BAR ══ -->
    <div class="info-bar anim-down d0">
        <svg width="16" height="16" fill="none" stroke="#1d4ed8" stroke-width="2" viewBox="0 0 24 24" style="flex-shrink:0;">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        <p>
            Selamat datang, <strong>{{ Auth::user()->name }}</strong>.
            Tahun Ajaran <strong>2025/2026</strong> sedang aktif —
            Hari ini <strong>{{ date('l, d F Y') }}</strong>.
        </p>
    </div>

    <!-- ══ METRICS ══ -->
    <div class="metrics">

        <div class="metric m-red anim-up d1">
            <div class="pulse-wrap"><div class="pulse-dot"></div></div>
            <div class="metric-circle"></div><div class="metric-circle-2"></div>
            <div class="metric-icon">
                <svg width="20" height="20" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                </svg>
            </div>
            <div class="metric-label">Total Siswa Aktif</div>
            <div class="metric-value" data-target="{{ $totalSiswa }}">{{ $totalSiswa }} <span>siswa</span></div>
            <span class="metric-note">✓ Tahun Ajaran Aktif</span>
        </div>

        <div class="metric m-yellow anim-up d2">
            <div class="pulse-wrap"><div class="pulse-dot"></div></div>
            <div class="metric-circle"></div><div class="metric-circle-2"></div>
            <div class="metric-icon">
                <svg width="20" height="20" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
            </div>
            <div class="metric-label">Tenaga Pendidik</div>
            <div class="metric-value" data-target="{{ $totalGuru }}">{{ $totalGuru }} <span>guru</span></div>
            <span class="metric-note">✓ Formasi Lengkap</span>
        </div>

        <div class="metric m-green anim-up d3">
            <div class="pulse-wrap"><div class="pulse-dot"></div></div>
            <div class="metric-circle"></div><div class="metric-circle-2"></div>
            <div class="metric-icon">
                <svg width="20" height="20" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
            </div>
            <div class="metric-label">Pendaftaran PPDB</div>
            <div class="metric-value" data-target="{{ $pendaftarPPDB }}">{{ $pendaftarPPDB }} <span>pendaftar</span></div>
            <span class="metric-note">⚠ Menunggu Validasi</span>
        </div>

        <div class="metric m-blue anim-up d4">
            <div class="pulse-wrap"><div class="pulse-dot"></div></div>
            <div class="metric-circle"></div><div class="metric-circle-2"></div>
            <div class="metric-icon">
                <svg width="20" height="20" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                </svg>
            </div>
            <div class="metric-label">Kelas Aktif</div>
            <div class="metric-value" data-target="{{ $totalKelas }}">{{ $totalKelas }} <span>kelas</span></div>
            <span class="metric-note">SD &amp; SMP Terpadu</span>
        </div>

    </div>

    <!-- ══ BOTTOM GRID ══ -->
    <div class="bot-grid">

        <div class="bot-left">

            <!-- Quick Access -->
            <div class="anim-left d3">
                <div class="section-head">
                    <h3 class="section-title">Akses Cepat</h3>
                </div>
                <div class="qa-grid">

                    <a href="{{ route('students.index') }}" class="qa qa-red">
                        <div class="qa-icon">
                            <svg width="22" height="22" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="qa-title">Direktori Siswa</div>
                            <div class="qa-desc">Kelola data induk siswa, kenaikan kelas, dan profil siswa aktif.</div>
                            <div class="qa-tag">Buka Data →</div>
                        </div>
                    </a>

                    <a href="{{ route('teachers.index') }}" class="qa qa-yellow">
                        <div class="qa-icon">
                            <svg width="22" height="22" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="qa-title">Data Tenaga Pendidik</div>
                            <div class="qa-desc">Registrasi guru, penugasan mata pelajaran, dan wali kelas.</div>
                            <div class="qa-tag">Buka Data →</div>
                        </div>
                    </a>

                    <a href="#" class="qa qa-green" style="position:relative;">
                        <div class="qa-pending">{{ $pendaftarPPDB }} Menunggu</div>
                        <div class="qa-icon">
                            <svg width="22" height="22" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="qa-title">Validasi PPDB</div>
                            <div class="qa-desc">Verifikasi dokumen dan penerbitan nomor pendaftaran siswa baru.</div>
                            <div class="qa-tag">Proses →</div>
                        </div>
                    </a>

                    <a href="#" class="qa qa-slate">
                        <div class="qa-icon">
                            <svg width="22" height="22" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="qa-title">Pengaturan Sistem</div>
                            <div class="qa-desc">Konfigurasi tahun ajaran aktif dan pengaturan umum sekolah.</div>
                            <div class="qa-tag">Kelola →</div>
                        </div>
                    </a>

                </div>
            </div>

            <!-- Kapasitas Kelas -->
            <div class="cap-card anim-left d5">
                <div class="section-head">
                    <h3 class="section-title">Kapasitas Kelas</h3>
                    <span style="font-size:12px;color:#64748b;">Tahun Ajaran 2025/2026</span>
                </div>
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Tingkat</th>
                            <th style="text-align:center;">Pengisian</th>
                            <th style="text-align:right;">Jumlah / Kapasitas</th>
                            <th style="text-align:right;padding-right:0;">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $levels = [
                                ['name'=>'Kelas 7 SMP','filled'=>38,'cap'=>40],
                                ['name'=>'Kelas 8 SMP','filled'=>35,'cap'=>40],
                                ['name'=>'Kelas 9 SMP','filled'=>33,'cap'=>40],
                                ['name'=>'Kelas 4–6 SD','filled'=>46,'cap'=>54],
                                ['name'=>'Kelas 1–3 SD','filled'=>40,'cap'=>54],
                            ];
                        @endphp
                        @foreach($levels as $i => $l)
                        @php $pct = round($l['filled']/$l['cap']*100); @endphp
                        <tr style="animation-delay:{{ 0.55 + $i*0.07 }}s;">
                            <td style="font-weight:500;color:#1e293b;">{{ $l['name'] }}</td>
                            <td style="padding:11px 16px;">
                                <div style="display:flex;align-items:center;gap:8px;">
                                    <div class="prog-track" style="flex:1;">
                                        <div class="prog-fill"
                                             style="width:{{ $pct }}%;
                                                    background:{{ $pct>=90 ? 'linear-gradient(90deg,#ef4444,#b91c1c)' : ($pct>=75 ? 'linear-gradient(90deg,#f59e0b,#b45309)' : 'linear-gradient(90deg,#22c55e,#15803d)') }};
                                                    animation-delay:{{ 0.6+$i*0.1 }}s;">
                                        </div>
                                    </div>
                                    <span style="font-size:12px;color:#64748b;min-width:28px;">{{ $pct }}%</span>
                                </div>
                            </td>
                            <td style="text-align:right;">{{ $l['filled'] }} / {{ $l['cap'] }}</td>
                            <td style="text-align:right;">
                                @if($pct>=90) <span class="pill pill-red">Hampir Penuh</span>
                                @elseif($pct>=75) <span class="pill pill-amber">Sedang</span>
                                @else <span class="pill pill-green">Tersedia</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </div><!-- /bot-left -->

        <div class="bot-right">

            <!-- Activity Log -->
            <div class="act-card anim-right d3">
                <div class="section-head">
                    <h3 class="section-title">Log Aktivitas</h3>
                    <a href="#" class="section-link">Selengkapnya →</a>
                </div>

                @php
                    $acts = [
                        ['title'=>'Pendaftaran PPDB Baru',    'sub'=>'Ahmad Dhani — calon siswa baru',    'time'=>'Baru saja','bg'=>'#fef2f2','ic'=>'#ef4444'],
                        ['title'=>'Pembayaran SPP Divalidasi','sub'=>'Budi Santoso — Kelas 7A',            'time'=>'45 mnt',   'bg'=>'#f0fdf4','ic'=>'#22c55e'],
                        ['title'=>'Data Guru Diperbarui',     'sub'=>'Siti Aminah, S.Pd — oleh Admin',    'time'=>'2 jam',    'bg'=>'#fffbeb','ic'=>'#f59e0b'],
                        ['title'=>'Ekspor Data Siswa',        'sub'=>'Admin — seluruh siswa aktif',        'time'=>'Kemarin',  'bg'=>'#eff6ff','ic'=>'#3b82f6'],
                        ['title'=>'Akun Guru Dibuat',         'sub'=>'Bpk. Rahmat, M.Pd — Matematika',   'time'=>'2 hari',   'bg'=>'#f5f3ff','ic'=>'#8b5cf6'],
                    ];
                @endphp

                @foreach($acts as $i => $a)
                <div class="act-item" style="animation-delay:{{ 0.28 + $i*0.08 }}s;">
                    <div class="act-icon" style="background:{{ $a['bg'] }}; color:{{ $a['ic'] }};">
                        <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div style="flex:1;min-width:0;">
                        <div class="act-title">{{ $a['title'] }}</div>
                        <div class="act-sub">{{ $a['sub'] }}</div>
                    </div>
                    <span class="act-time">{{ $a['time'] }}</span>
                </div>
                @endforeach
            </div>

            <!-- Ringkasan Hari Ini -->
            <div class="summary-card anim-right d5">
                <h3 class="section-title" style="margin-bottom:14px;">Ringkasan Hari Ini</h3>

                <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;margin-bottom:14px;">
                    <div class="mini-stat red">
                        <div class="mval">98%</div>
                        <div class="mlbl">Tingkat Kehadiran</div>
                    </div>
                    <div class="mini-stat green">
                        <div class="mval">6</div>
                        <div class="mlbl">Mapel Aktif Hari Ini</div>
                    </div>
                </div>

                <div class="divider"></div>
                <div style="font-size:11.5px;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px;">Status Operasional</div>

                @php
                    $ops = [
                        ['l'=>'Server Aplikasi',   's'=>'Aktif',    'c'=>'green'],
                        ['l'=>'Database',          's'=>'Aktif',    'c'=>'green'],
                        ['l'=>'Validasi PPDB',     's'=>'Menunggu', 'c'=>'amber'],
                        ['l'=>'Pembayaran Online', 's'=>'Aktif',    'c'=>'green'],
                    ];
                @endphp
                @foreach($ops as $i => $op)
                <div class="ops-row" style="animation-delay:{{ 0.48+$i*0.07 }}s;">
                    <span>{{ $op['l'] }}</span>
                    <span class="pill-ops-{{ $op['c'] }}">{{ $op['s'] }}</span>
                </div>
                @endforeach
            </div>

            <!-- Support Card -->
            <div class="support-card anim-right d7">
                <div style="display:flex;align-items:flex-start;gap:14px;">
                    <div style="width:40px;height:40px;border-radius:10px;background:rgba(255,255,255,0.2);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <svg width="20" height="20" fill="none" stroke="#fff" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                    <div style="flex:1;">
                        <div style="font-family:'Plus Jakarta Sans',sans-serif;font-size:14px;font-weight:700;color:#fff;margin-bottom:5px;">Bantuan Teknis</div>
                        <div style="font-size:12px;color:rgba(255,255,255,0.75);line-height:1.5;margin-bottom:14px;">Hubungi tim IT Support untuk kendala atau pertanyaan seputar sistem.</div>
                        <button class="btn-white">
                            <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            Hubungi Support
                        </button>
                    </div>
                </div>
            </div>

        </div><!-- /bot-right -->
    </div><!-- /bot-grid -->

    <script>
        // ── Counter Animation ──
        const observer = new IntersectionObserver(entries => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const target = parseInt(el.dataset.target);
                if (isNaN(target)) return;
                const unit = el.querySelector('span') ? el.querySelector('span').outerHTML : '';
                let cur = 0;
                const step = Math.max(1, Math.ceil(target / 45));
                const t = setInterval(() => {
                    cur = Math.min(cur + step, target);
                    el.innerHTML = cur + ' ' + unit;
                    if (cur >= target) clearInterval(t);
                }, 28);
                observer.unobserve(el);
            });
        }, { threshold: 0.3 });

        document.querySelectorAll('[data-target]').forEach(el => observer.observe(el));
    </script>

</x-app-layout>
