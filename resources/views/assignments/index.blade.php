<x-teacher-layout>
    <x-slot name="header">
        <div>
            <h2 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:15px;font-weight:700;color:#0f172a;margin:0;">
                Penugasan Siswa
            </h2>
            <p style="font-size:12px;color:#64748b;margin-top:2px;">
                E-Learning: Kelola tugas dan tenggat waktu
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
            background:linear-gradient(135deg,#f97316,#c2410c);
            color:#fff; font-size:13px; font-weight:700;
            border-radius:9px; border:none; text-decoration:none;
            box-shadow:0 4px 14px rgba(249,115,22,0.35); transition:all 0.2s;
        }
        .btn-add:hover { transform:translateY(-2px); box-shadow:0 8px 20px rgba(249,115,22,0.4); }

        .mgrid { display:grid; grid-template-columns:repeat(auto-fill, minmax(280px, 1fr)); gap:20px; }
        
        .mcard {
            background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:20px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.02); transition:transform 0.2s; position:relative;
            border-top: 4px solid #f97316;
        }
        .mcard:hover { transform:translateY(-4px); box-shadow:0 8px 20px rgba(249,115,22,0.1); }
        
        .mc-title { font-family:'Plus Jakarta Sans',sans-serif; font-size:16px; font-weight:800; color:#0f172a; margin-bottom:6px; line-height:1.3; }
        .mc-desc { font-size:13px; color:#475569; margin-bottom:16px; line-height:1.5; display:-webkit-box; -webkit-line-clamp:3; -webkit-box-orient:vertical; overflow:hidden; background:#fff7ed; padding:10px; border-radius:8px;}
        
        .mc-meta { display:flex; flex-direction:column; gap:6px; font-size:11.5px; color:#64748b; margin-bottom:18px; }
        .mc-meta div { display:flex; align-items:center; gap:6px; }
        
        .due-badge { display:inline-flex; align-items:center; gap:4px; background:#fee2e2; color:#b91c1c; padding:4px 10px; border-radius:20px; font-weight:700; font-size:11px; margin-bottom:12px; width:fit-content;}
        
        .mc-actions { display:flex; gap:8px; }
        .btn-dl { flex:1; text-align:center; padding:8px; background:#fff; color:#f97316; font-size:12px; font-weight:700; border-radius:8px; text-decoration:none; border:1px solid #fed7aa; transition:0.2s;}
        .btn-dl:hover { background:#fff7ed; }
        
        .btn-del { width:34px; border:none; background:#f1f5f9; color:#64748b; border-radius:8px; cursor:pointer; display:flex; align-items:center; justify-content:center; }
        .btn-del:hover { background:#e2e8f0; color:#0f172a;}
        
        .alert-success { background:#f0fdf4; border-left:4px solid #22c55e; padding:12px 16px; border-radius:8px; color:#15803d; font-weight:500; margin-bottom:18px; font-size:13px; }
    </style>

    <div style="display:flex; flex-direction:column; gap:18px;">
        <div class="act-bar anim-up d1">
            <h3 style="font-size:16px; font-weight:700;">Daftar Tugas</h3>
            <a href="{{ route('assignments.create') }}" class="btn-add">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Buat Tugas Baru
            </a>
        </div>

        @if(session('success'))
        <div class="alert-success anim-up d1">{{ session('success') }}</div>
        @endif

        <div class="mgrid anim-up d2">
            @forelse($assignments as $a)
            <div class="mcard">
                <div class="due-badge">
                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Batas: {{ \Carbon\Carbon::parse($a->due_date)->format('d M Y') }}
                </div>
                
                <div class="mc-title">{{ $a->title }}</div>
                
                <div class="mc-meta">
                    <div>
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                        <span style="font-weight:600;color:#0f172a;">{{ $a->subject->name ?? '-' }}</span> &nbsp; (Kls: {{ $a->schoolClass->name ?? '-' }})
                    </div>
                    <div>
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        Guru: {{ $a->teacher->user->name ?? 'Unknown' }}
                    </div>
                </div>

                <div class="mc-desc">{{ $a->description }}</div>

                <div class="mc-actions">
                    @if($a->file_path)
                    <a href="{{ asset('storage/'.$a->file_path) }}" target="_blank" class="btn-dl">Unduh Lampiran</a>
                    @else
                    <div class="btn-dl" style="color:#94a3b8;border-color:#e2e8f0;background:#f8fafc;">Tanpa Lampiran</div>
                    @endif
                    
                    <form action="{{ route('assignments.destroy', $a) }}" method="POST" onsubmit="return confirm('Hapus tugas ini?');" style="margin:0;">
                        @csrf @method('DELETE')
                        <button class="btn-del" title="Hapus"><svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg></button>
                    </form>
                </div>
            </div>
            @empty
            <div style="grid-column:1/-1; text-align:center; padding:60px 20px; background:#fff; border:1px dashed #cbd5e1; border-radius:12px;">
                <p style="color:#64748b; font-size:14px;">Belum ada tugas yang dibagikan.</p>
            </div>
            @endforelse
        </div>
        
        <div style="margin-top:10px;">{{ $assignments->links() }}</div>
    </div>
</x-teacher-layout>
