<x-teacher-layout>
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <div>
            <h1 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:24px; font-weight:800; color:#0f172a;">Upload Tugas Siswa</h1>
            <p style="color:#64748b; font-size:14px; margin-top:4px;">Kelola penugasan untuk siswa.</p>
        </div>
        <a href="{{ route('teacher.assignments.create') }}" style="background:#10b981; color:#fff; font-family:inherit; font-weight:600; font-size:14px; padding:12px 20px; border-radius:8px; display:flex; align-items:center; gap:8px; text-decoration:none;">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Buat Tugas Baru
        </a>
    </div>

    @if(session('success'))
    <div style="background:#ecfdf5; border:1px solid #a7f3d0; color:#059669; padding:16px; border-radius:12px; margin-bottom:24px; font-size:14px; font-weight:600;">
        {{ session('success') }}
    </div>
    @endif

    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; overflow:hidden; box-shadow:0 4px 6px rgba(0,0,0,0.02);">
        @if($assignments->count() > 0)
        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; text-align:left;">
                <thead>
                    <tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0;">
                        <th style="padding:16px 20px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase;">Judul Tugas</th>
                        <th style="padding:16px 20px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase;">Kelas</th>
                        <th style="padding:16px 20px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase;">Batas Waktu</th>
                        <th style="padding:16px 20px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase;">Pengumpulan</th>
                        <th style="padding:16px 20px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($assignments as $assignment)
                    @php
                        $isDue = $assignment->due_date && \Carbon\Carbon::parse($assignment->due_date)->isPast();
                        $submissionCount = $assignment->submissions()->count();
                    @endphp
                    <tr style="border-bottom:1px solid #f1f5f9;">
                        <td style="padding:16px 20px;">
                            <div style="font-weight:700; color:#0f172a; font-size:14px; margin-bottom:2px;">{{ $assignment->title }}</div>
                            <div style="color:#64748b; font-size:12px;">{{ $assignment->subject->name ?? '-' }}</div>
                        </td>
                        <td style="padding:16px 20px; color:#475569; font-size:14px; font-weight:600;">{{ $assignment->schoolClass->name ?? '-' }}</td>
                        <td style="padding:16px 20px;">
                            @if($assignment->due_date)
                                <span style="background: {{ $isDue ? '#fff1f2' : '#f0fdf4' }}; color: {{ $isDue ? '#e11d48' : '#16a34a' }}; font-size:12px; font-weight:600; padding:4px 10px; border-radius:20px;">
                                    {{ \Carbon\Carbon::parse($assignment->due_date)->format('d M Y') }}
                                    {{ $isDue ? '(Lewat)' : '' }}
                                </span>
                            @else
                                <span style="color:#94a3b8; font-size:13px;">Tidak ada batas</span>
                            @endif
                        </td>
                        <td style="padding:16px 20px;">
                            <span style="background:#eff6ff; color:#3b82f6; font-size:13px; font-weight:700; padding:4px 12px; border-radius:20px;">{{ $submissionCount }} siswa</span>
                        </td>
                        <td style="padding:16px 20px;">
                            <div style="display:flex; gap:8px;">
                                @if($assignment->file_path)
                                <a href="{{ Storage::url($assignment->file_path) }}" target="_blank" style="background:#f8fafc; border:1px solid #e2e8f0; color:#334155; padding:6px 12px; border-radius:6px; font-size:13px; font-weight:600; text-decoration:none; display:flex; align-items:center; gap:4px;">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    File
                                </a>
                                @endif
                                <form action="{{ route('teacher.assignments.destroy', $assignment) }}" method="POST" onsubmit="return confirm('Hapus tugas ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" style="background:#fff1f2; border:1px solid #fecdd3; color:#e11d48; padding:6px 12px; border-radius:6px; font-size:13px; font-weight:600; cursor:pointer; font-family:inherit;">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="padding:16px 20px; border-top:1px solid #f1f5f9;">
            {{ $assignments->links() }}
        </div>
        @else
        <div style="text-align:center; padding:60px 20px;">
            <div style="color:#cbd5e1; margin-bottom:16px;">
                <svg width="64" height="64" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto;"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/></svg>
            </div>
            <h3 style="font-size:18px; font-weight:700; color:#0f172a; margin-bottom:8px;">Belum Ada Tugas</h3>
            <p style="color:#64748b; font-size:14px; margin-bottom:20px;">Klik tombol "Buat Tugas Baru" untuk membuat penugasan pertama.</p>
            <a href="{{ route('teacher.assignments.create') }}" style="background:#10b981; color:#fff; padding:12px 24px; border-radius:8px; font-weight:600; font-size:14px; text-decoration:none;">Buat Tugas Pertama</a>
        </div>
        @endif
    </div>
</x-teacher-layout>
