<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:15px;font-weight:700;color:#0f172a;margin:0;">
                Tambah Guru Baru
            </h2>
            <p style="font-size:12px;color:#64748b;margin-top:2px;">
                Registrasi akun dan biodata tenaga pendidik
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
            background:#fffbeb; color:#d97706;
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
            background:#fff; border-color:#f59e0b;
            box-shadow:0 0 0 3px rgba(245,158,11,0.15);
        }
        .finp::placeholder { color:#94a3b8; }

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
            color:#fff; background:linear-gradient(135deg,#f59e0b,#d97706);
            border:none; border-radius:8px; cursor:pointer;
            box-shadow:0 4px 12px rgba(245,158,11,0.3);
            transition:all 0.2s;
        }
        .btn-submit:hover { transform:translateY(-1px); box-shadow:0 6px 16px rgba(245,158,11,0.4); }
    </style>

    <div class="anim-up">
        <div class="fcard">
            
            <form action="{{ route('teachers.store') }}" method="POST">
                @csrf
                
                <!-- Section 1: Account -->
                <div class="fhead">
                    <div class="fhead-icon">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 11c0 3.517-1.009 6.799-2.753 9.571m-3.44-2.04l.054-.09A13.916 13.916 0 008 11a4 4 0 118 0c0 1.017-.07 2.019-.203 3m-2.118 6.844A21.88 21.88 0 0015.171 17m3.839 1.132c.645-2.266.99-4.659.99-7.132A8 8 0 008 4.07M3 15.364c.64-1.319 1-2.8 1-4.364 0-1.457.39-2.823 1.07-4"/></svg>
                    </div>
                    <div class="fhead-title">Informasi Akun (Login)</div>
                </div>
                
                <div class="fgrid">
                    <div class="fgrp">
                        <label class="flbl">Nama Lengkap</label>
                        <input type="text" name="name" class="finp" placeholder="Masukkan nama lengkap dengan gelar" required>
                    </div>
                    <div class="fgrp">
                        <label class="flbl">Email</label>
                        <input type="email" name="email" class="finp" placeholder="email@sekolah.sch.id" required>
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
                    <div class="fhead-title">Biodata &amp; Kepegawaian</div>
                </div>

                <div class="fgrid">
                    <div class="fgrp">
                        <label class="flbl">NIP (Opsional)</label>
                        <input type="text" name="nip" class="finp" placeholder="Nomor Induk Pegawai">
                    </div>
                    <div class="fgrp">
                        <label class="flbl">NUPTK (Opsional)</label>
                        <input type="text" name="nuptk" class="finp" placeholder="Nomor Unik Pendidik">
                    </div>
                    <div class="fgrp">
                        <label class="flbl">Jenis Kelamin</label>
                        <select name="gender" class="finp" required>
                            <option value="">Pilih jenis kelamin</option>
                            <option value="L">Laki-Laki</option>
                            <option value="P">Perempuan</option>
                        </select>
                    </div>
                    <div class="fgrp">
                        <label class="flbl">No. Handphone / WA</label>
                        <input type="text" name="phone" class="finp" placeholder="Contoh: 08123456789">
                    </div>
                    <div class="fgrp fcol-full">
                        <label class="flbl">Spesialisasi Mata Pelajaran</label>
                        <input type="text" name="subject_specialty" class="finp" placeholder="Misal: Matematika, IPA Terpadu">
                    </div>
                    <div class="fgrp fcol-full">
                        <label class="flbl">Alamat Lengkap</label>
                        <textarea name="address" rows="3" class="finp" placeholder="Alamat domisili saat ini"></textarea>
                    </div>
                </div>

                <div class="factions">
                    <a href="{{ route('teachers.index') }}" class="btn-cancel">Batal</a>
                    <button type="submit" class="btn-submit">Simpan Data Guru</button>
                </div>
            </form>
            
        </div>
    </div>
</x-app-layout>
