<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:15px;font-weight:700;color:#0f172a;margin:0;">
                Pengaturan Sistem
            </h2>
            <p style="font-size:12px;color:#64748b;margin-top:2px;">
                Konfigurasi profil sekolah dan preferensi aplikasi
            </p>
        </div>
    </x-slot>

    <style>
        @keyframes fadeInUp { from{opacity:0;transform:translateY(16px)} to{opacity:1;transform:translateY(0)} }
        .anim-up { animation: fadeInUp 0.45s ease both; }
        .d1{animation-delay:.06s} .d2{animation-delay:.12s} .d3{animation-delay:.18s}
        
        .pg { display:flex; flex-direction:column; gap:18px; }

        /* Alert */
        .alert-success {
            display:flex; align-items:center; gap:10px;
            padding:12px 16px;
            background:#f0fdf4; border:1px solid #bbf7d0;
            border-left:4px solid #22c55e;
            border-radius:8px; color:#15803d;
            font-size:13px; font-weight:500;
        }

        /* Form Card */
        .fcard {
            background:#fff; border:1px solid #e2e8f0; border-radius:12px;
            padding:30px; box-shadow: 0 4px 14px rgba(0,0,0,0.03);
            max-width:800px; margin:0 auto; width: 100%;
        }

        .fhead {
            display:flex; align-items:center; gap:10px;
            padding-bottom:12px; margin-bottom:20px;
            border-bottom:1px solid #f1f5f9;
        }
        .fhead-icon {
            width:32px; height:32px; border-radius:8px;
            background:#f1f5f9; color:#475569;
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
            width:100%; padding:10px 14px; font-size:13px; color:#1e293b;
            background:#f8fafc; border:1px solid #cbd5e1; border-radius:8px; outline:none; transition:all 0.2s;
        }
        .finp:focus { background:#fff; border-color:#475569; box-shadow:0 0 0 3px rgba(71,85,105,0.15); }

        /* Actions */
        .factions {
            display:flex; justify-content:flex-end; gap:12px;
            margin-top:10px; padding-top:20px; border-top:1px solid #f1f5f9;
        }

        .btn-submit {
            padding:10px 24px; font-size:13px; font-weight:700;
            color:#fff; background:linear-gradient(135deg,#475569,#1e293b);
            border:none; border-radius:8px; cursor:pointer;
            box-shadow:0 4px 12px rgba(71,85,105,0.3);
            transition:all 0.2s;
        }
        .btn-submit:hover { transform:translateY(-1px); box-shadow:0 6px 16px rgba(71,85,105,0.4); }
    </style>

    <div class="pg">
        
        @if(session('success'))
        <div class="alert-success anim-up d1">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('success') }}
        </div>
        @endif

        <div class="anim-up d2">
            <div class="fcard">
                
                <form action="{{ route('settings.update') }}" method="POST">
                    @csrf @method('PUT')
                    
                    <div class="fhead">
                        <div class="fhead-icon">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        </div>
                        <div class="fhead-title">Profil Institusi Sekolah</div>
                    </div>
                    
                    <div class="fgrid">
                        <div class="fgrp fcol-full">
                            <label class="flbl">Nama Sekolah</label>
                            <input type="text" name="name" value="{{ old('name', $profile->name ?? '') }}" class="finp" required>
                        </div>
                        
                        <div class="fgrp">
                            <label class="flbl">Email Sekolah</label>
                            <input type="email" name="email" value="{{ old('email', $profile->email ?? '') }}" class="finp" required>
                        </div>
                        <div class="fgrp">
                            <label class="flbl">No. Telepon</label>
                            <input type="text" name="phone" value="{{ old('phone', $profile->phone ?? '') }}" class="finp" required>
                        </div>
                        
                        <div class="fgrp fcol-full">
                            <label class="flbl">Situs Web</label>
                            <input type="text" name="website" value="{{ old('website', $profile->website ?? '') }}" class="finp">
                        </div>
                        
                        <div class="fgrp fcol-full">
                            <label class="flbl">Alamat Lengkap</label>
                            <textarea name="address" rows="3" class="finp" required>{{ old('address', $profile->address ?? '') }}</textarea>
                        </div>
                    </div>

                    <div class="fhead mt-4">
                        <div class="fhead-icon">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <div class="fhead-title">Data Kepala Sekolah</div>
                    </div>

                    <div class="fgrid">
                        <div class="fgrp">
                            <label class="flbl">Nama Kepala Sekolah</label>
                            <input type="text" name="principal_name" value="{{ old('principal_name', $profile->principal_name ?? '') }}" class="finp" required>
                        </div>
                        <div class="fgrp">
                            <label class="flbl">NIP Kepala Sekolah</label>
                            <input type="text" name="principal_nip" value="{{ old('principal_nip', $profile->principal_nip ?? '') }}" class="finp">
                        </div>
                    </div>

                    <div class="factions">
                        <button type="submit" class="btn-submit">Simpan Pengaturan</button>
                    </div>
                </form>
                
            </div>
        </div>

    </div>
</x-app-layout>
