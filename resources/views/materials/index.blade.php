<x-teacher-layout>
    <x-slot name="header">
        <div>
            <h2 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:15px;font-weight:700;color:#0f172a;margin:0;">
                Materi Pelajaran
            </h2>
            <p style="font-size:12px;color:#64748b;margin-top:2px;">
                E-Learning: Daftar materi bahan ajar
            </p>
        </div>
    </x-slot>

    <style>
        @keyframes fadeInUp { from{opacity:0;transform:translateY(16px)} to{opacity:1;transform:translateY(0)} }
        .anim-up { animation: fadeInUp 0.45s ease both; }
        .d1{animation-delay:.06s} .d2{animation-delay:.12s} .d3{animation-delay:.18s}

        .act-bar { display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; }
        
        .btn-add {
            display:inline-flex; align-items:center; gap:8px;
            padding:9px 18px;
            background:linear-gradient(135deg,#14b8a6,#0f766e);
            color:#fff; font-size:13px; font-weight:700;
            border-radius:9px; border:none; text-decoration:none;
            box-shadow:0 4px 14px rgba(20,184,166,0.35); transition:all 0.2s;
        }
        .btn-add:hover { transform:translateY(-2px); box-shadow:0 8px 20px rgba(20,184,166,0.4); }

        .mgrid { display:grid; grid-template-columns:repeat(auto-fill, minmax(280px, 1fr)); gap:20px; }
        
        .mcard {
            background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:20px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.02); transition:transform 0.2s; position:relative;
        }
        .mcard:hover { transform:translateY(-4px); border-color:#5eead4; }
        
        .mc-icon {
            width:40px; height:40px; border-radius:10px; background:#f0fdfa; color:#0d9488;
            display:flex; align-items:center; justify-content:center; margin-bottom:14px;
        }
        
        .mc-title { font-family:'Plus Jakarta Sans',sans-serif; font-size:15px; font-weight:700; color:#0f172a; margin-bottom:6px; line-height:1.3; }
        .mc-desc { font-size:12.5px; color:#64748b; margin-bottom:16px; line-height:1.5; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;}
        
        .mc-meta { display:flex; flex-direction:column; gap:4px; font-size:11.5px; color:#475569; margin-bottom:18px; padding:10px; background:#f8fafc; border-radius:8px;}
        .mc-meta div { display:flex; align-items:center; gap:6px; }
        
        .mc-actions { display:flex; gap:8px; }
        .btn-dl { flex:1; text-align:center; padding:8px; background:#f0fdfa; color:#0f766e; font-size:12px; font-weight:700; border-radius:8px; text-decoration:none; border:1px solid #ccfbf1; transition:0.2s;}
        .btn-dl:hover { background:#ccfbf1; }
        
        .btn-del { width:34px; border:none; background:#fff1f2; color:#e11d48; border-radius:8px; cursor:pointer; display:flex; align-items:center; justify-content:center; }
        .btn-del:hover { background:#ffe4e6; }
        
        .alert-success { background:#f0fdf4; border-left:4px solid #22c55e; padding:12px 16px; border-radius:8px; color:#15803d; font-weight:500; margin-bottom:18px; font-size:13px; }
    </style>

    <div style="display:flex; flex-direction:column; gap:18px;">
        <div class="act-bar anim-up d1">
            <h3 style="font-size:16px; font-weight:700;">Data Materi</h3>
            <a href="{{ route('materials.create') }}" class="btn-add">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Upload Materi
            </a>
        </div>

        @if(session('success'))
        <div class="alert-success anim-up d1">{{ session('success') }}</div>
        @endif

        <div class="mgrid anim-up d2">
            @forelse($materials as $m)
            <div class="mcard">
                <div class="mc-icon">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <div class="mc-title">{{ $m->title }}</div>
                <div class="mc-desc">{{ $m->description ?? 'Tidak ada deskripsi.' }}</div>
                
                <div class="mc-meta">
                    <div>
                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        Oleh: {{ $m->teacher->user->name ?? 'Unknown' }}
                    </div>
                    <div>
                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                        {{ $m->subject->name ?? '-' }} ({{ $m->schoolClass->name ?? '-' }})
                    </div>
                    <div>
                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        Diunggah: {{ $m->created_at->format('d M Y') }}
                    </div>
                </div>

                <div class="mc-actions">
                    <a href="{{ asset('storage/'.$m->file_path) }}" target="_blank" class="btn-dl">Buka / Unduh File</a>
                    <form action="{{ route('materials.destroy', $m) }}" method="POST" onsubmit="return confirm('Hapus materi?');" style="margin:0;">
                        @csrf @method('DELETE')
                        <button class="btn-del" title="Hapus"><svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                    </form>
                </div>
            </div>
            @empty
            <div style="grid-column:1/-1; text-align:center; padding:60px 20px; background:#fff; border:1px dashed #cbd5e1; border-radius:12px;">
                <p style="color:#64748b; font-size:14px;">Belum ada materi pelajaran yang diunggah.</p>
            </div>
            @endforelse
        </div>
        
        <div style="margin-top:10px;">{{ $materials->links() }}</div>
    </div>
</x-teacher-layout>
