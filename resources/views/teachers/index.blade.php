<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:15px;font-weight:700;color:#0f172a;margin:0;">
                Data Tenaga Pendidik
            </h2>
            <p style="font-size:12px;color:#64748b;margin-top:2px;">
                Manajemen data guru dan tenaga kependidikan
            </p>
        </div>
    </x-slot>

    <style>
        @keyframes fadeInUp   { from{opacity:0;transform:translateY(16px)} to{opacity:1;transform:translateY(0)} }
        @keyframes fadeInLeft { from{opacity:0;transform:translateX(-14px)} to{opacity:1;transform:translateX(0)} }
        @keyframes rowSlide   { from{opacity:0;transform:translateX(-8px)}  to{opacity:1;transform:translateX(0)} }

        .anim-up   { animation: fadeInUp 0.45s ease both; }
        .anim-left { animation: fadeInLeft 0.45s ease both; }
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
            min-width:140px;
        }
        .smc-icon { width:36px;height:36px;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0; }
        .smc-val  { font-family:'Plus Jakarta Sans',sans-serif;font-size:20px;font-weight:800;line-height:1; }
        .smc-lbl  { font-size:11px;font-weight:500;margin-top:2px; }

        .smc.yellow { background:#fffbeb; border-color:#fde68a; }
        .smc.yellow .smc-icon { background:#fef3c7; color:#d97706; }
        .smc.yellow .smc-val  { color:#d97706; }
        .smc.yellow .smc-lbl  { color:#92400e; }

        .smc.blue { background:#eff6ff; border-color:#bfdbfe; }
        .smc.blue .smc-icon { background:#dbeafe; color:#1d4ed8; }
        .smc.blue .smc-val  { color:#1d4ed8; }
        .smc.blue .smc-lbl  { color:#1e3a8a; }

        /* Buttons */
        .btn-add {
            display:inline-flex; align-items:center; gap:8px;
            padding:9px 18px;
            background:linear-gradient(135deg,#f59e0b,#d97706);
            color:#fff; font-size:13px; font-weight:700;
            border-radius:9px; border:none; cursor:pointer;
            text-decoration:none;
            box-shadow:0 4px 14px rgba(245,158,11,0.4);
            transition:all 0.2s;
        }
        .btn-add:hover { transform:translateY(-2px); box-shadow:0 8px 20px rgba(245,158,11,0.5); }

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
            background:#fff;
            border:1px solid #e2e8f0;
            border-radius:12px;
            overflow:hidden;
        }

        .tcard-head {
            display:flex; align-items:center; justify-content:space-between;
            padding:16px 20px;
            border-bottom:1px solid #f1f5f9;
            background:#fafbfc;
        }

        .tcard-title {
            font-family:'Plus Jakarta Sans',sans-serif;
            font-size:14px; font-weight:700; color:#0f172a;
            display:flex; align-items:center; gap:8px;
        }

        .tcard-title .accent {
            width:4px; height:18px; border-radius:2px;
            background:linear-gradient(180deg,#f59e0b,#d97706);
        }

        .tcount {
            font-size:12px; font-weight:600;
            padding:3px 10px;
            background:#fffbeb; color:#d97706;
            border:1px solid #fde68a; border-radius:20px;
        }

        /* Table */
        .dtable { width:100%; border-collapse:collapse; }
        .dtable thead tr { background:#f8fafc; }
        .dtable th {
            padding:11px 16px;
            font-size:11px; font-weight:700; color:#64748b;
            text-transform:uppercase; letter-spacing:.6px;
            text-align:left; border-bottom:1px solid #e2e8f0;
            white-space:nowrap;
        }
        .dtable tbody tr {
            border-bottom:1px solid #f1f5f9;
            transition:background 0.15s;
            animation: rowSlide 0.4s ease both;
        }
        .dtable tbody tr:last-child { border-bottom:none; }
        .dtable tbody tr:hover { background:#fafbfc; }
        .dtable td { padding:13px 16px; font-size:13px; color:#334155; vertical-align:middle; }

        /* Avatar */
        .av {
            width:36px; height:36px; border-radius:9px;
            background:linear-gradient(135deg,#f59e0b,#d97706);
            display:flex; align-items:center; justify-content:center;
            font-size:14px; font-weight:800; color:#fff; flex-shrink:0;
        }

        /* Badge */
        .badge {
            display:inline-block; font-size:11.5px; font-weight:600;
            padding:3px 10px; border-radius:20px;
        }
        .badge-yellow { background:#fffbeb; color:#d97706; border:1px solid #fde68a; }
        .badge-blue   { background:#eff6ff; color:#1d4ed8; border:1px solid #bfdbfe; }

        /* Action buttons */
        .btn-edit {
            display:inline-flex; align-items:center; gap:5px;
            padding:6px 12px;
            background:#eff6ff; color:#1d4ed8;
            border:1px solid #bfdbfe; border-radius:7px;
            font-size:12px; font-weight:600;
            text-decoration:none; transition:all 0.18s;
        }
        .btn-edit:hover { background:#dbeafe; border-color:#93c5fd; }

        .btn-del {
            display:inline-flex; align-items:center; gap:5px;
            padding:6px 12px;
            background:#fff1f2; color:#dc2626;
            border:1px solid #fecdd3; border-radius:7px;
            font-size:12px; font-weight:600; cursor:pointer;
            transition:all 0.18s;
        }
        .btn-del:hover { background:#fee2e2; border-color:#fca5a5; }

        /* Empty state */
        .empty-state {
            padding:60px 20px; text-align:center;
        }
        .empty-icon {
            width:60px; height:60px; border-radius:14px;
            background:#fffbeb; color:#d97706;
            display:flex; align-items:center; justify-content:center;
            margin:0 auto 16px;
        }
        .empty-state h4 { font-family:'Plus Jakarta Sans',sans-serif; font-size:15px; font-weight:700; color:#0f172a; margin-bottom:6px; }
        .empty-state p  { font-size:13px; color:#64748b; }

        /* Pagination wrapper */
        .pag-wrap { padding:14px 20px; border-top:1px solid #f1f5f9; }

        /* Responsive */
        @media(max-width:768px){ .stat-row{ flex-direction:column; } }
    </style>

    <div class="pg">

        <!-- Stats + Add button -->
        <div class="act-bar anim-up d1">
            <div class="stat-row">
                <div class="smc yellow">
                    <div class="smc-icon">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                        </svg>
                    </div>
                    <div>
                        <div class="smc-val">{{ $teachers->total() }}</div>
                        <div class="smc-lbl">Total Guru</div>
                    </div>
                </div>
                <div class="smc blue">
                    <div class="smc-icon">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                    </div>
                    <div>
                        <div class="smc-val">{{ $teachers->currentPage() }}</div>
                        <div class="smc-lbl">Halaman</div>
                    </div>
                </div>
            </div>

            <a href="{{ route('teachers.create') }}" class="btn-add">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
                Tambah Guru Baru
            </a>
        </div>

        <!-- Success Alert -->
        @if(session('success'))
        <div class="alert-success anim-up d2">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="flex-shrink:0;">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            {{ session('success') }}
        </div>
        @endif

        <!-- Table Card -->
        <div class="tcard anim-up d3">
            <div class="tcard-head">
                <div class="tcard-title">
                    <span class="accent"></span>
                    Daftar Tenaga Pendidik
                </div>
                <span class="tcount">{{ $teachers->total() }} Guru</span>
            </div>

            <div style="overflow-x:auto;">
                <table class="dtable">
                    <thead>
                        <tr>
                            <th style="width:40px;">#</th>
                            <th>Nama &amp; Email</th>
                            <th>NIP / NUPTK</th>
                            <th>Spesialisasi</th>
                            <th>No. HP</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($teachers as $i => $teacher)
                        <tr style="animation-delay:{{ 0.05 + $i * 0.05 }}s;">
                            <td style="color:#94a3b8;font-size:12px;font-weight:600;">
                                {{ $teachers->firstItem() + $i }}
                            </td>
                            <td>
                                <div style="display:flex;align-items:center;gap:10px;">
                                    <div class="av">{{ substr($teacher->user->name ?? 'G', 0, 1) }}</div>
                                    <div>
                                        <div style="font-weight:700;color:#0f172a;font-size:13.5px;">{{ $teacher->user->name ?? '-' }}</div>
                                        <div style="font-size:12px;color:#64748b;margin-top:1px;">{{ $teacher->user->email ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div style="font-size:13px;font-weight:600;color:#334155;">{{ $teacher->nip ?? '—' }}</div>
                                <div style="font-size:11.5px;color:#94a3b8;margin-top:2px;">{{ $teacher->nuptk ? 'NUPTK: '.$teacher->nuptk : 'NUPTK: —' }}</div>
                            </td>
                            <td>
                                @if($teacher->subject_specialty)
                                    <span class="badge badge-yellow">{{ $teacher->subject_specialty }}</span>
                                @else
                                    <span style="color:#94a3b8;font-size:12px;">—</span>
                                @endif
                            </td>
                            <td style="color:#475569;font-size:13px;">{{ $teacher->phone ?? '—' }}</td>
                            <td>
                                <div style="display:flex;gap:6px;align-items:center;">
                                    <a href="{{ route('teachers.edit', $teacher) }}" class="btn-edit">
                                        <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                        Edit
                                    </a>
                                    <form action="{{ route('teachers.destroy', $teacher) }}" method="POST"
                                          onsubmit="return confirm('Hapus data guru {{ $teacher->user->name ?? '' }}?');">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-del">
                                            <svg width="13" height="13" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <div class="empty-icon">
                                        <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                        </svg>
                                    </div>
                                    <h4>Belum Ada Data Guru</h4>
                                    <p>Mulai tambahkan data tenaga pendidik menggunakan tombol di atas.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pag-wrap">{{ $teachers->links() }}</div>
        </div>

    </div>
</x-app-layout>
