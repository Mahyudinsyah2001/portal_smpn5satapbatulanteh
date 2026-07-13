<x-teacher-layout>
    <div class="mb-8" style="display:flex; justify-content:space-between; align-items:center;">
        <div>
            <h1 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:24px; font-weight:800; color:#0f172a;">Jadwal Mengajar</h1>
            <p style="color:#64748b; font-size:14px; margin-top:4px;">Jadwal mata pelajaran yang Anda ampu pada periode ini.</p>
        </div>
        <button onclick="window.print()" style="display:flex; align-items:center; gap:8px; background:#fff; border:1px solid #e2e8f0; color:#475569; padding:10px 16px; border-radius:8px; font-size:13px; font-weight:600; cursor:pointer; transition:0.2s;" onmouseover="this.style.background='#f8fafc';" onmouseout="this.style.background='#fff';">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
            Cetak Jadwal
        </button>
    </div>

    @if(count($schedules) > 0)
        <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap:24px;">
            @foreach($schedules as $day => $daySchedules)
                <div style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; box-shadow:0 4px 6px rgba(0,0,0,0.02); overflow:hidden;">
                    <div style="padding:16px 24px; background:#f8fafc; border-bottom:1px solid #e2e8f0; font-family:'Plus Jakarta Sans',sans-serif; font-size:16px; font-weight:700; color:#0f172a;">
                        {{ $day }}
                    </div>
                    <div style="padding:24px;">
                        <div style="display:flex; flex-direction:column; gap:16px;">
                            @foreach($daySchedules as $schedule)
                            <div style="display:flex; align-items:flex-start; gap:16px; padding-bottom:16px; border-bottom:1px solid #f1f5f9;">
                                <div style="min-width:70px; text-align:right;">
                                    <div style="font-weight:700; color:#0f172a; font-size:14px;">{{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}</div>
                                    <div style="color:#64748b; font-size:12px;">{{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}</div>
                                </div>
                                <div style="width:3px; height:100%; min-height:40px; background:#10b981; border-radius:3px;"></div>
                                <div style="flex:1;">
                                    <div style="font-weight:700; color:#0f172a; font-size:15px; margin-bottom:2px;">{{ $schedule->subject->name ?? '-' }}</div>
                                    <div style="color:#475569; font-size:13px; margin-bottom:4px; display:flex; align-items:center; gap:6px;">
                                        <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                                        Kelas {{ $schedule->schoolClass->name ?? '-' }}
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; padding:60px 20px; text-align:center;">
            <div style="color:#cbd5e1; margin-bottom:16px;">
                <svg width="64" height="64" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto;"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <h3 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:18px; font-weight:700; color:#0f172a; margin-bottom:8px;">Belum Ada Jadwal</h3>
            <p style="color:#64748b; font-size:14px;">Saat ini Anda belum memiliki jadwal mengajar yang ditetapkan oleh Admin.</p>
        </div>
    @endif
</x-teacher-layout>
