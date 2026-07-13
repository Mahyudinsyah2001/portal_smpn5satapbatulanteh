<x-student-layout>
    <div style="margin-bottom:24px;">
        <h1 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:24px; font-weight:800; color:#0f172a; margin-bottom:4px;">Kalender Akademik</h1>
        <p style="color:#64748b; font-size:14px;">Agenda dan kegiatan penting sekolah pada tahun ajaran ini.</p>
    </div>

    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:24px; box-shadow:0 4px 6px -1px rgba(0,0,0,0.05);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px; border-bottom:1px solid #f1f5f9; padding-bottom:16px;">
            <h2 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:18px; font-weight:700; color:#0f172a;">Semester Ganjil 2026/2027</h2>
            <div style="display:flex; gap:8px;">
                <span style="display:inline-block; width:12px; height:12px; border-radius:3px; background:#2563eb;"></span> <span style="font-size:12px; color:#64748b; margin-right:12px;">Ujian</span>
                <span style="display:inline-block; width:12px; height:12px; border-radius:3px; background:#10b981;"></span> <span style="font-size:12px; color:#64748b; margin-right:12px;">Libur</span>
                <span style="display:inline-block; width:12px; height:12px; border-radius:3px; background:#f59e0b;"></span> <span style="font-size:12px; color:#64748b;">Kegiatan</span>
            </div>
        </div>

        <div style="display:grid; gap:12px;">
            <!-- Dummy Calendar Events -->
            <div style="display:flex; align-items:center; gap:16px; padding:12px 16px; border-radius:8px; background:#f8fafc; border:1px solid #f1f5f9; border-left:4px solid #f59e0b;">
                <div style="text-align:center; min-width:60px;">
                    <div style="font-size:11px; font-weight:700; color:#64748b; text-transform:uppercase;">Agustus</div>
                    <div style="font-family:'Plus Jakarta Sans',sans-serif; font-size:22px; font-weight:800; color:#0f172a; line-height:1;">17</div>
                </div>
                <div style="flex:1;">
                    <h3 style="font-size:15px; font-weight:700; color:#0f172a; margin-bottom:4px;">Upacara Hari Kemerdekaan RI</h3>
                    <p style="font-size:13px; color:#64748b;">Wajib diikuti seluruh siswa di lapangan utama sekolah.</p>
                </div>
            </div>

            <div style="display:flex; align-items:center; gap:16px; padding:12px 16px; border-radius:8px; background:#f8fafc; border:1px solid #f1f5f9; border-left:4px solid #2563eb;">
                <div style="text-align:center; min-width:60px;">
                    <div style="font-size:11px; font-weight:700; color:#64748b; text-transform:uppercase;">September</div>
                    <div style="font-family:'Plus Jakarta Sans',sans-serif; font-size:22px; font-weight:800; color:#0f172a; line-height:1;">21-25</div>
                </div>
                <div style="flex:1;">
                    <h3 style="font-size:15px; font-weight:700; color:#0f172a; margin-bottom:4px;">Penilaian Tengah Semester (PTS)</h3>
                    <p style="font-size:13px; color:#64748b;">Ujian tengah semester ganjil untuk seluruh kelas.</p>
                </div>
            </div>

            <div style="display:flex; align-items:center; gap:16px; padding:12px 16px; border-radius:8px; background:#f8fafc; border:1px solid #f1f5f9; border-left:4px solid #10b981;">
                <div style="text-align:center; min-width:60px;">
                    <div style="font-size:11px; font-weight:700; color:#64748b; text-transform:uppercase;">Desember</div>
                    <div style="font-family:'Plus Jakarta Sans',sans-serif; font-size:22px; font-weight:800; color:#0f172a; line-height:1;">18-31</div>
                </div>
                <div style="flex:1;">
                    <h3 style="font-size:15px; font-weight:700; color:#0f172a; margin-bottom:4px;">Libur Semester Ganjil</h3>
                    <p style="font-size:13px; color:#64748b;">Libur sekolah akhir semester ganjil dan libur akhir tahun.</p>
                </div>
            </div>
        </div>
    </div>
</x-student-layout>
