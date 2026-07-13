<x-student-layout>
    <div style="display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:24px;">
        <div>
            <h1 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:24px; font-weight:800; color:#0f172a; margin-bottom:4px;">
                Halo, {{ explode(' ', $student->user->name ?? Auth::user()->name)[0] }}! 👋
            </h1>
            <p style="color:#64748b; font-size:14px;">Semangat belajar hari ini! Berikut adalah ringkasan aktivitas kelasmu.</p>
        </div>
        
        @if($student && $student->schoolClass)
        <div style="background:#eff6ff; color:#2563eb; padding:6px 14px; border-radius:20px; font-weight:700; font-size:13px; border:1px solid #bfdbfe;">
            Kelas {{ $student->schoolClass->name }}
        </div>
        @else
        <div style="background:#fef2f2; color:#ef4444; padding:6px 14px; border-radius:20px; font-weight:700; font-size:13px; border:1px solid #fecaca;">
            Belum Ada Kelas
        </div>
        @endif
    </div>

    <!-- Quick Stats -->
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(240px, 1fr)); gap:20px; margin-bottom:30px;">
        <div style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:20px; display:flex; align-items:center; gap:16px; box-shadow:0 4px 10px rgba(0,0,0,0.02);">
            <div style="width:50px; height:50px; border-radius:12px; background:#f0fdfa; color:#0d9488; display:flex; align-items:center; justify-content:center;">
                <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            </div>
            <div>
                <div style="font-family:'Plus Jakarta Sans',sans-serif; font-size:24px; font-weight:800; color:#0f172a; line-height:1;">{{ $materialsCount }}</div>
                <div style="font-size:13px; color:#64748b; margin-top:4px;">Materi Tersedia</div>
            </div>
        </div>
        
        <div style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:20px; display:flex; align-items:center; gap:16px; box-shadow:0 4px 10px rgba(0,0,0,0.02);">
            <div style="width:50px; height:50px; border-radius:12px; background:#fff7ed; color:#ea580c; display:flex; align-items:center; justify-content:center;">
                <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
            </div>
            <div>
                <div style="font-family:'Plus Jakarta Sans',sans-serif; font-size:24px; font-weight:800; color:#0f172a; line-height:1;">{{ $assignmentsCount }}</div>
                <div style="font-size:13px; color:#64748b; margin-top:4px;">Tugas Diberikan</div>
            </div>
        </div>
    </div>

    <!-- Recent Assignments -->
    <div>
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px;">
            <h3 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:17px; font-weight:700; color:#0f172a;">Tugas Terbaru</h3>
            <a href="{{ route('student.assignments') }}" style="color:#2563eb; font-size:13px; font-weight:600;">Lihat Semua &rarr;</a>
        </div>
        
        <div style="display:grid; grid-template-columns:repeat(auto-fill, minmax(300px, 1fr)); gap:20px;">
            @forelse($recentAssignments as $a)
                <div style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:20px; border-left:4px solid #f97316;">
                    <div style="display:inline-block; background:#fee2e2; color:#b91c1c; padding:4px 8px; border-radius:4px; font-weight:700; font-size:10px; margin-bottom:10px;">
                        Batas Waktu: {{ \Carbon\Carbon::parse($a->due_date)->format('d M Y') }}
                    </div>
                    <div style="font-family:'Plus Jakarta Sans',sans-serif; font-size:15px; font-weight:700; color:#0f172a; margin-bottom:6px;">
                        {{ $a->title }}
                    </div>
                    <div style="font-size:12.5px; color:#64748b; margin-bottom:14px;">
                        {{ $a->subject->name ?? '-' }} • Oleh: {{ $a->teacher->user->name ?? '-' }}
                    </div>
                    @if($a->file_path)
                    <a href="{{ asset('storage/'.$a->file_path) }}" target="_blank" style="display:inline-block; background:#fff7ed; color:#ea580c; padding:8px 16px; border-radius:8px; font-size:12px; font-weight:700; text-align:center; border:1px solid #fed7aa;">
                        Buka / Unduh Soal
                    </a>
                    @endif
                </div>
            @empty
                <div style="grid-column:1/-1; background:#fff; border:1px dashed #cbd5e1; border-radius:12px; padding:40px; text-align:center;">
                    <p style="color:#64748b; font-size:14px;">Hore! Belum ada tugas baru untukmu.</p>
                </div>
            @endforelse
        </div>
    </div>
</x-student-layout>
