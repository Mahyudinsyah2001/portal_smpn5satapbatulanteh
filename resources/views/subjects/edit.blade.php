<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:15px;font-weight:700;color:#0f172a;margin:0;">
                {{ isset($subject) ? 'Edit Mata Pelajaran' : 'Tambah Mata Pelajaran' }}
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
            background:#eff6ff; color:#2563eb;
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
        .finp:focus { background:#fff; border-color:#3b82f6; box-shadow:0 0 0 3px rgba(59,130,246,0.15); }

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
            color:#fff; background:linear-gradient(135deg,#3b82f6,#1d4ed8);
            border:none; border-radius:8px; cursor:pointer; box-shadow:0 4px 12px rgba(59,130,246,0.3);
        }
    </style>

    <div class="anim-up">
        <div class="fcard">
            
            <form action="{{ isset($subject) ? route('subjects.update', $subject) : route('subjects.store') }}" method="POST">
                @csrf
                @if(isset($subject)) @method('PUT') @endif
                
                <div class="fhead">
                    <div class="fhead-icon">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                    <div class="fhead-title">Informasi Mata Pelajaran</div>
                </div>
                
                <div class="fgrid">
                    <div class="fgrp">
                        <label class="flbl">Kode Pelajaran (Opsional)</label>
                        <input type="text" name="code" value="{{ old('code', $subject->code ?? '') }}" class="finp" placeholder="Misal: MAT-01">
                    </div>
                    <div class="fgrp">
                        <label class="flbl">Nama Mata Pelajaran</label>
                        <input type="text" name="name" value="{{ old('name', $subject->name ?? '') }}" class="finp" placeholder="Misal: Matematika" required>
                    </div>
                </div>

                <div class="factions">
                    <a href="{{ route('subjects.index') }}" class="btn-cancel">Batal</a>
                    <button type="submit" class="btn-submit">Simpan Data</button>
                </div>
            </form>
            
        </div>
    </div>
</x-app-layout>
