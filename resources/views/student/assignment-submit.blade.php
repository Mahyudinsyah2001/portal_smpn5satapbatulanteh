<x-student-layout>
    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:30px; max-width:600px; margin:0 auto; box-shadow:0 4px 14px rgba(0,0,0,0.03); border-top:4px solid #3b82f6;">

        <h2 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:20px; font-weight:800; color:#0f172a; margin-bottom:4px;">
            Kumpulkan Jawaban Tugas
        </h2>
        <p style="color:#64748b; font-size:13px; margin-bottom:20px; border-bottom:1px solid #f1f5f9; padding-bottom:14px;">
            Silakan unggah dokumen jawaban Anda. Pastikan format file sesuai yang diminta oleh guru.
        </p>

        @if(session('success'))
        <div style="background:#f0fdf4; border:1px solid #bbf7d0; color:#15803d; padding:12px 16px; border-radius:8px; margin-bottom:20px; font-size:14px; font-weight:600;">
            ✓ {{ session('success') }}
        </div>
        @endif

        @if($errors->any())
        <div style="background:#fef2f2; border:1px solid #fecaca; color:#dc2626; padding:12px 16px; border-radius:8px; margin-bottom:20px; font-size:14px;">
            @foreach($errors->all() as $error) <div>• {{ $error }}</div> @endforeach
        </div>
        @endif

        <div style="margin-bottom:24px; padding:14px; background:#eff6ff; border-radius:8px; border:1px solid #bfdbfe;">
            <div style="font-size:11px; font-weight:700; color:#2563eb; text-transform:uppercase;">Mengumpulkan Untuk:</div>
            <div style="font-family:'Plus Jakarta Sans',sans-serif; font-size:15px; font-weight:700; color:#1e3a8a; margin-top:4px;">
                {{ $assignment->title }}
            </div>
            <div style="font-size:12px; color:#475569; margin-top:4px;">
                Mapel: {{ $assignment->subject->name ?? '-' }} &nbsp;|&nbsp; Batas: {{ \Carbon\Carbon::parse($assignment->due_date)->format('d M Y') }}
            </div>
        </div>

        {{-- Jika sudah mengumpulkan sebelumnya, tampilkan info --}}
        @if(isset($submission) && $submission)
        <div style="background:#fff7ed; border:1px solid #fed7aa; border-radius:8px; padding:14px; margin-bottom:20px;">
            <div style="font-size:12px; font-weight:700; color:#ea580c; margin-bottom:4px;">⚠ Sudah Ada Pengumpulan Sebelumnya</div>
            <div style="font-size:13px; color:#475569;">
                Dikumpulkan pada: {{ \Carbon\Carbon::parse($submission->submitted_at)->format('d M Y, H:i') }}.
                Jika Anda mengumpulkan lagi, file lama akan ditimpa.
            </div>
            @if($submission->grade !== null)
            <div style="margin-top:8px; font-weight:700; color:#16a34a;">Nilai: {{ $submission->grade }} / 100</div>
            @if($submission->feedback)
            <div style="font-size:12px; color:#475569; margin-top:4px;">Feedback Guru: {{ $submission->feedback }}</div>
            @endif
            @endif
        </div>
        @endif

        <form action="{{ route('student.assignments.store_submission', $assignment->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div style="margin-bottom:16px;">
                <label style="display:block; font-size:13px; font-weight:600; color:#334155; margin-bottom:6px;">
                    Upload File Jawaban *
                </label>
                <input type="file" name="file" required style="width:100%; padding:10px; background:#f8fafc; border:1px solid #cbd5e1; border-radius:8px; font-family:inherit; font-size:13px;">
                <p style="font-size:11px; color:#94a3b8; margin-top:4px;">Maks. 20MB. Format: PDF, DOC, DOCX, JPG, PNG, dll.</p>
            </div>

            <div style="margin-bottom:24px;">
                <label style="display:block; font-size:13px; font-weight:600; color:#334155; margin-bottom:6px;">Catatan Tambahan (Opsional)</label>
                <textarea name="notes" placeholder="Tambahkan catatan untuk guru jika perlu..." style="width:100%; padding:12px; background:#f8fafc; border:1px solid #cbd5e1; border-radius:8px; min-height:80px; font-family:inherit; resize:vertical; font-size:13px;">{{ old('notes', $submission->notes ?? '') }}</textarea>
            </div>

            <div style="display:flex; justify-content:flex-end; gap:12px;">
                <a href="{{ route('student.assignments') }}" style="padding:10px 20px; font-size:13px; font-weight:600; color:#475569; background:#f1f5f9; border-radius:8px; text-decoration:none;">Batal</a>
                <button type="submit" style="padding:10px 24px; font-size:13px; font-weight:700; color:#fff; background:linear-gradient(135deg,#3b82f6,#2563eb); border:none; border-radius:8px; cursor:pointer; box-shadow:0 4px 12px rgba(37,99,235,0.3);">
                    Kirim Jawaban
                </button>
            </div>
        </form>
    </div>
</x-student-layout>
