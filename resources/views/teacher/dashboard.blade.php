<x-teacher-layout>
    <div class="mb-8">
        <h1 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:24px; font-weight:800; color:#0f172a;">Dashboard Guru</h1>
        <p style="color:#64748b; font-size:14px; margin-top:4px;">Selamat datang kembali, <strong>{{ auth()->user()->name }}</strong>.</p>
    </div>

    <!-- Quick Stats -->
    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap:20px; margin-bottom:30px;">
        <!-- Card 1 -->
        <div style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; padding:24px; box-shadow:0 4px 6px rgba(0,0,0,0.02); display:flex; align-items:center; gap:16px;">
            <div style="width:48px; height:48px; border-radius:12px; background:#eff6ff; color:#3b82f6; display:flex; align-items:center; justify-content:center;">
                <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
            </div>
            <div>
                <div style="color:#64748b; font-size:13px; font-weight:600;">Total Kelas Diampu</div>
                <div style="color:#0f172a; font-size:24px; font-weight:800; font-family:'Plus Jakarta Sans',sans-serif;">{{ $totalClasses }}</div>
            </div>
        </div>

        <!-- Card 2 -->
        <div style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; padding:24px; box-shadow:0 4px 6px rgba(0,0,0,0.02); display:flex; align-items:center; gap:16px;">
            <div style="width:48px; height:48px; border-radius:12px; background:#ecfdf5; color:#10b981; display:flex; align-items:center; justify-content:center;">
                <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
            </div>
            <div>
                <div style="color:#64748b; font-size:13px; font-weight:600;">Jadwal Hari Ini</div>
                <div style="color:#0f172a; font-size:24px; font-weight:800; font-family:'Plus Jakarta Sans',sans-serif;">{{ count($schedulesToday) }}</div>
            </div>
        </div>

        <!-- Card 3 -->
        <div style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; padding:24px; box-shadow:0 4px 6px rgba(0,0,0,0.02); display:flex; align-items:center; gap:16px;">
            <div style="width:48px; height:48px; border-radius:12px; background:#fff7ed; color:#f97316; display:flex; align-items:center; justify-content:center;">
                <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <div>
                <div style="color:#64748b; font-size:13px; font-weight:600;">Tugas Perlu Dikoreksi</div>
                <div style="color:#0f172a; font-size:24px; font-weight:800; font-family:'Plus Jakarta Sans',sans-serif;">{{ $pendingSubmissions }}</div>
            </div>
        </div>
    </div>

    <div style="display:grid; grid-template-columns: minmax(0, 2fr) minmax(0, 1fr); gap:30px;">
        <!-- Jadwal Mengajar Hari Ini -->
        <div style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; box-shadow:0 4px 6px rgba(0,0,0,0.02); overflow:hidden;">
            <div style="padding:20px 24px; border-bottom:1px solid #f1f5f9; display:flex; justify-content:space-between; align-items:center;">
                <h3 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:16px; font-weight:700; color:#0f172a;">Jadwal Mengajar Hari Ini</h3>
                <a href="{{ route('teacher.schedule') }}" style="font-size:13px; color:#3b82f6; font-weight:600;">Lihat Semua</a>
            </div>
            <div style="padding:24px;">
                @if(count($schedulesToday) > 0)
                    <div style="display:flex; flex-direction:column; gap:16px;">
                        @foreach($schedulesToday as $schedule)
                        <div style="display:flex; align-items:center; gap:16px; padding-bottom:16px; border-bottom:1px solid #f8fafc;">
                            <div style="min-width:100px; text-align:center;">
                                <div style="font-weight:700; color:#0f172a; font-size:15px;">{{ \Carbon\Carbon::parse($schedule->start_time)->format('H:i') }}</div>
                                <div style="color:#64748b; font-size:12px;">{{ \Carbon\Carbon::parse($schedule->end_time)->format('H:i') }}</div>
                            </div>
                            <div style="width:4px; height:40px; background:#3b82f6; border-radius:4px;"></div>
                            <div>
                                <div style="font-weight:700; color:#0f172a; font-size:15px;">{{ $schedule->subject->name ?? 'Mata Pelajaran' }}</div>
                                <div style="color:#64748b; font-size:13px;">Kelas {{ $schedule->schoolClass->name ?? '-' }}</div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                @else
                    <div style="text-align:center; padding:40px 0;">
                        <div style="color:#cbd5e1; margin-bottom:10px;">
                            <svg width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto;"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                        <div style="font-weight:600; color:#64748b;">Tidak ada jadwal mengajar hari ini.</div>
                    </div>
                @endif
            </div>
        </div>

        <!-- Info Tambahan -->
        <div style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; box-shadow:0 4px 6px rgba(0,0,0,0.02); padding:24px;">
            <h3 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:16px; font-weight:700; color:#0f172a; margin-bottom:20px;">Menu Cepat</h3>
            <div style="display:flex; flex-direction:column; gap:12px;">
                <a href="{{ route('teacher.attendance') }}" style="display:flex; align-items:center; gap:12px; padding:12px; border-radius:12px; border:1px solid #e2e8f0; color:#334155; font-weight:600; font-size:14px; transition:0.2s;" onmouseover="this.style.borderColor='#3b82f6'; this.style.color='#3b82f6';" onmouseout="this.style.borderColor='#e2e8f0'; this.style.color='#334155';">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Input Absensi
                </a>
                <a href="{{ route('teacher.grades') }}" style="display:flex; align-items:center; gap:12px; padding:12px; border-radius:12px; border:1px solid #e2e8f0; color:#334155; font-weight:600; font-size:14px; transition:0.2s;" onmouseover="this.style.borderColor='#3b82f6'; this.style.color='#3b82f6';" onmouseout="this.style.borderColor='#e2e8f0'; this.style.color='#334155';">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                    Input Nilai
                </a>
                <a href="{{ route('teacher.assignments.index') }}" style="display:flex; align-items:center; gap:12px; padding:12px; border-radius:12px; border:1px solid #e2e8f0; color:#334155; font-weight:600; font-size:14px; transition:0.2s;" onmouseover="this.style.borderColor='#3b82f6'; this.style.color='#3b82f6';" onmouseout="this.style.borderColor='#e2e8f0'; this.style.color='#334155';">
                    <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/></svg>
                    Tugas Siswa
                </a>
            </div>
        </div>
    </div>
</x-teacher-layout>
