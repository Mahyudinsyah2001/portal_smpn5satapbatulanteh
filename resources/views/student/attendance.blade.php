<x-student-layout>
    <div style="margin-bottom:20px;">
        <h1 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:24px; font-weight:800; color:#0f172a; margin-bottom:4px;">Kehadiran (Absensi)</h1>
        <p style="color:#64748b; font-size:14px;">Riwayat kehadiran Anda pada sesi kelas.</p>
    </div>

    <!-- Statistik Absensi Dummy -->
    <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:16px; margin-bottom:30px;">
        <div style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:20px; display:flex; flex-direction:column; align-items:center; box-shadow:0 2px 4px rgba(0,0,0,0.02);">
            <div style="font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase; margin-bottom:8px;">Hadir</div>
            <div style="font-family:'Plus Jakarta Sans',sans-serif; font-size:32px; font-weight:800; color:#10b981; line-height:1;">
                {{ $attendances->where('status', 'Hadir')->count() ?: '0' }}
            </div>
        </div>
        <div style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:20px; display:flex; flex-direction:column; align-items:center; box-shadow:0 2px 4px rgba(0,0,0,0.02);">
            <div style="font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase; margin-bottom:8px;">Sakit</div>
            <div style="font-family:'Plus Jakarta Sans',sans-serif; font-size:32px; font-weight:800; color:#f59e0b; line-height:1;">
                {{ $attendances->where('status', 'Sakit')->count() ?: '0' }}
            </div>
        </div>
        <div style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:20px; display:flex; flex-direction:column; align-items:center; box-shadow:0 2px 4px rgba(0,0,0,0.02);">
            <div style="font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase; margin-bottom:8px;">Izin</div>
            <div style="font-family:'Plus Jakarta Sans',sans-serif; font-size:32px; font-weight:800; color:#3b82f6; line-height:1;">
                {{ $attendances->where('status', 'Izin')->count() ?: '0' }}
            </div>
        </div>
        <div style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:20px; display:flex; flex-direction:column; align-items:center; box-shadow:0 2px 4px rgba(0,0,0,0.02);">
            <div style="font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase; margin-bottom:8px;">Alpa</div>
            <div style="font-family:'Plus Jakarta Sans',sans-serif; font-size:32px; font-weight:800; color:#ef4444; line-height:1;">
                {{ $attendances->where('status', 'Alpa')->count() ?: '0' }}
            </div>
        </div>
    </div>

    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden; box-shadow:0 4px 6px -1px rgba(0,0,0,0.05);">
        <table style="width:100%; border-collapse:collapse; text-align:left;">
            <thead>
                <tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0;">
                    <th style="padding:16px 20px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Tanggal</th>
                    <th style="padding:16px 20px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Mata Pelajaran</th>
                    <th style="padding:16px 20px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Status</th>
                    <th style="padding:16px 20px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($attendances as $att)
                <tr style="border-bottom:1px solid #f1f5f9;">
                    <td style="padding:16px 20px; font-size:13.5px; color:#334155; font-weight:500;">{{ \Carbon\Carbon::parse($att->date)->format('d M Y') }}</td>
                    <td style="padding:16px 20px; font-size:14px; font-weight:600; color:#0f172a;">{{ $att->schedule->subject->name ?? '-' }}</td>
                    <td style="padding:16px 20px;">
                        @if($att->status == 'Hadir')
                            <span style="background:#f0fdf4; color:#16a34a; padding:4px 10px; border-radius:6px; font-size:12px; font-weight:600;">Hadir</span>
                        @elseif($att->status == 'Sakit')
                            <span style="background:#fff7ed; color:#ea580c; padding:4px 10px; border-radius:6px; font-size:12px; font-weight:600;">Sakit</span>
                        @elseif($att->status == 'Izin')
                            <span style="background:#eff6ff; color:#2563eb; padding:4px 10px; border-radius:6px; font-size:12px; font-weight:600;">Izin</span>
                        @else
                            <span style="background:#fef2f2; color:#dc2626; padding:4px 10px; border-radius:6px; font-size:12px; font-weight:600;">Alpa</span>
                        @endif
                    </td>
                    <td style="padding:16px 20px; font-size:13px; color:#475569;">{{ $att->notes ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="padding:40px 20px; text-align:center; color:#64748b;">
                        <svg width="40" height="40" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto 12px; opacity:0.5;"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p style="font-size:14px;">Belum ada catatan absensi.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-student-layout>
