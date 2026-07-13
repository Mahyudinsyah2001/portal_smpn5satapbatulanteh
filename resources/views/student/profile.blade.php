<x-student-layout>
    <div style="background:#fff; border-radius:12px; border:1px solid #e2e8f0; overflow:hidden;">
        <div style="height:120px; background:linear-gradient(135deg, #3b82f6, #2563eb);"></div>
        
        <div style="padding:24px; position:relative; display:flex; flex-direction:column; gap:20px;">
            <div style="margin-top:-64px; display:flex; align-items:flex-end; gap:20px;">
                <div style="width:100px; height:100px; border-radius:16px; background:#fff; border:4px solid #fff; display:flex; align-items:center; justify-content:center; box-shadow:0 4px 12px rgba(0,0,0,0.1); font-family:'Plus Jakarta Sans',sans-serif; font-size:40px; font-weight:800; color:#2563eb;">
                    {{ substr(Auth::user()->name, 0, 1) }}
                </div>
                <div style="padding-bottom:10px;">
                    <h2 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:24px; font-weight:800; color:#0f172a; margin-bottom:4px;">{{ Auth::user()->name }}</h2>
                    <div style="display:flex; align-items:center; gap:8px;">
                        <span style="background:#eff6ff; color:#2563eb; padding:4px 10px; border-radius:20px; font-size:12px; font-weight:700;">Siswa Aktif</span>
                        <span style="color:#64748b; font-size:13px; font-weight:500;">{{ Auth::user()->email }}</span>
                    </div>
                </div>
            </div>

            <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(300px, 1fr)); gap:20px; margin-top:20px;">
                <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:20px;">
                    <h3 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:15px; font-weight:700; color:#0f172a; margin-bottom:16px; display:flex; align-items:center; gap:8px;">
                        <svg width="18" height="18" fill="none" stroke="#2563eb" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        Informasi Pribadi
                    </h3>
                    
                    <div style="display:flex; flex-direction:column; gap:12px;">
                        <div style="display:flex; justify-content:space-between; border-bottom:1px solid #e2e8f0; padding-bottom:8px;">
                            <span style="color:#64748b; font-size:13px;">Nomor Induk Siswa (NIS)</span>
                            <span style="font-weight:600; color:#0f172a; font-size:13px;">{{ $student?->nis ?? '-' }}</span>
                        </div>
                        <div style="display:flex; justify-content:space-between; border-bottom:1px solid #e2e8f0; padding-bottom:8px;">
                            <span style="color:#64748b; font-size:13px;">NISN</span>
                            <span style="font-weight:600; color:#0f172a; font-size:13px;">{{ $student?->nisn ?? '-' }}</span>
                        </div>
                        <div style="display:flex; justify-content:space-between; border-bottom:1px solid #e2e8f0; padding-bottom:8px;">
                            <span style="color:#64748b; font-size:13px;">Jenis Kelamin</span>
                            <span style="font-weight:600; color:#0f172a; font-size:13px;">{{ $student?->gender == 'L' ? 'Laki-laki' : ($student?->gender == 'P' ? 'Perempuan' : '-') }}</span>
                        </div>
                        <div style="display:flex; justify-content:space-between; padding-bottom:4px;">
                            <span style="color:#64748b; font-size:13px;">Tanggal Lahir</span>
                            <span style="font-weight:600; color:#0f172a; font-size:13px;">{{ $student?->birth_date ?? '-' }}</span>
                        </div>
                    </div>
                </div>

                <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; padding:20px;">
                    <h3 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:15px; font-weight:700; color:#0f172a; margin-bottom:16px; display:flex; align-items:center; gap:8px;">
                        <svg width="18" height="18" fill="none" stroke="#2563eb" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        Informasi Akademik
                    </h3>
                    
                    <div style="display:flex; flex-direction:column; gap:12px;">
                        <div style="display:flex; justify-content:space-between; border-bottom:1px solid #e2e8f0; padding-bottom:8px;">
                            <span style="color:#64748b; font-size:13px;">Kelas Saat Ini</span>
                            <span style="font-weight:600; color:#0f172a; font-size:13px;">{{ $student?->schoolClass?->name ?? 'Belum Ada Kelas' }}</span>
                        </div>
                        <div style="display:flex; justify-content:space-between; border-bottom:1px solid #e2e8f0; padding-bottom:8px;">
                            <span style="color:#64748b; font-size:13px;">Tahun Ajaran</span>
                            <span style="font-weight:600; color:#0f172a; font-size:13px;">{{ $student?->schoolClass?->academicYear?->name ?? '-' }}</span>
                        </div>
                        <div style="display:flex; justify-content:space-between; padding-bottom:4px;">
                            <span style="color:#64748b; font-size:13px;">Status</span>
                            <span style="font-weight:600; color:#10b981; font-size:13px;">Aktif</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div style="margin-top:10px;">
                <p style="font-size:12px; color:#94a3b8;">
                    * Jika ada kesalahan pada data diri, silakan hubungi pihak Tata Usaha atau Wali Kelas untuk melakukan perubahan data.
                </p>
            </div>
        </div>
    </div>
</x-student-layout>
