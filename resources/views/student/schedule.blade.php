<x-student-layout>
    <div style="margin-bottom:20px;">
        <h1 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:24px; font-weight:800; color:#0f172a; margin-bottom:4px;">Jadwal Pelajaran</h1>
        <p style="color:#64748b; font-size:14px;">Jadwal kelas mingguan Anda.</p>
    </div>

    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden; box-shadow:0 4px 6px -1px rgba(0,0,0,0.05);">
        <table style="width:100%; border-collapse:collapse; text-align:left;">
            <thead>
                <tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0;">
                    <th style="padding:16px 20px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Hari</th>
                    <th style="padding:16px 20px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Waktu</th>
                    <th style="padding:16px 20px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Mata Pelajaran</th>
                    <th style="padding:16px 20px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Guru Pengajar</th>
                </tr>
            </thead>
            <tbody>
                @forelse($schedules as $schedule)
                <tr style="border-bottom:1px solid #f1f5f9;">
                    <td style="padding:16px 20px; font-size:14px; font-weight:600; color:#0f172a;">{{ $schedule->day }}</td>
                    <td style="padding:16px 20px; font-size:13.5px; color:#334155;">{{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }}</td>
                    <td style="padding:16px 20px;">
                        <div style="display:inline-flex; align-items:center; gap:6px; background:#eff6ff; color:#2563eb; padding:4px 10px; border-radius:6px; font-size:13px; font-weight:600;">
                            {{ $schedule->subject->name ?? '-' }}
                        </div>
                    </td>
                    <td style="padding:16px 20px; font-size:13.5px; color:#475569;">{{ $schedule->teacher->user->name ?? '-' }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4" style="padding:40px 20px; text-align:center; color:#64748b;">
                        <svg width="40" height="40" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto 12px; opacity:0.5;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        <p style="font-size:14px;">Belum ada jadwal pelajaran yang tersedia untuk kelas Anda saat ini.</p>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-student-layout>
