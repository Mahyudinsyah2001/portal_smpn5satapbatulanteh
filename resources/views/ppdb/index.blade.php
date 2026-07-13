<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pendaftaran PPDB - SMPN 5 SATAP BATULANTEH</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800;900&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* ═══ RESET & BASE ═══ */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; color: #1e293b; background: #f0f4f8; -webkit-font-smoothing: antialiased; }

        /* ═══ ANIMATIONS ═══ */
        @keyframes fadeUp { from{opacity:0;transform:translateY(20px)} to{opacity:1;transform:translateY(0)} }
        @keyframes fadeIn { from{opacity:0} to{opacity:1} }
        @keyframes slideDown { from{opacity:0;transform:translateY(-12px)} to{opacity:1;transform:translateY(0)} }
        
        /* ═══ BACKGROUND ═══ */
        .page-bg {
            position: fixed; inset: 0; z-index: -1;
            background-image: 
                radial-gradient(ellipse 80% 60% at 20% 10%, rgba(30,58,138,0.1) 0%, transparent 70%),
                radial-gradient(ellipse 60% 50% at 80% 90%, rgba(251,191,36,0.06) 0%, transparent 70%);
        }

        /* ═══ NAVBAR ═══ */
        .top-nav {
            background: #fff;
            padding: 16px 32px;
            display: flex; align-items: center; justify-content: space-between;
            box-shadow: 0 4px 12px rgba(15,23,42,0.04);
            animation: slideDown 0.5s ease both;
        }
        .nav-back {
            display: inline-flex; align-items: center; gap: 8px;
            font-size: 14px; font-weight: 600; color: #64748b;
            transition: color 0.2s;
        }
        .nav-back:hover { color: #1e3a8a; }

        /* ═══ FORM CONTAINER ═══ */
        .form-wrapper {
            max-width: 900px;
            margin: 40px auto 80px;
            padding: 0 20px;
            animation: fadeUp 0.6s ease 0.1s both;
        }
        
        /* Form Card */
        .fcard {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 20px 50px rgba(15,23,42,0.08);
            overflow: hidden;
        }

        /* Header */
        .fhead {
            background: linear-gradient(135deg, #0f2557 0%, #1e3a8a 100%);
            padding: 40px;
            text-align: center;
            position: relative; overflow: hidden;
        }
        .fhead::before {
            content:''; position:absolute; top:-50px; left:-50px; width:180px; height:180px; border-radius:50%; background:rgba(255,255,255,0.04);
        }
        .fhead-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 28px; font-weight: 800; color: #fff;
            margin-bottom: 6px; position: relative; z-index: 1;
        }
        .fhead-sub {
            font-size: 14px; font-weight: 500; color: rgba(255,255,255,0.7);
            letter-spacing: 0.5px; position: relative; z-index: 1;
        }
        .fhead-accent {
            height: 4px; background: linear-gradient(90deg, #fbbf24, #f59e0b, #fbbf24);
        }

        /* Body */
        .fbody { padding: 40px; }

        /* Alert */
        .alert-success {
            display: flex; align-items: center; gap: 12px;
            background: #f0fdf4; border: 1px solid #bbf7d0;
            border-left: 4px solid #22c55e;
            padding: 16px 20px; border-radius: 12px;
            margin-bottom: 30px;
        }
        .alert-success-text {
            font-size: 14px; font-weight: 500; color: #15803d; line-height: 1.5;
        }
        
        /* Section Title */
        .sec-title {
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 18px; font-weight: 700; color: #0f172a;
            margin-bottom: 20px;
            display: flex; align-items: center; gap: 10px;
        }
        .sec-title span {
            display: flex; align-items: center; justify-content: center;
            width: 28px; height: 28px; background: #eff6ff; color: #1e3a8a;
            border-radius: 8px; font-size: 14px; font-weight: 800;
        }

        /* Grid */
        .fgrid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 40px; }
        .fgrid-full { grid-column: 1 / -1; }

        /* Form Group */
        .fgrp { margin-bottom: 0; }
        .flbl { display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px; }
        .flbl span { color: #ef4444; } /* required star */
        .finp {
            width: 100%; padding: 12px 16px;
            font-family: 'Inter', sans-serif; font-size: 14px; color: #1e293b;
            background: #f8fafc; border: 1.5px solid #e2e8f0;
            border-radius: 10px; outline: none; transition: all 0.2s;
        }
        .finp:focus { background: #fff; border-color: #1e3a8a; box-shadow: 0 0 0 3px rgba(30,58,138,0.1); }
        .ferr { font-size: 12px; color: #ef4444; margin-top: 6px; display: block; }
        
        /* Radio */
        .fradio-wrap { display: flex; gap: 20px; }
        .fradio {
            display: flex; align-items: center; gap: 8px;
            cursor: pointer; font-size: 14px; font-weight: 500; color: #475569;
        }
        .fradio input {
            width: 18px; height: 18px; accent-color: #1e3a8a; cursor: pointer;
        }

        /* File Upload */
        .fupload {
            border: 2px dashed #cbd5e1; border-radius: 12px;
            background: #f8fafc; padding: 20px; text-align: center;
            transition: all 0.2s; position: relative;
            display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 8px;
        }
        .fupload:hover { border-color: #3b82f6; background: #eff6ff; }
        .fupload input[type="file"] {
            position: absolute; inset: 0; opacity: 0; cursor: pointer; width: 100%; height: 100%;
        }
        .fupload-icon {
            width: 40px; height: 40px; background: #fff; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            color: #3b82f6; box-shadow: 0 2px 8px rgba(0,0,0,0.05);
        }
        .fupload-text { font-size: 13px; font-weight: 600; color: #334155; }
        .fupload-sub { font-size: 11px; color: #64748b; }
        
        /* Selected file text */
        .file-name-display { font-size: 12px; font-weight: 600; color: #16a34a; margin-top: 5px; word-break: break-all; display: none; }

        /* Button */
        .btn-submit {
            width: 100%; display: flex; align-items: center; justify-content: center; gap: 10px;
            background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
            color: #fff; font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 16px; font-weight: 800;
            padding: 16px; border: none; border-radius: 12px;
            cursor: pointer; box-shadow: 0 6px 20px rgba(30,58,138,0.3);
            transition: all 0.25s; margin-top: 10px;
        }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 8px 25px rgba(30,58,138,0.4); }

        @media(max-width: 640px) {
            .fgrid { grid-template-columns: 1fr; }
            .fbody { padding: 24px; }
            .fhead { padding: 30px 20px; }
        }
    </style>
</head>
<body>

    <div class="page-bg"></div>

    <nav class="top-nav">
        <a href="{{ url('/') }}" class="nav-back">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali ke Beranda
        </a>
        <div style="font-family:'Plus Jakarta Sans'; font-weight:800; color:#0f172a;">PPDB Online</div>
    </nav>

    <div class="form-wrapper">
        <div class="fcard">
            
            <div class="fhead">
                <div class="fhead-title">Formulir Pendaftaran</div>
                <div class="fhead-sub">Penerimaan Peserta Didik Baru (PPDB) Tahun {{ date('Y') }}/{{ date('Y')+1 }}</div>
            </div>
            <div class="fhead-accent"></div>

            <div class="fbody">
                @if(session('success'))
                    <div class="alert-success">
                        <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <div class="alert-success-text">{{ session('success') }}</div>
                    </div>
                @endif

                <form action="{{ route('ppdb.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    
                    <!-- BAGIAN 1: DATA DIRI -->
                    <div class="sec-title"><span>1</span> Data Calon Siswa</div>
                    
                    <div class="fgrid">
                        <div class="fgrp">
                            <label class="flbl">Nama Lengkap <span>*</span></label>
                            <input type="text" name="full_name" value="{{ old('full_name') }}" class="finp" placeholder="Masukkan nama sesuai Akta" required>
                            @error('full_name') <span class="ferr">{{ $message }}</span> @enderror
                        </div>
                        <div class="fgrp">
                            <label class="flbl">NISN</label>
                            <input type="text" name="nisn" value="{{ old('nisn') }}" class="finp" placeholder="Nomor Induk Siswa Nasional">
                            @error('nisn') <span class="ferr">{{ $message }}</span> @enderror
                        </div>

                        <div class="fgrp">
                            <label class="flbl">Tempat Lahir <span>*</span></label>
                            <input type="text" name="place_of_birth" value="{{ old('place_of_birth') }}" class="finp" required>
                            @error('place_of_birth') <span class="ferr">{{ $message }}</span> @enderror
                        </div>
                        <div class="fgrp">
                            <label class="flbl">Tanggal Lahir <span>*</span></label>
                            <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" class="finp" required>
                            @error('date_of_birth') <span class="ferr">{{ $message }}</span> @enderror
                        </div>

                        <div class="fgrp fgrid-full">
                            <label class="flbl">Jenis Kelamin <span>*</span></label>
                            <div class="fradio-wrap">
                                <label class="fradio">
                                    <input type="radio" name="gender" value="L" {{ old('gender') == 'L' ? 'checked' : '' }} required> Laki-laki
                                </label>
                                <label class="fradio">
                                    <input type="radio" name="gender" value="P" {{ old('gender') == 'P' ? 'checked' : '' }} required> Perempuan
                                </label>
                            </div>
                            @error('gender') <span class="ferr">{{ $message }}</span> @enderror
                        </div>

                        <div class="fgrp fgrid-full">
                            <label class="flbl">Alamat Lengkap <span>*</span></label>
                            <textarea name="address" rows="3" class="finp" required>{{ old('address') }}</textarea>
                            @error('address') <span class="ferr">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- BAGIAN 2: DATA ORANG TUA -->
                    <div class="sec-title" style="padding-top:20px; border-top:1px solid #f1f5f9;"><span>2</span> Data Orang Tua / Wali</div>
                    
                    <div class="fgrid">
                        <div class="fgrp">
                            <label class="flbl">Nama Orang Tua/Wali <span>*</span></label>
                            <input type="text" name="parent_name" value="{{ old('parent_name') }}" class="finp" required>
                            @error('parent_name') <span class="ferr">{{ $message }}</span> @enderror
                        </div>
                        <div class="fgrp">
                            <label class="flbl">No. HP / WhatsApp <span>*</span></label>
                            <input type="text" name="parent_phone" value="{{ old('parent_phone') }}" class="finp" placeholder="08..." required>
                            @error('parent_phone') <span class="ferr">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- BAGIAN 3: BERKAS -->
                    <div class="sec-title" style="padding-top:20px; border-top:1px solid #f1f5f9;">
                        <span>3</span> Unggah Berkas Wajib
                    </div>
                    <p style="font-size:13px; color:#64748b; margin-top:-12px; margin-bottom:24px;">Format file: PDF, JPG, PNG. Maksimal 2MB per file.</p>
                    
                    <div class="fgrid" style="grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));">
                        
                        <!-- Ijazah -->
                        <div class="fgrp">
                            <label class="flbl">Ijazah / SKL <span>*</span></label>
                            <div class="fupload" id="up-ijazah">
                                <div class="fupload-icon"><svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg></div>
                                <div class="fupload-text">Pilih File</div>
                                <div class="fupload-sub">Klik atau Drag kesini</div>
                                <input type="file" name="ijazah_file" required accept=".pdf,image/*" onchange="showFile(this, 'txt-ijazah', 'up-ijazah')">
                            </div>
                            <div class="file-name-display" id="txt-ijazah"></div>
                            @error('ijazah_file') <span class="ferr">{{ $message }}</span> @enderror
                        </div>

                        <!-- KK -->
                        <div class="fgrp">
                            <label class="flbl">Kartu Keluarga (KK) <span>*</span></label>
                            <div class="fupload" id="up-kk">
                                <div class="fupload-icon"><svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg></div>
                                <div class="fupload-text">Pilih File</div>
                                <div class="fupload-sub">Klik atau Drag kesini</div>
                                <input type="file" name="kk_file" required accept=".pdf,image/*" onchange="showFile(this, 'txt-kk', 'up-kk')">
                            </div>
                            <div class="file-name-display" id="txt-kk"></div>
                            @error('kk_file') <span class="ferr">{{ $message }}</span> @enderror
                        </div>

                        <!-- Akta -->
                        <div class="fgrp">
                            <label class="flbl">Akta Kelahiran <span>*</span></label>
                            <div class="fupload" id="up-akta">
                                <div class="fupload-icon"><svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg></div>
                                <div class="fupload-text">Pilih File</div>
                                <div class="fupload-sub">Klik atau Drag kesini</div>
                                <input type="file" name="akta_file" required accept=".pdf,image/*" onchange="showFile(this, 'txt-akta', 'up-akta')">
                            </div>
                            <div class="file-name-display" id="txt-akta"></div>
                            @error('akta_file') <span class="ferr">{{ $message }}</span> @enderror
                        </div>

                    </div>

                    <button type="submit" class="btn-submit" id="btn-submit">
                        Kirim Pendaftaran Sekarang
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"/></svg>
                    </button>

                </form>
            </div>
        </div>
    </div>

    <script>
        // Tampilkan nama file saat dipilih dan ubah style kotak
        function showFile(input, txtId, upId) {
            const txt = document.getElementById(txtId);
            const box = document.getElementById(upId);
            if(input.files && input.files[0]) {
                txt.textContent = '✓ ' + input.files[0].name;
                txt.style.display = 'block';
                box.style.borderColor = '#16a34a';
                box.style.background = '#f0fdf4';
            } else {
                txt.style.display = 'none';
                box.style.borderColor = '#cbd5e1';
                box.style.background = '#f8fafc';
            }
        }

        // Efek loading saat disubmit
        document.querySelector('form').addEventListener('submit', function(e) {
            const btn = document.getElementById('btn-submit');
            btn.innerHTML = `<svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="animation:spin .8s linear infinite"><path stroke-linecap="round" stroke-linejoin="round" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/></svg> Memproses Pendaftaran...`;
            btn.disabled = true;
            btn.style.opacity = '0.8';
        });
    </script>
    <style>@keyframes spin{to{transform:rotate(360deg)}}</style>
</body>
</html>
