<x-student-layout>
    <div style="margin-bottom:20px;">
        <h1 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:24px; font-weight:800; color:#0f172a; margin-bottom:4px;">Nilai Raport</h1>
        <p style="color:#64748b; font-size:14px;">Ringkasan nilai per mata pelajaran yang telah diinput oleh guru.</p>
    </div>

    @if($grades->isEmpty())
    <div style="background:#fff; border:1px dashed #cbd5e1; border-radius:12px; padding:60px 20px; text-align:center;">
        <svg width="40" height="40" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto 12px; color:#94a3b8;"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
        <p style="font-size:14px; color:#64748b;">Belum ada nilai yang dipublikasikan.</p>
    </div>
    @else
    <div style="display:flex; flex-direction:column; gap:20px;">
        @foreach($grades as $subjectName => $gradeList)
        <div style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden; box-shadow:0 2px 4px rgba(0,0,0,0.02);">
            <div style="padding:16px 20px; background:#f8fafc; border-bottom:1px solid #e2e8f0; display:flex; align-items:center; gap:10px;">
                <div style="width:8px; height:8px; border-radius:50%; background:#2563eb;"></div>
                <h3 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:15px; font-weight:700; color:#0f172a; margin:0;">{{ $subjectName }}</h3>
            </div>
            <div style="overflow-x:auto;">
                <table style="width:100%; border-collapse:collapse; text-align:left;">
                    <thead>
                        <tr style="background:#f1f5f9;">
                            <th style="padding:12px 20px; font-size:11px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Tahun Ajaran</th>
                            <th style="padding:12px 20px; font-size:11px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px; text-align:center;">Nilai Harian</th>
                            <th style="padding:12px 20px; font-size:11px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px; text-align:center;">UTS</th>
                            <th style="padding:12px 20px; font-size:11px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px; text-align:center;">UAS</th>
                            <th style="padding:12px 20px; font-size:11px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px; text-align:center;">Rata-Rata</th>
                            <th style="padding:12px 20px; font-size:11px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($gradeList as $grade)
                        @php $avg = $grade->average_score; @endphp
                        <tr style="border-bottom:1px solid #f1f5f9;">
                            <td style="padding:14px 20px; font-size:13px; font-weight:600; color:#0f172a;">{{ $grade->academicYear->name ?? '-' }}</td>
                            <td style="padding:14px 20px; text-align:center; font-size:14px; font-weight:600; color:#475569;">{{ $grade->daily_score ?? '-' }}</td>
                            <td style="padding:14px 20px; text-align:center; font-size:14px; font-weight:600; color:#475569;">{{ $grade->midterm_score ?? '-' }}</td>
                            <td style="padding:14px 20px; text-align:center; font-size:14px; font-weight:600; color:#475569;">{{ $grade->final_score ?? '-' }}</td>
                            <td style="padding:14px 20px; text-align:center;">
                                @if($avg !== null)
                                <span style="font-family:'Plus Jakarta Sans',sans-serif; font-size:16px; font-weight:800; color:{{ $avg >= 75 ? '#10b981' : '#ef4444' }};">
                                    {{ number_format($avg, 1) }}
                                </span>
                                @else
                                <span style="color:#94a3b8;">-</span>
                                @endif
                            </td>
                            <td style="padding:14px 20px; font-size:12.5px; color:#64748b;">{{ $grade->note ?? '-' }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        @endforeach
    </div>
    @endif
</x-student-layout>
