<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 style="font-family:'Plus Jakarta Sans',sans-serif;font-size:15px;font-weight:700;color:#0f172a;margin:0;">
                Validasi PPDB
            </h2>
            <p style="font-size:12px;color:#64748b;margin-top:2px;">
                Verifikasi pendaftaran calon siswa baru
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

        /* Stat mini cards */
        .stat-row { display:flex; gap:12px; flex-wrap:wrap; margin-bottom:10px; }
        .smc {
            display:flex; align-items:center; gap:10px;
            padding:12px 18px;
            border-radius:10px; border:1px solid;
            min-width:140px; background:#fff;
        }
        .smc-icon { width:36px;height:36px;border-radius:8px;display:flex;align-items:center;justify-content:center;flex-shrink:0; }
        .smc-val  { font-family:'Plus Jakarta Sans',sans-serif;font-size:20px;font-weight:800;line-height:1; }
        .smc-lbl  { font-size:11px;font-weight:500;margin-top:2px; }

        .smc.green { border-color:#bbf7d0; }
        .smc.green .smc-icon { background:#dcfce7; color:#16a34a; }
        .smc.green .smc-val  { color:#16a34a; }
        .smc.green .smc-lbl  { color:#14532d; }

        .smc.amber { border-color:#fde68a; }
        .smc.amber .smc-icon { background:#fffbeb; color:#d97706; }
        .smc.amber .smc-val  { color:#d97706; }
        .smc.amber .smc-lbl  { color:#92400e; }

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
            background:linear-gradient(180deg,#22c55e,#16a34a);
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

        /* Badge / Pills */
        .badge {
            display:inline-block; font-size:11px; font-weight:700;
            padding:3px 10px; border-radius:20px; text-transform:uppercase;
            letter-spacing:0.5px;
        }
        .badge-pending { background:#fffbeb; color:#d97706; border:1px solid #fde68a; }
        .badge-approved { background:#f0fdf4; color:#16a34a; border:1px solid #bbf7d0; }
        .badge-rejected { background:#fef2f2; color:#ef4444; border:1px solid #fecaca; }

        /* Action buttons */
        .btn-act {
            display:inline-flex; align-items:center; gap:5px;
            padding:6px 12px; border-radius:7px;
            font-size:12px; font-weight:600; cursor:pointer;
            transition:all 0.18s; border:none;
        }
        .btn-act.approve { background:#dcfce7; color:#16a34a; border:1px solid #bbf7d0; }
        .btn-act.approve:hover { background:#bbf7d0; color:#15803d; }
        
        .btn-act.reject { background:#fee2e2; color:#dc2626; border:1px solid #fecaca; }
        .btn-act.reject:hover { background:#fecaca; color:#b91c1c; }

        /* Empty state */
        .empty-state { padding:60px 20px; text-align:center; }
        .empty-icon {
            width:60px; height:60px; border-radius:14px;
            background:#f0fdf4; color:#16a34a;
            display:flex; align-items:center; justify-content:center;
            margin:0 auto 16px;
        }
        .empty-state h4 { font-family:'Plus Jakarta Sans',sans-serif; font-size:15px; font-weight:700; color:#0f172a; margin-bottom:6px; }
        .empty-state p  { font-size:13px; color:#64748b; }

        .pag-wrap { padding:14px 20px; border-top:1px solid #f1f5f9; }
    </style>

    <div class="pg">

        <!-- Stats -->
        <div class="stat-row anim-up d1">
            <div class="smc green">
                <div class="smc-icon">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <div class="smc-val">{{ $registrations->where('status', 'approved')->count() }}</div>
                    <div class="smc-lbl">Diterima</div>
                </div>
            </div>
            <div class="smc amber">
                <div class="smc-icon">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <div>
                    <div class="smc-val">{{ $registrations->where('status', 'pending')->count() }}</div>
                    <div class="smc-lbl">Menunggu Validasi</div>
                </div>
            </div>
        </div>

        <!-- Alert -->
        @if(session('success'))
        <div class="alert-success anim-up d2">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="flex-shrink:0;"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            {{ session('success') }}
        </div>
        @endif

        <!-- Table Card -->
        <div class="tcard anim-up d3">
            <div class="tcard-head">
                <div class="tcard-title">
                    <span class="accent"></span>
                    Daftar Pendaftar PPDB
                </div>
            </div>

            <div style="overflow-x:auto;">
                <table class="dtable">
                    <thead>
                        <tr>
                            <th>No. Daftar &amp; Tanggal</th>
                            <th>Nama Lengkap &amp; NISN</th>
                            <th>Detail Lahir &amp; L/P</th>
                            <th>Kontak Wali</th>
                            <th>Dokumen</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($registrations as $i => $reg)
                        <tr style="animation-delay:{{ 0.05 + $i * 0.05 }}s;">
                            <td>
                                <div style="font-weight:700;color:#0f172a;">{{ $reg->registration_number }}</div>
                                <div style="font-size:11.5px;color:#94a3b8;margin-top:2px;">{{ $reg->created_at->format('d M Y') }}</div>
                            </td>
                            <td>
                                <div style="font-weight:700;color:#1d4ed8;font-size:13.5px;">{{ $reg->full_name }}</div>
                                <div style="font-size:12px;color:#64748b;margin-top:1px;">NISN: {{ $reg->nisn ?? '-' }}</div>
                            </td>
                            <td>
                                <div style="color:#334155;font-size:12.5px;">{{ $reg->place_of_birth }}, {{ \Carbon\Carbon::parse($reg->date_of_birth)->format('d/m/Y') }}</div>
                                <div style="font-size:11.5px;color:#94a3b8;margin-top:2px;">Gender: {{ $reg->gender == 'L' ? 'Laki-Laki' : 'Perempuan' }}</div>
                            </td>
                            <td>
                                <div style="font-size:12.5px;color:#334155;font-weight:600;">{{ $reg->parent_name }}</div>
                                <div style="font-size:11.5px;color:#64748b;margin-top:2px;">{{ $reg->parent_phone }}</div>
                            </td>
                            <td>
                                <div style="display:flex; flex-direction:column; gap:4px; font-size:11px;">
                                    @if($reg->ijazah_file) <a href="{{ Storage::url($reg->ijazah_file) }}" target="_blank" style="color:#2563eb;text-decoration:underline;">📄 Ijazah/SKL</a> @else <span style="color:#94a3b8;">- Ijazah (X)</span> @endif
                                    @if($reg->kk_file) <a href="{{ Storage::url($reg->kk_file) }}" target="_blank" style="color:#2563eb;text-decoration:underline;">📄 KK</a> @else <span style="color:#94a3b8;">- KK (X)</span> @endif
                                    @if($reg->akta_file) <a href="{{ Storage::url($reg->akta_file) }}" target="_blank" style="color:#2563eb;text-decoration:underline;">📄 Akta</a> @else <span style="color:#94a3b8;">- Akta (X)</span> @endif
                                </div>
                            </td>
                            <td>
                                @if($reg->status == 'pending')
                                    <span class="badge badge-pending">Menunggu</span>
                                @elseif($reg->status == 'approved')
                                    <span class="badge badge-approved">Diterima</span>
                                @else
                                    <span class="badge badge-rejected">Ditolak</span>
                                @endif
                            </td>
                            <td>
                                @if($reg->status == 'pending')
                                    <div style="display:flex;gap:6px;align-items:center;">
                                        <form action="{{ route('admin.ppdb.update', $reg) }}" method="POST">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" class="btn-act approve" title="Setujui Pendaftaran">
                                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                                Terima
                                            </button>
                                        </form>
                                        <form action="{{ route('admin.ppdb.update', $reg) }}" method="POST" onsubmit="return confirm('Tolak pendaftaran ini?');">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" class="btn-act reject" title="Tolak Pendaftaran">
                                                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                @else
                                    <span style="font-size:11px;color:#94a3b8;font-style:italic;">Diproses</span>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6">
                                <div class="empty-state">
                                    <div class="empty-icon">
                                        <svg width="28" height="28" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                    </div>
                                    <h4>Belum Ada Pendaftar</h4>
                                    <p>Data pendaftar PPDB akan muncul di sini secara otomatis.</p>
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pag-wrap">{{ $registrations->links() }}</div>
        </div>

    </div>
</x-app-layout>
