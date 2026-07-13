<x-student-layout>
    <div style="margin-bottom:24px;">
        <h1 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:22px; font-weight:800; color:#0f172a; margin-bottom:4px;">
            Materi Pelajaran
        </h1>
        <p style="color:#64748b; font-size:14px;">Kumpulan materi yang dibagikan oleh guru untuk kelasmu.</p>
    </div>

    <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(280px, 1fr)); gap:20px;">
        @forelse($materials as $m)
            <div style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:20px; transition:transform 0.2s; box-shadow:0 4px 10px rgba(0,0,0,0.02);">
                <div style="width:40px; height:40px; border-radius:10px; background:#f0fdfa; color:#0d9488; display:flex; align-items:center; justify-content:center; margin-bottom:14px;">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                </div>
                <div style="font-family:'Plus Jakarta Sans',sans-serif; font-size:15px; font-weight:700; color:#0f172a; margin-bottom:6px; line-height:1.3;">
                    {{ $m->title }}
                </div>
                <div style="font-size:12.5px; color:#64748b; margin-bottom:16px; line-height:1.5; display:-webkit-box; -webkit-line-clamp:2; -webkit-box-orient:vertical; overflow:hidden;">
                    {{ $m->description ?? 'Tidak ada deskripsi.' }}
                </div>
                
                <div style="display:flex; flex-direction:column; gap:4px; font-size:11.5px; color:#475569; margin-bottom:18px; padding:10px; background:#f8fafc; border-radius:8px;">
                    <div style="display:flex; align-items:center; gap:6px;">
                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        Guru: {{ $m->teacher->user->name ?? 'Unknown' }}
                    </div>
                    <div style="display:flex; align-items:center; gap:6px;">
                        <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                        Mapel: {{ $m->subject->name ?? '-' }}
                    </div>
                </div>

                <a href="{{ asset('storage/'.$m->file_path) }}" target="_blank" style="display:block; text-align:center; padding:8px; background:#f0fdfa; color:#0f766e; font-size:12px; font-weight:700; border-radius:8px; text-decoration:none; border:1px solid #ccfbf1; transition:0.2s;">
                    Buka / Unduh Dokumen
                </a>
            </div>
        @empty
            <div style="grid-column:1/-1; text-align:center; padding:60px 20px; background:#fff; border:1px dashed #cbd5e1; border-radius:12px;">
                <p style="color:#64748b; font-size:14px;">Belum ada materi pelajaran untuk kelasmu.</p>
            </div>
        @endforelse
    </div>
    
    @if(method_exists($materials, 'links'))
    <div style="margin-top:20px;">{{ $materials->links() }}</div>
    @endif
</x-student-layout>
