<x-teacher-layout>
    <div style="margin-bottom:24px;">
        <h1 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:24px; font-weight:800; color:#0f172a;">Koreksi Tugas Siswa</h1>
        <p style="color:#64748b; font-size:14px; margin-top:4px;">Periksa dan beri nilai tugas yang telah dikumpulkan siswa.</p>
    </div>

    @if(session('success'))
    <div style="background:#ecfdf5; border:1px solid #a7f3d0; color:#059669; padding:16px; border-radius:12px; margin-bottom:24px; font-size:14px; font-weight:600;">{{ session('success') }}</div>
    @endif

    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; overflow:hidden; box-shadow:0 4px 6px rgba(0,0,0,0.02);">
        @if($submissions->count() > 0)
        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; text-align:left;">
                <thead>
                    <tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0;">
                        <th style="padding:16px 20px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase;">Siswa</th>
                        <th style="padding:16px 20px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase;">Judul Tugas</th>
                        <th style="padding:16px 20px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase;">Dikumpulkan</th>
                        <th style="padding:16px 20px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase;">File</th>
                        <th style="padding:16px 20px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase; text-align:center;">Nilai</th>
                        <th style="padding:16px 20px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($submissions as $submission)
                    <tr style="border-bottom:1px solid #f1f5f9;" id="row-{{ $submission->id }}">
                        <td style="padding:16px 20px;">
                            <div style="font-weight:700; color:#0f172a; font-size:14px;">{{ $submission->student->user->name ?? '-' }}</div>
                            <div style="color:#64748b; font-size:12px;">{{ $submission->assignment->schoolClass->name ?? '' }}</div>
                        </td>
                        <td style="padding:16px 20px;">
                            <div style="font-weight:600; color:#334155; font-size:14px;">{{ $submission->assignment->title ?? '-' }}</div>
                            <div style="color:#64748b; font-size:12px;">{{ $submission->assignment->subject->name ?? '' }}</div>
                        </td>
                        <td style="padding:16px 20px; color:#64748b; font-size:13px;">{{ $submission->created_at->format('d M Y, H:i') }}</td>
                        <td style="padding:16px 20px;">
                            @if($submission->file_path)
                            <a href="{{ Storage::url($submission->file_path) }}" target="_blank" style="background:#eff6ff; color:#3b82f6; padding:5px 12px; border-radius:20px; font-size:12px; font-weight:600; text-decoration:none; display:inline-flex; align-items:center; gap:4px;">
                                <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/></svg>
                                Unduh
                            </a>
                            @else
                            <span style="color:#94a3b8; font-size:13px;">—</span>
                            @endif
                        </td>
                        <td style="padding:16px 20px; text-align:center;">
                            @if($submission->grade !== null)
                                <span style="background: {{ $submission->grade >= 75 ? '#ecfdf5' : '#fff7ed' }}; color: {{ $submission->grade >= 75 ? '#059669' : '#ea580c' }}; font-size:16px; font-weight:800; padding:4px 14px; border-radius:20px; font-family:'Plus Jakarta Sans',sans-serif;">
                                    {{ $submission->grade }}
                                </span>
                            @else
                                <span style="background:#f1f5f9; color:#94a3b8; font-size:12px; font-weight:600; padding:4px 12px; border-radius:20px;">Belum dinilai</span>
                            @endif
                        </td>
                        <td style="padding:16px 20px;">
                            <button onclick="toggleGradeForm({{ $submission->id }})" style="background:#f8fafc; border:1px solid #e2e8f0; color:#334155; padding:6px 14px; border-radius:6px; font-size:13px; font-weight:600; cursor:pointer; font-family:inherit;">
                                {{ $submission->grade !== null ? 'Edit Nilai' : 'Beri Nilai' }}
                            </button>
                        </td>
                    </tr>
                    <tr id="form-{{ $submission->id }}" style="display:none; background:#f8fafc;">
                        <td colspan="6" style="padding:16px 20px;">
                            <form action="{{ route('teacher.submissions.grade', $submission) }}" method="POST" style="display:flex; gap:12px; align-items:flex-start; flex-wrap:wrap;">
                                @csrf
                                <div>
                                    <label style="display:block; font-size:12px; font-weight:600; color:#475569; margin-bottom:4px;">Nilai (0-100)</label>
                                    <input type="number" name="grade" min="0" max="100" step="0.1" value="{{ $submission->grade }}" required style="width:100px; padding:8px 10px; border-radius:6px; border:1px solid #cbd5e1; outline:none; font-family:inherit; font-size:14px; text-align:center; font-weight:700;">
                                </div>
                                <div style="flex:1; min-width:200px;">
                                    <label style="display:block; font-size:12px; font-weight:600; color:#475569; margin-bottom:4px;">Catatan/Feedback (Opsional)</label>
                                    <input type="text" name="feedback" value="{{ $submission->feedback ?? '' }}" placeholder="Catatan untuk siswa..." style="width:100%; padding:8px 12px; border-radius:6px; border:1px solid #cbd5e1; outline:none; font-family:inherit; font-size:14px;">
                                </div>
                                <div style="margin-top:22px;">
                                    <button type="submit" style="background:#10b981; color:#fff; padding:9px 18px; border-radius:6px; font-size:13px; font-weight:600; border:none; cursor:pointer; font-family:inherit;">Simpan</button>
                                    <button type="button" onclick="toggleGradeForm({{ $submission->id }})" style="background:#fff; border:1px solid #e2e8f0; color:#475569; padding:9px 14px; border-radius:6px; font-size:13px; font-weight:600; cursor:pointer; font-family:inherit; margin-left:6px;">Batal</button>
                                </div>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div style="padding:16px 20px; border-top:1px solid #f1f5f9;">
            {{ $submissions->links() }}
        </div>
        @else
        <div style="text-align:center; padding:60px 20px;">
            <div style="color:#cbd5e1; margin-bottom:16px;">
                <svg width="64" height="64" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto;"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/></svg>
            </div>
            <h3 style="font-size:18px; font-weight:700; color:#0f172a; margin-bottom:8px;">Belum Ada Pengumpulan</h3>
            <p style="color:#64748b; font-size:14px;">Siswa belum mengumpulkan tugas apapun.</p>
        </div>
        @endif
    </div>

    <script>
        function toggleGradeForm(id) {
            const el = document.getElementById('form-' + id);
            el.style.display = el.style.display === 'none' ? 'table-row' : 'none';
        }
    </script>
</x-teacher-layout>
