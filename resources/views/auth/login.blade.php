<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk — SMPN 5 SATAP BATULANTEH</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        @keyframes fadeUp   { from { opacity:0; transform:translateY(20px); } to { opacity:1; transform:translateY(0); } }
        @keyframes fadeIn   { from { opacity:0; } to { opacity:1; } }
        @keyframes shimmer  { 0%,100% { opacity:.6; } 50% { opacity:1; } }
        @keyframes floatLogo { 0%,100% { transform:translateY(0) rotate(0deg); } 50% { transform:translateY(-6px) rotate(1deg); } }
        @keyframes spinRing  { from { transform:rotate(0deg); } to { transform:rotate(360deg); } }
        @keyframes popIn     { 0% { transform:scale(0.7); opacity:0; } 70% { transform:scale(1.06); } 100% { transform:scale(1); opacity:1; } }
        @keyframes slideRight { from { opacity:0; transform:translateX(20px); } to { opacity:1; transform:translateX(0); } }

        html, body {
            height: 100%;
            font-family: 'Inter', sans-serif;
            -webkit-font-smoothing: antialiased;
        }

        /* ── Background ── */
        .login-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #f0f4f8;
            background-image:
                radial-gradient(ellipse 80% 60% at 20% 10%, rgba(30,58,138,0.12) 0%, transparent 70%),
                radial-gradient(ellipse 60% 50% at 80% 90%, rgba(251,191,36,0.08) 0%, transparent 70%);
            padding: 24px 16px;
            position: relative;
            overflow: hidden;
        }

        /* Decorative background shapes */
        .bg-shape {
            position: absolute;
            border-radius: 50%;
            pointer-events: none;
            z-index: 0;
        }
        .bg-shape-1 {
            width: 600px; height: 600px;
            top: -200px; left: -200px;
            background: linear-gradient(135deg, rgba(30,58,138,0.06), rgba(59,130,246,0.04));
            border: 1px solid rgba(30,58,138,0.05);
            animation: spinRing 60s linear infinite;
        }
        .bg-shape-2 {
            width: 400px; height: 400px;
            bottom: -120px; right: -100px;
            background: linear-gradient(135deg, rgba(251,191,36,0.06), rgba(245,158,11,0.03));
        }
        .bg-dots {
            position: absolute; inset: 0; z-index: 0;
            background-image: radial-gradient(circle, rgba(30,58,138,0.07) 1.5px, transparent 1.5px);
            background-size: 32px 32px;
        }

        /* ── Card ── */
        .login-card {
            position: relative; z-index: 1;
            width: 100%; max-width: 460px;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(15,23,42,0.12), 0 4px 16px rgba(15,23,42,0.06);
            overflow: hidden;
            animation: fadeUp 0.6s ease both;
        }

        /* ── Card top strip ── */
        .card-top {
            background: linear-gradient(135deg, #0f2557 0%, #1e3a8a 50%, #2563eb 100%);
            padding: 36px 40px 28px;
            position: relative;
            overflow: hidden;
            text-align: center;
        }
        .card-top::before {
            content: '';
            position: absolute;
            top: -60px; right: -60px;
            width: 200px; height: 200px;
            border-radius: 50%;
            background: rgba(255,255,255,0.04);
        }
        .card-top::after {
            content: '';
            position: absolute;
            bottom: -40px; left: -40px;
            width: 150px; height: 150px;
            border-radius: 50%;
            background: rgba(251,191,36,0.06);
        }
        .card-top-inner { position: relative; z-index: 1; }

        /* Logo area */
        .logo-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 0;
        }
        .logo-ring {
            position: relative;
            width: 108px; height: 108px;
            display: flex; align-items: center; justify-content: center;
            margin: 0 auto 16px;
        }
        .logo-ring::before {
            content: '';
            position: absolute; inset: 0;
            border-radius: 50%;
            border: 2px solid rgba(251,191,36,0.3);
            animation: shimmer 3s ease infinite;
        }
        .logo-ring::after {
            content: '';
            position: absolute;
            inset: -6px;
            border-radius: 50%;
            border: 1px dashed rgba(255,255,255,0.12);
            animation: spinRing 20s linear infinite;
        }
        .logo-img {
            width: 90px; height: 90px;
            object-fit: contain;
            border-radius: 50%;
            filter: drop-shadow(0 4px 12px rgba(0,0,0,0.5));
            animation: floatLogo 4s ease-in-out infinite, popIn 0.7s ease 0.1s both;
        }

        .card-school-name {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 16px;
            font-weight: 800;
            color: #fff;
            line-height: 1.3;
            letter-spacing: 0.3px;
        }
        .card-school-sub {
            font-size: 12px;
            font-weight: 500;
            color: rgba(255,255,255,0.55);
            letter-spacing: 1.2px;
            text-transform: uppercase;
            margin-top: 4px;
        }

        /* ── Card divider ── */
        .card-divider {
            height: 3px;
            background: linear-gradient(90deg, #fbbf24, #f59e0b, #fbbf24);
            background-size: 200% auto;
            animation: shimmer 2s linear infinite;
        }

        /* ── Card body (form) ── */
        .card-body {
            padding: 32px 40px 36px;
            animation: slideRight 0.5s ease 0.2s both;
        }

        .form-heading {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 20px;
            font-weight: 800;
            color: #0f172a;
            margin-bottom: 4px;
        }
        .form-heading-sub {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 26px;
        }

        /* Alert boxes */
        .alert-err {
            display: flex; align-items: flex-start; gap: 10px;
            background: #fff5f5; border: 1px solid #fed7d7;
            border-left: 3px solid #e53e3e;
            border-radius: 10px; padding: 12px 14px;
            margin-bottom: 20px;
            font-size: 13px; color: #c53030; line-height: 1.5;
        }
        .alert-err svg { flex-shrink: 0; margin-top: 1px; }
        .alert-status {
            background: #f0fff4; border: 1px solid #c6f6d5;
            border-left: 3px solid #38a169;
            border-radius: 10px; padding: 12px 14px;
            margin-bottom: 20px; font-size: 13px; color: #276749;
        }

        /* Form group */
        .fgrp { margin-bottom: 18px; }
        .flbl {
            display: block;
            font-size: 12.5px; font-weight: 600; color: #374151;
            margin-bottom: 6px;
        }
        .finp-wrap { position: relative; }
        .finp-icon {
            position: absolute; left: 13px; top: 50%;
            transform: translateY(-50%);
            color: #9ca3af; pointer-events: none;
            display: flex; align-items: center;
        }
        .finp {
            width: 100%;
            padding: 11px 14px 11px 40px;
            font-size: 14px; font-family: 'Inter', sans-serif;
            color: #1e293b;
            background: #f9fafb;
            border: 1.5px solid #e5e7eb;
            border-radius: 10px;
            outline: none;
            transition: all 0.2s;
        }
        .finp::placeholder { color: #9ca3af; font-size: 13px; }
        .finp:focus {
            background: #fff;
            border-color: #1e3a8a;
            box-shadow: 0 0 0 3px rgba(30,58,138,0.1);
        }
        .finp.err { border-color: #e53e3e; }
        .ferr { font-size: 12px; color: #e53e3e; margin-top: 5px; }

        .eye-btn {
            position: absolute; right: 12px; top: 50%;
            transform: translateY(-50%);
            background: none; border: none; cursor: pointer;
            color: #9ca3af; padding: 4px;
            transition: color 0.2s;
            display: flex; align-items: center;
        }
        .eye-btn:hover { color: #374151; }

        /* Remember / Forgot row */
        .opts {
            display: flex; align-items: center;
            justify-content: space-between;
            margin-bottom: 24px;
        }
        .chk-label {
            display: flex; align-items: center; gap: 7px;
            font-size: 13px; color: #6b7280; cursor: pointer;
        }
        .chk-label input[type=checkbox] {
            width: 15px; height: 15px;
            accent-color: #1e3a8a; cursor: pointer;
        }
        .lnk-forgot {
            font-size: 13px; font-weight: 600; color: #1e3a8a;
            transition: color 0.2s;
        }
        .lnk-forgot:hover { color: #2563eb; }

        /* Submit */
        .btn-submit {
            width: 100%;
            padding: 13px 20px;
            font-size: 14.5px; font-weight: 700;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #fff;
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
            border: none; border-radius: 10px; cursor: pointer;
            display: flex; align-items: center; justify-content: center; gap: 8px;
            letter-spacing: 0.3px;
            box-shadow: 0 4px 14px rgba(30,58,138,0.35);
            transition: all 0.25s;
            position: relative; overflow: hidden;
        }
        .btn-submit::after {
            content: '';
            position: absolute; inset: 0;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent);
            transform: translateX(-100%);
            transition: transform 0.4s;
        }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 8px 22px rgba(30,58,138,0.42); }
        .btn-submit:hover::after { transform: translateX(100%); }
        .btn-submit:active { transform: translateY(0); }

        /* Role badges */
        .roles-row {
            display: flex; align-items: center; gap: 8px;
            margin-top: 24px; padding-top: 20px;
            border-top: 1px solid #f3f4f6;
        }
        .roles-label { font-size: 11.5px; color: #9ca3af; font-weight: 500; white-space: nowrap; }
        .role-pill {
            display: inline-flex; align-items: center; gap: 5px;
            font-size: 11.5px; font-weight: 600; color: #1e3a8a;
            background: #eff6ff; border: 1px solid #bfdbfe;
            padding: 4px 10px; border-radius: 100px;
        }

        /* Footer */
        .card-foot {
            padding: 14px 40px 18px;
            background: #f9fafb;
            border-top: 1px solid #f1f5f9;
            text-align: center;
            font-size: 12px; color: #9ca3af;
        }
        .card-foot strong { color: #fbbf24; font-weight: 700; }

        @media (max-width: 500px) {
            .card-body { padding: 24px 24px 28px; }
            .card-top  { padding: 28px 24px 22px; }
            .card-foot { padding: 12px 24px 16px; }
        }
    </style>
</head>
<body>
<div class="login-page">
    <div class="bg-dots"></div>
    <div class="bg-shape bg-shape-1"></div>
    <div class="bg-shape bg-shape-2"></div>

    <div class="login-card">

        <!-- ══ TOP ══ -->
        <div class="card-top">
            <div class="card-top-inner">
                <div class="logo-container">
                    <div class="logo-ring">
                        <img src="{{ asset('images/logo.png') }}" alt="Logo SMPN 5 SATAP Batulanteh" class="logo-img">
                    </div>
                    <div class="card-school-name">SMPN 5 SATAP BATULANTEH</div>
                    <div class="card-school-sub">Kab. Sumbawa — NTB</div>
                </div>
            </div>
        </div>

        <!-- ══ ACCENT LINE ══ -->
        <div class="card-divider"></div>

        <!-- ══ FORM ══ -->
        <div class="card-body">
            <div class="form-heading">Masuk ke Sistem</div>
            <div class="form-heading-sub">Silakan masukkan kredensial akun Anda</div>

            @if (session('status'))
                <div class="alert-status">{{ session('status') }}</div>
            @endif

            @if ($errors->any())
                <div class="alert-err">
                    <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="fgrp">
                    <label for="email" class="flbl">Alamat Email</label>
                    <div class="finp-wrap">
                        <span class="finp-icon">
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </span>
                        <input type="email" id="email" name="email"
                               value="{{ old('email') }}"
                               class="finp {{ $errors->has('email') ? 'err' : '' }}"
                               placeholder="email@smpn5satap.sch.id"
                               required autofocus autocomplete="username">
                    </div>
                    @error('email')<div class="ferr">{{ $message }}</div>@enderror
                </div>

                <!-- Password -->
                <div class="fgrp">
                    <label for="password" class="flbl">Kata Sandi</label>
                    <div class="finp-wrap">
                        <span class="finp-icon">
                            <svg width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </span>
                        <input type="password" id="password" name="password"
                               class="finp {{ $errors->has('password') ? 'err' : '' }}"
                               placeholder="••••••••"
                               required autocomplete="current-password">
                        <button type="button" class="eye-btn" id="eye-btn" onclick="togglePass()">
                            <svg id="eye-on" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg id="eye-off" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="display:none">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                            </svg>
                        </button>
                    </div>
                    @error('password')<div class="ferr">{{ $message }}</div>@enderror
                </div>

                <!-- Options -->
                <div class="opts">
                    <label class="chk-label">
                        <input type="checkbox" name="remember" id="remember_me">
                        Ingat saya
                    </label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="lnk-forgot">Lupa password?</a>
                    @endif
                </div>

                <!-- Submit -->
                <button type="submit" class="btn-submit" id="btn-submit">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                    </svg>
                    Masuk ke Sistem
                </button>
            </form>

            <!-- Role badges -->
            <div class="roles-row">
                <span class="roles-label">Untuk:</span>
                <span class="role-pill">🏫 Admin</span>
                <span class="role-pill">👨‍🏫 Guru</span>
                <span class="role-pill">🎓 Siswa</span>
            </div>
        </div>

        <!-- ══ FOOTER ══ -->
        <div class="card-foot">
            &copy; {{ date('Y') }} <strong>SMPN 5 SATAP BATULANTEH</strong> · Kab. Sumbawa, NTB
        </div>
    </div>
</div>

<script>
function togglePass() {
    const inp = document.getElementById('password');
    const on  = document.getElementById('eye-on');
    const off = document.getElementById('eye-off');
    if (inp.type === 'password') {
        inp.type = 'text';
        on.style.display  = 'none';
        off.style.display = 'block';
    } else {
        inp.type = 'password';
        on.style.display  = 'block';
        off.style.display = 'none';
    }
}

document.querySelector('form').addEventListener('submit', function() {
    const btn = document.getElementById('btn-submit');
    btn.innerHTML = `<svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="animation:spin .8s linear infinite"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg> Memproses...`;
    btn.disabled = true;
    btn.style.opacity = '0.85';
});
</script>
<style>@keyframes spin { from{transform:rotate(0deg)} to{transform:rotate(360deg)} }</style>
</body>
</html>
