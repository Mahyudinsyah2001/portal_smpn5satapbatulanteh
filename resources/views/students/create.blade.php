<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:15px;font-weight:700;color:#0f172a;margin:0;">
                Tambah Siswa Baru
            </h2>
            <p style="font-size:12px;color:#64748b;margin-top:2px;">
                Registrasi data induk siswa dan kontak orang tua
            </p>
        </div>
    </x-slot>

    <style>
        @keyframes fadeInUp   { from{opacity:0;transform:translateY(16px)} to{opacity:1;transform:translateY(0)} }
        .anim-up { animation: fadeInUp 0.45s ease both; }
        
        /* Form Card */
        .fcard {
            background:#fff;
            border:1px solid #e2e8f0;
            border-radius:12px;
            padding:30px;
            max-width:800px;
            margin:0 auto;
            box-shadow: 0 4px 14px rgba(0,0,0,0.03);
        }

        .fhead {
            display:flex; align-items:center; gap:10px;
            padding-bottom:12px; margin-bottom:20px;
            border-bottom:1px solid #f1f5f9;
        }
        .fhead-icon {
            width:32px; height:32px; border-radius:8px;
            background:#fef2f2; color:#ef4444;
            display:flex; align-items:center; justify-content:center;
        }
        .fhead-title {
            font-family:'Plus Jakarta Sans',sans-serif;
            font-size:15px; font-weight:700; color:#0f172a;
        }

        /* Form Grid */
        .fgrid {
            display:grid; grid-template-columns:1fr 1fr; gap:20px;
            margin-bottom:30px;
        }
        @media(max-width:640px){ .fgrid { grid-template-columns:1fr; } }
        .fcol-full { grid-column: 1 / -1; }

        /* Input Styles */
        .fgrp { display:flex; flex-direction:column; gap:6px; }
        .flbl { font-size:12.5px; font-weight:600; color:#334155; }
        .finp {
            width:100%; padding:10px 14px;
            font-size:13px; color:#1e293b;
            background:#f8fafc; border:1px solid #cbd5e1;
            border-radius:8px; outline:none; transition:all 0.2s;
        }
        .finp:focus {
            background:#fff; border-color:#ef4444;
            box-shadow:0 0 0 3px rgba(239,68,68,0.15);
        }
        .finp::placeholder { color:#94a3b8; }

        /* Error Alert */
        .error-alert {
            background:#fff1f2; border:1px solid #fecdd3;
            border-left:4px solid #e11d48; border-radius:8px;
            padding:12px 16px; margin-bottom:24px;
            color:#be123c; font-size:13px;
        }
        .error-alert ul { margin-top:4px; padding-left:20px; }

        /* Actions */
        .factions {
            display:flex; justify-content:flex-end; gap:12px;
            margin-top:10px; padding-top:20px;
            border-top:1px solid #f1f5f9;
        }

        .btn-cancel {
            padding:10px 20px; font-size:13px; font-weight:600;
            color:#475569; background:#f1f5f9;
            border:none; border-radius:8px; cursor:pointer;
            text-decoration:none; transition:all 0.2s;
        }
        .btn-cancel:hover { background:#e2e8f0; color:#1e293b; }

        .btn-submit {
            padding:10px 24px; font-size:13px; font-weight:700;
            color:#fff; background:linear-gradient(135deg,#ef4444,#dc2626);
            border:none; border-radius:8px; cursor:pointer;
            box-shadow:0 4px 12px rgba(239,68,68,0.3);
            transition:all 0.2s;
        }
        .btn-submit:hover { transform:translateY(-1px); box-shadow:0 6px 16px rgba(239,68,68,0.4); }
    </style>

    <div class="anim-up">
        <div class="fcard">
            
            @if ($errors->any())
                <div class="error-alert">
                    <div style="font-weight:700;display:flex;align-items:center;gap:6px;">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        Terdapat kesalahan pada isian:
                    </div>
                    <ul style="list-style:disc;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('students.store') }}" method="POST">
                @csrf
                
                <!-- Section 1: Account -->
                <div class="fhead">
                    <div class="fhead-icon">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
                    </div>
                    <div class="fhead-title">Informasi Akun (Login)</div>
                </div>
                
                <div class="fgrid">
                    <div class="fgrp">
                        <label class="flbl">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="finp" placeholder="Sesuai Akta Kelahiran" required>
                    </div>
                    <div class="fgrp">
                        <label class="flbl">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="finp" placeholder="Email aktif siswa/ortu" required>
                    </div>
                    <div class="fgrp">
                        <label class="flbl">Password</label>
                        <input type="password" name="password" class="finp" placeholder="Minimal 8 karakter" required>
                    </div>
                    <div class="fgrp">
                        <label class="flbl">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="finp" placeholder="Ketik ulang password" required>
                    </div>
                </div>

                <!-- Section 2: Personal Info -->
                <div class="fhead mt-4">
                    <div class="fhead-icon">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2"/></svg>
                    </div>
                    <div class="fhead-title">Data Diri Siswa</div>
                </div>

                <div class="fgrid">
                    <div class="fgrp">
                        <label class="flbl">NIS (Opsional)</label>
                        <input type="text" name="nis" value="{{ old('nis') }}" class="finp" placeholder="Nomor Induk Siswa">
                    </div>
                    <div class="fgrp">
                        <label class="flbl">NISN (Opsional)</label>
                        <input type="text" name="nisn" value="{{ old('nisn') }}" class="finp" placeholder="Nomor Induk Siswa Nasional">
                    </div>
                    <div class="fgrp">
                        <label class="flbl">Tempat Lahir</label>
                        <input type="text" name="place_of_birth" value="{{ old('place_of_birth') }}" class="finp" placeholder="Kota Kelahiran">
                    </div>
                    <div class="fgrp">
                        <label class="flbl">Tanggal Lahir</label>
                        <input type="date" name="date_of_birth" value="{{ old('date_of_birth') }}" class="finp">
                    </div>
                    <div class="fgrp">
                        <label class="flbl">Jenis Kelamin</label>
                        <select name="gender" class="finp" required>
                            <option value="">Pilih</option>
                            <option value="L" {{ old('gender') == 'L' ? 'selected' : '' }}>Laki-Laki</option>
                            <option value="P" {{ old('gender') == 'P' ? 'selected' : '' }}>Perempuan</option>
                        </select>
                    </div>
                    <div class="fgrp">
                        <label class="flbl">Tanggal Masuk</label>
                        <input type="date" name="enrollment_date" value="{{ old('enrollment_date') }}" class="finp">
                    </div>
                    <div class="fgrp fcol-full">
                        <label class="flbl">Alamat Lengkap</label>
                        <textarea name="address" rows="3" class="finp" placeholder="Alamat domisili saat ini">{{ old('address') }}</textarea>
                    </div>
                </div>

                <!-- Section 3: Parent Info -->
                <div class="fhead mt-4">
                    <div class="fhead-icon">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </div>
                    <div class="fhead-title">Data Orang Tua / Wali</div>
                </div>

                <div class="fgrid">
                    <div class="fgrp">
                        <label class="flbl">Nama Orang Tua / Wali</label>
                        <input type="text" name="parent_name" value="{{ old('parent_name') }}" class="finp" placeholder="Nama wali murid">
                    </div>
                    <div class="fgrp">
                        <label class="flbl">No. HP / WhatsApp</label>
                        <input type="text" name="parent_phone" value="{{ old('parent_phone') }}" class="finp" placeholder="Kontak yang bisa dihubungi">
                    </div>
                </div>

                <div class="factions">
                    <a href="{{ route('students.index') }}" class="btn-cancel">Batal</a>
                    <button type="submit" class="btn-submit">Simpan Data Siswa</button>
                </div>
            </form>
            
        </div>
    </div>
</x-app-layout>
