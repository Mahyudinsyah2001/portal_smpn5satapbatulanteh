<x-teacher-layout>
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
        <div>
            <h1 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:24px; font-weight:800; color:#0f172a;">Upload Materi Belajar</h1>
            <p style="color:#64748b; font-size:14px; margin-top:4px;">Kelola materi pelajaran untuk siswa.</p>
        </div>
        <a href="{{ route('teacher.materials.create') }}" style="background:#10b981; color:#fff; font-family:inherit; font-weight:600; font-size:14px; padding:12px 20px; border-radius:8px; display:flex; align-items:center; gap:8px; text-decoration:none;">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
            Upload Materi Baru
        </a>
    </div>

    @if(session('success'))
    <div style="background:#ecfdf5; border:1px solid #a7f3d0; color:#059669; padding:16px; border-radius:12px; margin-bottom:24px; font-size:14px; font-weight:600;">
        {{ session('success') }}
    </div>
    @endif

    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; overflow:hidden; box-shadow:0 4px 6px rgba(0,0,0,0.02);">
        @if($materials->count() > 0)
        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; text-align:left;">
                <thead>
                    <tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0;">
                        <th style="padding:16px 20px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase;">Judul Materi</th>
                        <th style="padding:16px 20px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase;">Mata Pelajaran</th>
                        <th style="padding:16px 20px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase;">Kelas</th>
                        <th style="padding:16px 20px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase;">Tanggal Upload</th>
                        <th style="padding:16px 20px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($materials as $material)
                    <tr style="border-bottom:1px solid #f1f5f9;">
                        <td style="padding:16px 20px;">
                            <div style="font-weight:700; color:#0f172a; font-size:14px; margin-bottom:2px;">{{ $material->title }}</div>
                            @if($material->description)
                            <div style="color:#64748b; font-size:13px;">{{ Str::limit($material->description, 60) }}</div>
                            @endif
                        </td>
                        <td style="padding:16px 20px;">
                            <span style="background:#eff6ff; color:#3b82f6; font-size:12px; font-weight:600; padding:4px 10px; border-radius:20px;">{{ $material->subject->name ?? '-' }}</span>
                        </td>
                        <td style="padding:16px 20px; color:#475569; font-size:14px; font-weight:600;">{{ $material->schoolClass->name ?? '-' }}</td>
                        <td style="padding:16px 20px; color:#64748b; font-size:13px;">{{ $material->created_at->format('d M Y') }}</td>
                        <td style="padding:16px 20px;">
                            <div style="display:flex; align-items:center; gap:8px;">
                                @if($material->file_path)
                                <a href="{{ Storage::url($material->file_path) }}" target="_blank" style="background:#f8fafc; border:1px solid #e2e8f0; color:#334155; padding:6px 12px; border-radius:6px; font-size:13px; font-weight:600; display:flex; align-items:center; gap:6px; text-decoration:none;">
                                    <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                    Unduh
                                </a>
                                @endif
                                <form action="{{ route('teacher.materials.destroy', $material) }}" method="POST" onsubmit="return confirm('Hapus materi ini?')">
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
            {{ $materials->links() }}
        </div>
        @else
        <div style="text-align:center; padding:60px 20px;">
            <div style="color:#cbd5e1; margin-bottom:16px;">
                <svg width="64" height="64" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
            </div>
            <h3 style="font-size:18px; font-weight:700; color:#0f172a; margin-bottom:8px;">Belum Ada Materi</h3>
            <p style="color:#64748b; font-size:14px; margin-bottom:20px;">Klik tombol "Upload Materi Baru" untuk mulai mengunggah materi.</p>
            <a href="{{ route('teacher.materials.create') }}" style="background:#10b981; color:#fff; padding:12px 24px; border-radius:8px; font-weight:600; font-size:14px; text-decoration:none;">Upload Materi Pertama</a>
        </div>
        @endif
    </div>
</x-teacher-layout>
