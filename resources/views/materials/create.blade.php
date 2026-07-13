<x-teacher-layout>
    <x-slot name="header">
        <div>
            <h2 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:15px;font-weight:700;color:#0f172a;margin:0;">
                Upload Materi Pelajaran
            </h2>
        </div>
    </x-slot>

    <style>
        @keyframes fadeInUp { from{opacity:0;transform:translateY(16px)} to{opacity:1;transform:translateY(0)} }
        .anim-up { animation: fadeInUp 0.45s ease both; }
        
        .fcard {
            background:#fff; border:1px solid #e2e8f0; border-radius:12px;
            padding:30px; max-width:650px; margin:0 auto;
            box-shadow: 0 4px 14px rgba(0,0,0,0.03);
            border-top: 4px solid #14b8a6;
        }

        .fhead { margin-bottom:24px; border-bottom:1px solid #f1f5f9; padding-bottom:14px;}
        .fhead-title { font-family:'Plus Jakarta Sans',sans-serif; font-size:16px; font-weight:800; color:#0f172a; }
        .fhead-desc { font-size:12.5px; color:#64748b; margin-top:4px; }

        .fgrid { display:grid; grid-template-columns:1fr 1fr; gap:18px; margin-bottom:20px; }
        .fgrid.full { grid-template-columns:1fr; }
        
        .fgrp { display:flex; flex-direction:column; gap:6px; }
        .flbl { font-size:12.5px; font-weight:600; color:#334155; }
        .finp, .fsel, .ftxt {
            width:100%; padding:10px 14px; font-size:13px; color:#1e293b;
            background:#f8fafc; border:1px solid #cbd5e1; border-radius:8px; outline:none; transition:all 0.2s;
            font-family:inherit;
        }
        .finp:focus, .fsel:focus, .ftxt:focus { background:#fff; border-color:#14b8a6; box-shadow:0 0 0 3px rgba(20,184,166,0.15); }
        .ftxt { resize:vertical; min-height:80px; }

        .f-upload {
            border:2px dashed #cbd5e1; border-radius:10px; padding:30px 20px; text-align:center;
            background:#f8fafc; transition:all 0.2s; cursor:pointer; position:relative;
            display:flex; flex-direction:column; align-items:center; gap:10px;
        }
        .f-upload:hover { border-color:#14b8a6; background:#f0fdfa; }
        .f-upload input[type="file"] {
            position:absolute; inset:0; opacity:0; cursor:pointer; width:100%; height:100%;
        }
        .f-upload svg { color:#0d9488; }
        .f-upload .t1 { font-weight:700; color:#0f172a; font-size:14px; }
        .f-upload .t2 { font-size:12px; color:#64748b; }

        .factions {
            display:flex; justify-content:flex-end; gap:12px;
            margin-top:10px; padding-top:20px; border-top:1px solid #f1f5f9;
        }
        .btn-cancel {
            padding:10px 20px; font-size:13px; font-weight:600;
            color:#475569; background:#f1f5f9; border:none; border-radius:8px; cursor:pointer; text-decoration:none;
        }
        .btn-cancel:hover { background:#e2e8f0; color:#1e293b; }
        .btn-submit {
            padding:10px 24px; font-size:13px; font-weight:700;
            color:#fff; background:linear-gradient(135deg,#14b8a6,#0f766e);
            border:none; border-radius:8px; cursor:pointer; box-shadow:0 4px 12px rgba(20,184,166,0.3);
        }
        
        .error-msg { font-size:11.5px; color:#ef4444; margin-top:4px; font-weight:500; }
    </style>

    <div class="anim-up">
        <div class="fcard">
            
            <form action="{{ route('materials.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div class="fhead">
                    <div class="fhead-title">Form Unggah Materi</div>
                    <div class="fhead-desc">Silakan isi detail materi dan unggah dokumen (PDF, Word, PPT, dll). Maks 10MB.</div>
                    
                    @if($errors->any())
                        <div style="background:#fef2f2; border-left:3px solid #ef4444; padding:10px; margin-top:14px; border-radius:6px;">
                            @foreach($errors->all() as $e)
                                <div class="error-msg" style="margin:0;">• {{ $e }}</div>
                            @endforeach
                        </div>
                    @endif
                </div>
                
                <div class="fgrid full">
                    <div class="fgrp">
                        <label class="flbl">Judul Materi *</label>
                        <input type="text" name="title" value="{{ old('title') }}" class="finp" placeholder="Misal: Bab 1 - Bilangan Bulat" required>
                    </div>
                </div>

                <div class="fgrid">
                    <div class="fgrp">
                        <label class="flbl">Mata Pelajaran *</label>
                        <select name="subject_id" class="fsel" required>
                            <option value="">-- Pilih Mata Pelajaran --</option>
                            @foreach($subjects as $s)
                                <option value="{{ $s->id }}" {{ old('subject_id') == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="fgrp">
                        <label class="flbl">Ditujukan Untuk Kelas *</label>
                        <select name="school_class_id" class="fsel" required>
                            <option value="">-- Pilih Kelas --</option>
                            @foreach($classes as $c)
                                <option value="{{ $c->id }}" {{ old('school_class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="fgrid full">
                    <div class="fgrp">
                        <label class="flbl">Deskripsi / Catatan Tambahan</label>
                        <textarea name="description" class="ftxt" placeholder="Tambahkan deskripsi atau ringkasan singkat di sini...">{{ old('description') }}</textarea>
                    </div>
                </div>

                @role('Admin')
                <div class="fgrid full">
                    <div class="fgrp">
                        <label class="flbl">Diunggah Atas Nama Guru (Khusus Admin)</label>
                        <select name="teacher_id" class="fsel">
                            <option value="">-- Pilih Guru --</option>
                            @foreach($teachers as $t)
                                <option value="{{ $t->id }}" {{ old('teacher_id') == $t->id ? 'selected' : '' }}>{{ $t->user->name ?? 'Unknown' }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                @endrole

                <div class="fgrid full">
                    <div class="fgrp">
                        <label class="flbl">File Dokumen Materi *</label>
                        <div class="f-upload">
                            <svg width="32" height="32" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                            <div class="t1" id="file-name">Pilih atau Tarik File ke Sini</div>
                            <div class="t2">Maksimal 10MB (PDF, DOCX, PPTX)</div>
                            <input type="file" name="file" id="file-input" required onchange="document.getElementById('file-name').innerText = this.files[0] ? this.files[0].name : 'Pilih atau Tarik File ke Sini';">
                        </div>
                    </div>
                </div>

                <div class="factions">
                    <a href="{{ route('materials.index') }}" class="btn-cancel">Batal</a>
                    <button type="submit" class="btn-submit">Unggah Materi</button>
                </div>
            </form>
            
        </div>
    </div>
</x-teacher-layout>
