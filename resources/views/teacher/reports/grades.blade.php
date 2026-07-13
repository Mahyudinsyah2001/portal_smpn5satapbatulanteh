<x-teacher-layout>
    <div style="margin-bottom:24px; display:flex; justify-content:space-between; align-items:center;">
        <div>
            <h1 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:24px; font-weight:800; color:#0f172a;">Cetak Rekap Nilai</h1>
            <p style="color:#64748b; font-size:14px; margin-top:4px;">Lihat dan cetak rekap nilai siswa per mata pelajaran.</p>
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
        <form action="{{ route('teacher.reports.grades') }}" method="GET" style="padding:24px; display:flex; gap:16px; flex-wrap:wrap; align-items:flex-end;">
            <div style="flex:1; min-width:160px;">
                <label style="display:block; font-size:13px; font-weight:600; color:#475569; margin-bottom:8px;">Kelas</label>
                <select name="class_id" required style="width:100%; padding:10px 14px; border-radius:8px; border:1px solid #cbd5e1; outline:none; font-family:inherit; font-size:14px; color:#334155; background:#fff;">
                    <option value="">-- Pilih Kelas --</option>
                    @foreach($classes as $class)
                    <option value="{{ $class->id }}" {{ $selectedClass == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                    @endforeach
                </select>
            </div>
            <div style="flex:1; min-width:160px;">
                <label style="display:block; font-size:13px; font-weight:600; color:#475569; margin-bottom:8px;">Mata Pelajaran</label>
                <select name="subject_id" required style="width:100%; padding:10px 14px; border-radius:8px; border:1px solid #cbd5e1; outline:none; font-family:inherit; font-size:14px; color:#334155; background:#fff;">
                    <option value="">-- Pilih Mapel --</option>
                    @foreach($subjects as $subject)
                    <option value="{{ $subject->id }}" {{ $selectedSubject == $subject->id ? 'selected' : '' }}>{{ $subject->name }}</option>
                    @endforeach
                </select>
            </div>
            <div style="flex:1; min-width:160px;">
                <label style="display:block; font-size:13px; font-weight:600; color:#475569; margin-bottom:8px;">Tahun Ajaran</label>
                <select name="academic_year_id" required style="width:100%; padding:10px 14px; border-radius:8px; border:1px solid #cbd5e1; outline:none; font-family:inherit; font-size:14px; color:#334155; background:#fff;">
                    <option value="">-- Pilih Tahun --</option>
                    @foreach($academicYears as $year)
                    <option value="{{ $year->id }}" {{ $selectedYear == $year->id ? 'selected' : '' }}>{{ $year->name }} ({{ $year->semester }})</option>
                    @endforeach
                </select>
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
                        <th style="padding:16px 20px; font-size:12px; font-weight:700; text-transform:uppercase; text-align:center;">Nilai Harian</th>
                        <th style="padding:16px 20px; font-size:12px; font-weight:700; text-transform:uppercase; text-align:center;">UTS</th>
                        <th style="padding:16px 20px; font-size:12px; font-weight:700; text-transform:uppercase; text-align:center;">UAS</th>
                        <th style="padding:16px 20px; font-size:12px; font-weight:700; text-transform:uppercase; text-align:center;">Nilai Akhir</th>
                        <th style="padding:16px 20px; font-size:12px; font-weight:700; text-transform:uppercase; text-align:center;">Predikat</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($students as $i => $student)
                    @php
                        $g = $grades->get($student->id);
                        $avg = $g?->average_score;
                        $predikat = '—';
                        $predColor = '#94a3b8';
                        if($avg !== null) {
                            if($avg >= 90) { $predikat = 'A'; $predColor = '#059669'; }
                            elseif($avg >= 80) { $predikat = 'B'; $predColor = '#3b82f6'; }
                            elseif($avg >= 70) { $predikat = 'C'; $predColor = '#f59e0b'; }
                            elseif($avg >= 60) { $predikat = 'D'; $predColor = '#ea580c'; }
                            else { $predikat = 'E'; $predColor = '#e11d48'; }
                        }
                    @endphp
                    <tr style="border-bottom:1px solid #f1f5f9; {{ $i % 2 == 1 ? 'background:#fafafa;' : '' }}">
                        <td style="padding:12px 20px; color:#64748b; font-size:13px;">{{ $i + 1 }}</td>
                        <td style="padding:12px 20px; font-weight:700; color:#0f172a; font-size:14px;">{{ $student->user->name ?? 'Anonim' }}</td>
                        <td style="padding:12px 20px; text-align:center; color:#334155; font-weight:600;">{{ $g?->daily_score ?? '—' }}</td>
                        <td style="padding:12px 20px; text-align:center; color:#334155; font-weight:600;">{{ $g?->midterm_score ?? '—' }}</td>
                        <td style="padding:12px 20px; text-align:center; color:#334155; font-weight:600;">{{ $g?->final_score ?? '—' }}</td>
                        <td style="padding:12px 20px; text-align:center; font-weight:800; color:#0f172a; font-size:16px; font-family:'Plus Jakarta Sans',sans-serif;">{{ $avg ?? '—' }}</td>
                        <td style="padding:12px 20px; text-align:center;">
                            <span style="background-color: {{ $predColor }}20; color:{{ $predColor }}; font-weight:800; padding:4px 12px; border-radius:20px; font-size:14px;">{{ $predikat }}</span>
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
