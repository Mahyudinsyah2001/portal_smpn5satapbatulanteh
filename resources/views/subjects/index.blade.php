<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:15px;font-weight:700;color:#0f172a;margin:0;">
                Mata Pelajaran
            </h2>
            <p style="font-size:12px;color:#64748b;margin-top:2px;">
                Direktori mata pelajaran akademik dan non-akademik
            </p>
        </div>
    </x-slot>

    <style>
        @keyframes fadeInUp   { from{opacity:0;transform:translateY(16px)} to{opacity:1;transform:translateY(0)} }
        @keyframes rowSlide   { from{opacity:0;transform:translateX(-8px)}  to{opacity:1;transform:translateX(0)} }

        .anim-up { animation: fadeInUp 0.45s ease both; }
        .d1{animation-delay:.06s} .d2{animation-delay:.12s} .d3{animation-delay:.18s}

        /* Page wrapper */
        .pg { display:flex; flex-direction:column; gap:18px; }

        /* Top action bar */
        .act-bar {
            display:flex; align-items:center; justify-content:space-between; gap:12px;
            flex-wrap:wrap;
        }

        /* Stat mini cards */
        .stat-row { display:flex; gap:12px; flex-wrap:wrap; }
        .smc {
            display:flex; align-items:center; gap:10px;
            padding:12px 18px;
            border-radius:10px; border:1px solid;
            min-width:140px; background:#fff;
        }
        .smc-icon { width:36px;height:36px;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0; }
        .smc-val  { font-family:'Plus Jakarta Sans',sans-serif;font-size:20px;font-weight:800;line-height:1; }
        .smc-lbl  { font-size:11px;font-weight:500;margin-top:2px; }

        .smc.blue { border-color:#bfdbfe; }
        .smc.blue .smc-icon { background:#eff6ff; color:#2563eb; }
        .smc.blue .smc-val  { color:#2563eb; }
        .smc.blue .smc-lbl  { color:#1e3a8a; }

        /* Buttons */
        .btn-add {
            display:inline-flex; align-items:center; gap:8px;
            padding:9px 18px;
            background:linear-gradient(135deg,#3b82f6,#1d4ed8);
            color:#fff; font-size:13px; font-weight:700;
            border-radius:9px; border:none; cursor:pointer;
            text-decoration:none;
            box-shadow:0 4px 14px rgba(59,130,246,0.4);
            transition:all 0.2s;
        }
        .btn-add:hover { transform:translateY(-2px); box-shadow:0 8px 20px rgba(59,130,246,0.5); }

        /* Alert */
        .alert-success {
            display:flex; align-items:center; gap:10px;
            padding:12px 16px;
            background:#f0fdf4; border:1px solid #bbf7d0;
            border-left:4px solid #22c55e;
            border-radius:8px; color:#15803d;
            font-size:13px; font-weight:500;
        }

        /* Table card */
        .tcard {
            background:#fff; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden;
        }

        .tcard-head {
            display:flex; align-items:center; justify-content:space-between;
            padding:16px 20px; border-bottom:1px solid #f1f5f9; background:#fafbfc;
        }

        .tcard-title {
            font-family:'Plus Jakarta Sans',sans-serif;
            font-size:14px; font-weight:700; color:#0f172a;
            display:flex; align-items:center; gap:8px;
        }
        .tcard-title .accent {
            width:4px; height:18px; border-radius:2px;
            background:linear-gradient(180deg,#3b82f6,#1d4ed8);
        }

        .tcount {
            font-size:12px; font-weight:600; padding:3px 10px;
            background:#eff6ff; color:#2563eb; border:1px solid #bfdbfe; border-radius:20px;
        }

        /* Table */
        .dtable { width:100%; border-collapse:collapse; }
        .dtable thead tr { background:#f8fafc; }
        .dtable th {
            padding:11px 16px; font-size:11px; font-weight:700; color:#64748b;
            text-transform:uppercase; letter-spacing:.6px; text-align:left; border-bottom:1px solid #e2e8f0;
            white-space:nowrap;
        }
        .dtable tbody tr {
            border-bottom:1px solid #f1f5f9; transition:background 0.15s;
            animation: rowSlide 0.4s ease both;
        }
        .dtable tbody tr:last-child { border-bottom:none; }
        .dtable tbody tr:hover { background:#fafbfc; }
        .dtable td { padding:13px 16px; font-size:13px; color:#334155; vertical-align:middle; }

        /* Action buttons */
        .btn-edit {
            display:inline-flex; align-items:center; gap:5px;
            padding:6px 12px; background:#eff6ff; color:#2563eb;
            border:1px solid #bfdbfe; border-radius:7px; font-size:12px; font-weight:600;
            text-decoration:none; transition:all 0.18s;
        }
        .btn-edit:hover { background:#dbeafe; border-color:#93c5fd; }

        .btn-del {
            display:inline-flex; align-items:center; gap:5px;
            padding:6px 12px; background:#fff1f2; color:#dc2626;
            border:1px solid #fecdd3; border-radius:7px; font-size:12px; font-weight:600; cursor:pointer;
            transition:all 0.18s;
        }
        .btn-del:hover { background:#fee2e2; border-color:#fca5a5; }

        /* Empty state */
        .empty-state { padding:60px 20px; text-align:center; }
        .empty-icon {
            width:60px; height:60px; border-radius:14px;
            background:#eff6ff; color:#2563eb;
            display:flex; align-items:center; justify-content:center;
            margin:0 auto 16px;
        }
        .empty-state h4 { font-family:'Plus Jakarta Sans',sans-serif; font-size:15px; font-weight:700; color:#0f172a; margin-bottom:6px; }
        .empty-state p  { font-size:13px; color:#64748b; }

        .pag-wrap { padding:14px 20px; border-top:1px solid #f1f5f9; }
        @media(max-width:768px){ .act-bar{ flex-direction:column; align-items:flex-start; } }
    </style>

    <div class="pg">

        <!-- Stats + Action buttons -->
        <div class="act-bar anim-up d1">
            <div class="stat-row">
                <div class="smc blue">
                    <div class="smc-icon">
                        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                    </div>
                    <div>
                        <div class="smc-val">{{ $subjects->total() }}</div>
                        <div class="smc-lbl">Total Pelajaran</div>
                    </div>
                </div>
            </div>

            <a href="{{ route('subjects.create') }}" class="btn-add">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                Tambah Mata Pelajaran
            </a>
        </div>

        @if(session('success'))
        <div class="alert-success anim-up d2">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('success') }}
        </div>
        @endif

        <div class="tcard anim-up d3">
            <div class="tcard-head">
                <div class="tcard-title">
                    <span class="accent"></span>
                    Daftar Mata Pelajaran
                </div>
                <span class="tcount">{{ $subjects->total() }} Data</span>
            </div>

            <div style="overflow-x:auto;">
                <table class="dtable">
                    <thead>
                        <tr>
                            <th style="width:40px;">#</th>
                            <th>Kode Pelajaran</th>
                            <th>Nama Mata Pelajaran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($subjects as $i => $subj)
                        <tr style="animation-delay:{{ 0.05 + $i * 0.05 }}s;">
                            <td style="color:#94a3b8;font-size:12px;font-weight:600;">
                                {{ $subjects->firstItem() + $i }}
                            </td>
                            <td>
                                <span style="font-size:12px;font-weight:600;color:#64748b;background:#f1f5f9;padding:3px 8px;border-radius:4px;border:1px solid #e2e8f0;">
                                    {{ $subj->code ?? 'N/A' }}
                                </span>
                            </td>
                            <td>
                                <div style="font-weight:700;color:#0f172a;font-size:14px;">{{ $subj->name }}</div>
                            </td>
                            <td>
                                <div style="display:flex;gap:6px;align-items:center;">
                                    <a href="{{ route('subjects.edit', $subj) }}" class="btn-edit">
                                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                        Edit
                                    </a>
                                    <form action="{{ route('subjects.destroy', $subj) }}" method="POST" onsubmit="return confirm('Hapus pelajaran {{ $subj->name }}?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-del">
                                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4">
                                <div class="empty-state">
                                    <div class="empty-icon">
                                        <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>
                                    </div>
                                    <h4>Belum Ada Data Mata Pelajaran</h4>
                                    <p>Silakan buat pelajaran baru melalui tombol di atas.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pag-wrap">{{ $subjects->links() }}</div>
        </div>

    </div>
</x-app-layout>
