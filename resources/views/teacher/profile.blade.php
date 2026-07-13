<x-teacher-layout>
    <div class="mb-8">
        <h1 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:24px; font-weight:800; color:#0f172a;">Profil Guru</h1>
        <p style="color:#64748b; font-size:14px; margin-top:4px;">Kelola informasi pribadi dan data kepegawaian Anda.</p>
    </div>

    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; box-shadow:0 4px 6px rgba(0,0,0,0.02); max-width:800px;">
        <div style="padding:30px; border-bottom:1px solid #f1f5f9; display:flex; align-items:center; gap:20px;">
            <div style="width:80px; height:80px; border-radius:50%; background:#ecfdf5; color:#059669; font-size:32px; font-weight:800; display:flex; align-items:center; justify-content:center; font-family:'Plus Jakarta Sans',sans-serif; border:2px solid #a7f3d0;">
                {{ substr($user->name, 0, 1) }}
            </div>
            <div>
                <h2 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:20px; font-weight:800; color:#0f172a;">{{ $user->name }}</h2>
                <div style="color:#64748b; font-size:14px; margin-top:4px;">Guru • {{ $teacher->nip != '-' ? 'NIP. ' . $teacher->nip : 'Belum ada NIP' }}</div>
            </div>
        </div>
        
        <form action="{{ route('profile.update') }}" method="POST" style="padding:30px;">
            @csrf
            @method('PATCH')
            
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:24px; margin-bottom:30px;">
                <!-- Informasi Akun -->
                <div style="grid-column: span 2;">
                    <h3 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:16px; font-weight:700; color:#0f172a; margin-bottom:16px;">Informasi Akun</h3>
                    
                    <div style="margin-bottom:16px;">
                        <label style="display:block; font-size:13px; font-weight:600; color:#475569; margin-bottom:8px;">Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" style="width:100%; padding:10px 14px; border-radius:8px; border:1px solid #cbd5e1; outline:none; font-family:inherit; font-size:14px; color:#334155; transition:0.2s;" onfocus="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 3px rgba(59,130,246,0.1)';" onblur="this.style.borderColor='#cbd5e1'; this.style.boxShadow='none';">
                        @error('name')<div style="color:#e11d48; font-size:12px; margin-top:4px;">{{ $message }}</div>@enderror
                    </div>
                    
                    <div style="margin-bottom:16px;">
                        <label style="display:block; font-size:13px; font-weight:600; color:#475569; margin-bottom:8px;">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" style="width:100%; padding:10px 14px; border-radius:8px; border:1px solid #cbd5e1; outline:none; font-family:inherit; font-size:14px; color:#334155; transition:0.2s;" onfocus="this.style.borderColor='#3b82f6'; this.style.boxShadow='0 0 0 3px rgba(59,130,246,0.1)';" onblur="this.style.borderColor='#cbd5e1'; this.style.boxShadow='none';">
                        @error('email')<div style="color:#e11d48; font-size:12px; margin-top:4px;">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div style="grid-column: span 2; height:1px; background:#f1f5f9; margin:8px 0;"></div>

                <!-- Informasi Kepegawaian (Read-only for now or can be edited if needed) -->
                <div style="grid-column: span 2;">
                    <h3 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:16px; font-weight:700; color:#0f172a; margin-bottom:16px;">Data Kepegawaian (SMPN 5 SATAP BATULANTEH)</h3>
                    <p style="font-size:13px; color:#64748b; margin-bottom:16px;">Silakan hubungi Admin Sekolah jika terdapat kesalahan data kepegawaian Anda.</p>
                </div>

                <div>
                    <label style="display:block; font-size:13px; font-weight:600; color:#475569; margin-bottom:8px;">NIP</label>
                    <input type="text" value="{{ $teacher->nip }}" readonly style="width:100%; padding:10px 14px; border-radius:8px; border:1px solid #e2e8f0; background:#f8fafc; outline:none; font-family:inherit; font-size:14px; color:#64748b; cursor:not-allowed;">
                </div>
                
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; color:#475569; margin-bottom:8px;">NUPTK</label>
                    <input type="text" value="{{ $teacher->nuptk }}" readonly style="width:100%; padding:10px 14px; border-radius:8px; border:1px solid #e2e8f0; background:#f8fafc; outline:none; font-family:inherit; font-size:14px; color:#64748b; cursor:not-allowed;">
                </div>

                <div>
                    <label style="display:block; font-size:13px; font-weight:600; color:#475569; margin-bottom:8px;">Nomor Telepon</label>
                    <input type="text" value="{{ $teacher->phone }}" readonly style="width:100%; padding:10px 14px; border-radius:8px; border:1px solid #e2e8f0; background:#f8fafc; outline:none; font-family:inherit; font-size:14px; color:#64748b; cursor:not-allowed;">
                </div>

                <div>
                    <label style="display:block; font-size:13px; font-weight:600; color:#475569; margin-bottom:8px;">Jenis Kelamin</label>
                    <input type="text" value="{{ $teacher->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}" readonly style="width:100%; padding:10px 14px; border-radius:8px; border:1px solid #e2e8f0; background:#f8fafc; outline:none; font-family:inherit; font-size:14px; color:#64748b; cursor:not-allowed;">
                </div>

                <div style="grid-column: span 2;">
                    <label style="display:block; font-size:13px; font-weight:600; color:#475569; margin-bottom:8px;">Mata Pelajaran Diampu (Spesialisasi)</label>
                    <input type="text" value="{{ $teacher->subject_specialty ?? '-' }}" readonly style="width:100%; padding:10px 14px; border-radius:8px; border:1px solid #e2e8f0; background:#f8fafc; outline:none; font-family:inherit; font-size:14px; color:#64748b; cursor:not-allowed;">
                </div>
            </div>

            <div style="display:flex; justify-content:flex-end;">
                <button type="submit" style="background:#10b981; color:#fff; font-family:inherit; font-weight:600; font-size:14px; padding:12px 24px; border-radius:8px; border:none; cursor:pointer; transition:0.2s; box-shadow:0 4px 6px rgba(16,185,129,0.2);" onmouseover="this.style.background='#059669'; this.style.transform='translateY(-1px)';" onmouseout="this.style.background='#10b981'; this.style.transform='none';">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</x-teacher-layout>
