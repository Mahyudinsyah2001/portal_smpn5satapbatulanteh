<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:15px;font-weight:700;color:#0f172a;margin:0;">
                {{ isset($schoolClass) ? 'Edit Data Kelas' : 'Tambah Kelas Baru' }}
            </h2>
        </div>
    </x-slot>

    <style>
        @keyframes fadeInUp { from{opacity:0;transform:translateY(16px)} to{opacity:1;transform:translateY(0)} }
        .anim-up { animation: fadeInUp 0.45s ease both; }
        
        .fcard {
            background:#fff; border:1px solid #e2e8f0; border-radius:12px;
            padding:30px; max-width:600px; margin:0 auto;
            box-shadow: 0 4px 14px rgba(0,0,0,0.03);
        }

        .fhead {
            display:flex; align-items:center; gap:10px;
            padding-bottom:12px; margin-bottom:20px;
            border-bottom:1px solid #f1f5f9;
        }
        .fhead-icon {
            width:32px; height:32px; border-radius:8px;
            background:#f5f3ff; color:#7c3aed;
            display:flex; align-items:center; justify-content:center;
        }
        .fhead-title {
            font-family:'Plus Jakarta Sans',sans-serif;
            font-size:15px; font-weight:700; color:#0f172a;
        }

        .fgrid { display:grid; grid-template-columns:1fr; gap:18px; margin-bottom:30px; }
        .fgrp { display:flex; flex-direction:column; gap:6px; }
        .flbl { font-size:12.5px; font-weight:600; color:#334155; }
        .finp {
            width:100%; padding:10px 14px; font-size:13px; color:#1e293b;
            background:#f8fafc; border:1px solid #cbd5e1; border-radius:8px; outline:none; transition:all 0.2s;
        }
        .finp:focus { background:#fff; border-color:#8b5cf6; box-shadow:0 0 0 3px rgba(139,92,246,0.15); }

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
            color:#fff; background:linear-gradient(135deg,#8b5cf6,#6d28d9);
            border:none; border-radius:8px; cursor:pointer; box-shadow:0 4px 12px rgba(124,58,237,0.3);
        }
    </style>

    <div class="anim-up">
        <div class="fcard">
            
            <form action="{{ isset($schoolClass) ? route('school_classes.update', $schoolClass) : route('school_classes.store') }}" method="POST">
                @csrf
                @if(isset($schoolClass)) @method('PUT') @endif
                
                <div class="fhead">
                    <div class="fhead-icon">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    </div>
                    <div class="fhead-title">Informasi Kelas</div>
                </div>
                
                <div class="fgrid">
                    <div class="fgrp">
                        <label class="flbl">Nama Kelas</label>
                        <input type="text" name="name" value="{{ old('name', $schoolClass->name ?? '') }}" class="finp" placeholder="Misal: Kelas 7A" required>
                    </div>
                    <div class="fgrp">
                        <label class="flbl">Tahun Ajaran</label>
                        <select name="academic_year_id" class="finp" required>
                            @foreach($academicYears as $ay)
                                <option value="{{ $ay->id }}" {{ (old('academic_year_id', $schoolClass->academic_year_id ?? '') == $ay->id) ? 'selected' : '' }}>
                                    {{ $ay->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="fgrp">
                        <label class="flbl">Wali Kelas</label>
                        <select name="homeroom_teacher_id" class="finp">
                            <option value="">-- Belum Ditentukan --</option>
                            @foreach($teachers as $teacher)
                                <option value="{{ $teacher->id }}" {{ (old('homeroom_teacher_id', $schoolClass->homeroom_teacher_id ?? '') == $teacher->id) ? 'selected' : '' }}>
                                    {{ $teacher->user->name ?? '-' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="factions">
                    <a href="{{ route('school_classes.index') }}" class="btn-cancel">Batal</a>
                    <button type="submit" class="btn-submit">Simpan Data</button>
                </div>
            </form>
            
        </div>
    </div>
</x-app-layout>
