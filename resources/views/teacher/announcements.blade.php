<x-teacher-layout>
    <div style="margin-bottom:24px;">
        <h1 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:24px; font-weight:800; color:#0f172a;">Pengumuman Kelas</h1>
        <p style="color:#64748b; font-size:14px; margin-top:4px;">Buat dan kelola pengumuman untuk siswa.</p>
    </div>

    @if(session('success'))
    <div style="background:#ecfdf5; border:1px solid #a7f3d0; color:#059669; padding:16px; border-radius:12px; margin-bottom:24px; font-size:14px; font-weight:600;">{{ session('success') }}</div>
    @endif

    <!-- Form Buat Pengumuman -->
    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; box-shadow:0 4px 6px rgba(0,0,0,0.02); margin-bottom:24px; overflow:hidden;">
        <div style="padding:20px 24px; border-bottom:1px solid #f1f5f9; font-weight:700; color:#0f172a;">Buat Pengumuman Baru</div>
        <form action="{{ route('teacher.announcements.store') }}" method="POST" style="padding:24px;">
            @csrf
            <div style="display:flex; flex-direction:column; gap:16px;">
                <div style="display:grid; grid-template-columns:1fr 2fr; gap:16px;">
                    <div>
                        <label style="display:block; font-size:13px; font-weight:600; color:#475569; margin-bottom:8px;">Tujuan Kelas</label>
                        <select name="school_class_id" required style="width:100%; padding:10px 14px; border-radius:8px; border:1px solid #cbd5e1; outline:none; font-family:inherit; font-size:14px; color:#334155; background:#fff;">
                            <option value="">-- Pilih Kelas --</option>
                            @foreach($classes as $class)
                            <option value="{{ $class->id }}">{{ $class->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label style="display:block; font-size:13px; font-weight:600; color:#475569; margin-bottom:8px;">Judul Pengumuman</label>
                        <input type="text" name="title" placeholder="Judul pengumuman..." required style="width:100%; padding:10px 14px; border-radius:8px; border:1px solid #cbd5e1; outline:none; font-family:inherit; font-size:14px; color:#334155;">
                    </div>
                </div>
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; color:#475569; margin-bottom:8px;">Isi Pengumuman</label>
                    <textarea name="content" rows="3" required placeholder="Tulis isi pengumuman di sini..." style="width:100%; padding:10px 14px; border-radius:8px; border:1px solid #cbd5e1; outline:none; font-family:inherit; font-size:14px; color:#334155; resize:vertical;"></textarea>
                </div>
                <div style="display:flex; justify-content:flex-end;">
                    <button type="submit" style="background:#10b981; color:#fff; font-family:inherit; font-weight:600; font-size:14px; padding:12px 24px; border-radius:8px; border:none; cursor:pointer; display:flex; align-items:center; gap:8px;">
                        <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                        Publikasikan
                    </button>
                </div>
            </div>
        </form>
    </div>

    <!-- Daftar Pengumuman -->
    <div>
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
            <h2 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:18px; font-weight:700; color:#0f172a;">Pengumuman Saya</h2>
            <form method="GET">
                <select name="class_id" onchange="this.form.submit()" style="padding:8px 14px; border-radius:8px; border:1px solid #cbd5e1; outline:none; font-family:inherit; font-size:13px; color:#334155; background:#fff;">
                    <option value="">Semua Kelas</option>
                    @foreach($classes as $class)
                    <option value="{{ $class->id }}" {{ $selectedClass == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                    @endforeach
                </select>
            </form>
        </div>

        @if(count($announcements) > 0)
        <div style="display:flex; flex-direction:column; gap:12px;">
            @foreach($announcements as $ann)
            <div style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:20px 24px; box-shadow:0 2px 4px rgba(0,0,0,0.01);">
                <div style="display:flex; justify-content:space-between; align-items:flex-start;">
                    <div style="flex:1;">
                        <div style="display:flex; align-items:center; gap:10px; margin-bottom:6px;">
                            <span style="background:#eff6ff; color:#3b82f6; font-size:12px; font-weight:600; padding:3px 10px; border-radius:20px;">Kelas {{ $ann->schoolClass->name ?? '-' }}</span>
                            <span style="color:#94a3b8; font-size:12px;">{{ $ann->created_at->diffForHumans() }}</span>
                        </div>
                        <h3 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:16px; font-weight:700; color:#0f172a; margin-bottom:6px;">{{ $ann->title }}</h3>
                        <p style="color:#64748b; font-size:14px; line-height:1.6;">{{ $ann->content }}</p>
                    </div>
                    <form action="{{ route('teacher.announcements.destroy', $ann) }}" method="POST" onsubmit="return confirm('Hapus pengumuman?')" style="margin-left:16px;">
                        @csrf @method('DELETE')
                        <button type="submit" style="background:#fff1f2; border:none; color:#e11d48; padding:6px 10px; border-radius:6px; cursor:pointer; font-size:12px; font-weight:600; font-family:inherit;">Hapus</button>
                    </form>
                </div>
            </div>
            @endforeach
        </div>
        @else
        <div style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; padding:40px; text-align:center; color:#64748b; font-size:14px;">
            Belum ada pengumuman yang dibuat.
        </div>
        @endif
    </div>
</x-teacher-layout>
