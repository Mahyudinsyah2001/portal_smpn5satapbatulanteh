<x-teacher-layout>
    <div style="margin-bottom:24px; display:flex; justify-content:space-between; align-items:center;">
        <div>
            <h1 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:24px; font-weight:800; color:#0f172a;">Cetak Rekap Absensi</h1>
            <p style="color:#64748b; font-size:14px; margin-top:4px;">Rekapitulasi kehadiran siswa per bulan.</p>
        </div>
        @if(count($students) > 0)
        <button onclick="window.print()" style="background:#fff; border:1px solid #e2e8f0; color:#475569; padding:10px 18px; border-radius:8px; font-size:14px; font-weight:600; cursor:pointer; display:flex; align-items:center; gap:8px; font-family:inherit;">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            Cetak
        </button>
        @endif
    </div>

    <!-- Filter -->
    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; box-shadow:0 4px 6px rgba(0,0,0,0.02); margin-bottom:24px; overflow:hidden;">
        <div style="padding:20px; border-bottom:1px solid #f1f5f9; font-weight:700; color:#0f172a;">Filter Rekap</div>
        <form action="{{ route('teacher.reports.attendance') }}" method="GET" style="padding:24px; display:flex; gap:16px; flex-wrap:wrap; align-items:flex-end;">
            <div style="flex:1; min-width:160px;">
                <label style="display:block; font-size:13px; font-weight:600; color:#475569; margin-bottom:8px;">Kelas</label>
                <select name="class_id" required style="width:100%; padding:10px 14px; border-radius:8px; border:1px solid #cbd5e1; outline:none; font-family:inherit; font-size:14px; color:#334155; background:#fff;">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($classes as $class)
                    <option value="{{ $class->id }}" {{ $selectedClass == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
            <div style="flex:1; min-width:140px;">
                <label style="display:block; font-size:13px; font-weight:600; color:#475569; margin-bottom:8px;">Bulan</label>
                <select name="month" style="width:100%; padding:10px 14px; border-radius:8px; border:1px solid #cbd5e1; outline:none; font-family:inherit; font-size:14px; color:#334155; background:#fff;">
                    @foreach(range(1, 12) as $m)
                    <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>{{ \Carbon\Carbon::create()->month($m)->format('F') }}</option>
                    @endforeach
                </select>
            </div>
            <div style="flex:1; min-width:120px;">
                <label style="display:block; font-size:13px; font-weight:600; color:#475569; margin-bottom:8px;">Tahun</label>
                <input type="number" name="year" value="{{ $year }}" min="2020" max="2030" style="width:100%; padding:10px 14px; border-radius:8px; border:1px solid #cbd5e1; outline:none; font-family:inherit; font-size:14px; color:#334155;">
            </div>
            <div>
                <button type="submit" style="background:#0f172a; color:#fff; font-family:inherit; font-weight:600; font-size:14px; padding:11px 20px; border-radius:8px; border:none; cursor:pointer;">Tampilkan</button>
            </div>
        </form>
    </div>

    @if(count($students) > 0)
    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; overflow:hidden; box-shadow:0 4px 6px rgba(0,0,0,0.02);">
        <div style="overflow-x:auto;">
            <table style="width:100%; border-collapse:collapse; text-align:left;">
                <thead>
                    <tr style="background:#0f172a; color:#fff;">
                        <th style="padding:16px 20px; font-size:12px; font-weight:700; text-transform:uppercase;">No.</th>
                        <th style="padding:16px 20px; font-size:12px; font-weight:700; text-transform:uppercase;">Nama Siswa</th>
                        <th style="padding:16px 20px; font-size:12px; font-weight:700; text-transform:uppercase; text-align:center;">Hadir</th>
                        <th style="padding:16px 20px; font-size:12px; font-weight:700; text-transform:uppercase; text-align:center;">Izin</th>
                        <th style="padding:16px 20px; font-size:12px; font-weight:700; text-transform:uppercase; text-align:center;">Sakit</th>
                        <th style="padding:16px 20px; font-size:12px; font-weight:700; text-transform:uppercase; text-align:center;">Alpa</th>
                        <th style="padding:16px 20px; font-size:12px; font-weight:700; text-transform:uppercase; text-align:center;">% Kehadiran</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $i => $student)
                    @php
                        $summary = $attendanceSummary[$student->id] ?? ['Hadir' => 0, 'Izin' => 0, 'Sakit' => 0, 'Alpa' => 0, 'total' => 0];
                        $pct = $summary['total'] > 0 ? round(($summary['Hadir'] / $summary['total']) * 100) : 0;
                        $pctColor = $pct >= 80 ? '#059669' : ($pct >= 60 ? '#f59e0b' : '#e11d48');
                    @endphp
                    <tr style="border-bottom:1px solid #f1f5f9; {{ $i % 2 == 1 ? 'background:#fafafa;' : '' }}">
                        <td style="padding:12px 20px; color:#64748b; font-size:13px;">{{ $i + 1 }}</td>
                        <td style="padding:12px 20px; font-weight:700; color:#0f172a; font-size:14px;">{{ $student->user->name ?? 'Anonim' }}</td>
                        <td style="padding:12px 20px; text-align:center;"><span style="background:#ecfdf5; color:#059669; font-weight:700; padding:3px 10px; border-radius:20px;">{{ $summary['Hadir'] }}</span></td>
                        <td style="padding:12px 20px; text-align:center;"><span style="background:#fffbeb; color:#d97706; font-weight:700; padding:3px 10px; border-radius:20px;">{{ $summary['Izin'] }}</span></td>
                        <td style="padding:12px 20px; text-align:center;"><span style="background:#eff6ff; color:#3b82f6; font-weight:700; padding:3px 10px; border-radius:20px;">{{ $summary['Sakit'] }}</span></td>
                        <td style="padding:12px 20px; text-align:center;"><span style="background:#fff1f2; color:#e11d48; font-weight:700; padding:3px 10px; border-radius:20px;">{{ $summary['Alpa'] }}</span></td>
                        <td style="padding:12px 20px; text-align:center;">
                            <span style="color:{{ $pctColor }}; font-weight:800; font-size:15px; font-family:'Plus Jakarta Sans',sans-serif;">{{ $pct }}%</span>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <style>
        @media print {
            .t-sidebar, .t-topbar, .mobile-nav, button, form { display:none !important; }
            .t-main { padding:0 !important; }
        }
    </style>
</x-teacher-layout>
