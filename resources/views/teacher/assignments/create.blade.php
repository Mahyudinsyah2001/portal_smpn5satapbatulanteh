<x-teacher-layout>
    <div style="margin-bottom:24px;">
        <a href="{{ route('teacher.assignments.index') }}" style="color:#64748b; font-size:14px; font-weight:600; display:flex; align-items:center; gap:6px; margin-bottom:12px;">
            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
            Kembali
        </a>
        <h1 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:24px; font-weight:800; color:#0f172a;">Buat Tugas Baru</h1>
    </div>

    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; box-shadow:0 4px 6px rgba(0,0,0,0.02); max-width:700px; overflow:hidden;">
        <div style="padding:24px 28px; border-bottom:1px solid #f1f5f9; font-weight:700; color:#0f172a;">Detail Penugasan</div>
        <form action="{{ route('teacher.assignments.store') }}" method="POST" enctype="multipart/form-data" style="padding:28px;">
            @csrf
            <div style="display:flex; flex-direction:column; gap:20px;">
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; color:#475569; margin-bottom:8px;">Judul Tugas <span style="color:#ef4444">*</span></label>
                    <input type="text" name="title" value="{{ old('title') }}" required placeholder="Contoh: Latihan Soal Persamaan Linear" style="width:100%; padding:10px 14px; border-radius:8px; border:1px solid #cbd5e1; outline:none; font-family:inherit; font-size:14px; color:#334155;">
                    @error('title')<div style="color:#e11d48; font-size:12px; margin-top:4px;">{{ $message }}</div>@enderror
                </div>
                <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                    <div>
                        <label style="display:block; font-size:13px; font-weight:600; color:#475569; margin-bottom:8px;">Mata Pelajaran <span style="color:#ef4444">*</span></label>
                        <select name="subject_id" required style="width:100%; padding:10px 14px; border-radius:8px; border:1px solid #cbd5e1; outline:none; font-family:inherit; font-size:14px; color:#334155; background:#fff;">
                            <option value="">-- Pilih Mapel --</option>
                            @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}" {{ old('subject_id') == $subject->id ? 'selected' : '' }}>{{ $subject->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label style="display:block; font-size:13px; font-weight:600; color:#475569; margin-bottom:8px;">Kelas <span style="color:#ef4444">*</span></label>
                        <select name="school_class_id" required style="width:100%; padding:10px 14px; border-radius:8px; border:1px solid #cbd5e1; outline:none; font-family:inherit; font-size:14px; color:#334155; background:#fff;">
                            <option value="">-- Pilih Kelas --</option>
                            @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ old('school_class_id') == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; color:#475569; margin-bottom:8px;">Instruksi / Deskripsi Tugas <span style="color:#ef4444">*</span></label>
                    <textarea name="description" rows="4" required placeholder="Jelaskan apa yang harus dilakukan siswa..." style="width:100%; padding:10px 14px; border-radius:8px; border:1px solid #cbd5e1; outline:none; font-family:inherit; font-size:14px; color:#334155; resize:vertical;">{{ old('description') }}</textarea>
                    @error('description')<div style="color:#e11d48; font-size:12px; margin-top:4px;">{{ $message }}</div>@enderror
                </div>
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; color:#475569; margin-bottom:8px;">Batas Waktu Pengumpulan</label>
                    <input type="date" name="due_date" value="{{ old('due_date') }}" min="{{ date('Y-m-d') }}" style="width:100%; padding:10px 14px; border-radius:8px; border:1px solid #cbd5e1; outline:none; font-family:inherit; font-size:14px; color:#334155;">
                </div>
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; color:#475569; margin-bottom:8px;">File Soal <span style="font-weight:400; color:#94a3b8;">(Opsional — PDF, Word, PPT maks. 10MB)</span></label>
                    <div style="border:2px dashed #cbd5e1; border-radius:10px; padding:24px; text-align:center; background:#f8fafc; cursor:pointer;" onclick="document.getElementById('task-file').click()">
                        <div style="color:#94a3b8; margin-bottom:8px;">
                            <svg width="36" height="36" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto;"><path stroke-linecap="round" stroke-linejoin="round" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                        </div>
                        <div style="font-weight:600; color:#475569; font-size:14px;" id="task-file-label">Klik untuk pilih file soal</div>
                        <input type="file" id="task-file" name="file" style="display:none;" accept=".pdf,.doc,.docx,.ppt,.pptx" onchange="document.getElementById('task-file-label').textContent = this.files[0].name">
                    </div>
                </div>
                <div style="display:flex; justify-content:flex-end; gap:12px; padding-top:8px;">
                    <a href="{{ route('teacher.assignments.index') }}" style="background:#fff; border:1px solid #e2e8f0; color:#475569; padding:12px 20px; border-radius:8px; font-weight:600; font-size:14px; text-decoration:none;">Batal</a>
                    <button type="submit" style="background:#10b981; color:#fff; padding:12px 24px; border-radius:8px; font-weight:600; font-size:14px; border:none; cursor:pointer; font-family:inherit;">Buat & Publikasikan Tugas</button>
                </div>
            </div>
        </form>
    </div>
</x-teacher-layout>
