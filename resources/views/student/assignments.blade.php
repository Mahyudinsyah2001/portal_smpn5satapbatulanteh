<x-student-layout>
    <div style="margin-bottom:24px;">
        <h1 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:22px; font-weight:800; color:#0f172a; margin-bottom:4px;">
            Penugasan
        </h1>
        <p style="color:#64748b; font-size:14px;">Daftar tugas yang harus kamu selesaikan.</p>
    </div>

    <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(280px, 1fr)); gap:20px;">
        @forelse($assignments as $a)
            <div style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:20px; transition:transform 0.2s; box-shadow:0 4px 10px rgba(0,0,0,0.02); border-top:4px solid #f97316;">
                <div style="display:inline-flex; align-items:center; gap:4px; background:#fee2e2; color:#b91c1c; padding:4px 10px; border-radius:20px; font-weight:700; font-size:11px; margin-bottom:12px;">
                    <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Batas: {{ \Carbon\Carbon::parse($a->due_date)->format('d M Y') }}
                </div>
                
                <div style="font-family:'Plus Jakarta Sans',sans-serif; font-size:16px; font-weight:800; color:#0f172a; margin-bottom:6px; line-height:1.3;">
                    {{ $a->title }}
                </div>
                
                <div style="display:flex; flex-direction:column; gap:6px; font-size:11.5px; color:#64748b; margin-bottom:14px;">
                    <div style="display:flex; align-items:center; gap:6px;">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                        <span style="font-weight:600;color:#0f172a;">{{ $a->subject->name ?? '-' }}</span>
                    </div>
                    <div style="display:flex; align-items:center; gap:6px;">
                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        Guru: {{ $a->teacher->user->name ?? 'Unknown' }}
                    </div>
                </div>

                <div style="font-size:13px; color:#475569; margin-bottom:16px; line-height:1.5; background:#fff7ed; padding:10px; border-radius:8px;">
                    {{ $a->description }}
                </div>

                @if($a->file_path)
                <a href="{{ asset('storage/'.$a->file_path) }}" target="_blank" style="display:block; text-align:center; padding:8px; background:#fff; color:#f97316; font-size:12px; font-weight:700; border-radius:8px; text-decoration:none; border:1px solid #fed7aa; transition:0.2s;">
                    Unduh Soal / Lampiran
                </a>
                @else
                <div style="text-align:center; padding:8px; background:#f8fafc; color:#94a3b8; font-size:12px; font-weight:600; border-radius:8px; border:1px solid #e2e8f0;">
                    Tanpa Lampiran
                </div>
                @endif
                
                <a href="{{ route('student.assignments.submit', $a->id) }}" style="display:block; text-align:center; padding:10px; background:linear-gradient(135deg,#3b82f6,#2563eb); color:#fff; font-size:13px; font-weight:700; border-radius:8px; text-decoration:none; margin-top:10px; box-shadow:0 4px 10px rgba(37,99,235,0.2);">
                    Upload Jawaban Tugas
                </a>
            </div>
        @empty
            <div style="grid-column:1/-1; text-align:center; padding:60px 20px; background:#fff; border:1px dashed #cbd5e1; border-radius:12px;">
                <p style="color:#64748b; font-size:14px;">Belum ada tugas untuk saat ini.</p>
            </div>
        @endforelse
    </div>
    
    @if(method_exists($assignments, 'links'))
    <div style="margin-top:20px;">{{ $assignments->links() }}</div>
    @endif
</x-student-layout>
