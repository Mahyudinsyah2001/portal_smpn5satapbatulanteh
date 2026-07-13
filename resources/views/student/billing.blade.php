<x-student-layout>
    <div style="margin-bottom:24px;">
        <h1 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:24px; font-weight:800; color:#0f172a; margin-bottom:4px;">Tagihan & SPP</h1>
        <p style="color:#64748b; font-size:14px;">Informasi tagihan aktif yang perlu segera diselesaikan.</p>
    </div>

    <!-- Active Bills -->
    <div style="display:flex; flex-direction:column; gap:16px;">
        @forelse($billings as $billing)
        <!-- Dynamic bills here -->
        @empty
        <div style="background:linear-gradient(135deg, #2563eb, #1d4ed8); border-radius:12px; padding:30px; color:#fff; display:flex; align-items:center; gap:20px; box-shadow:0 10px 25px -5px rgba(37,99,235,0.4);">
            <div style="width:60px; height:60px; border-radius:16px; background:rgba(255,255,255,0.2); display:flex; align-items:center; justify-content:center;">
                <svg width="32" height="32" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div style="flex:1;">
                <h3 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:20px; font-weight:800; margin-bottom:4px;">Tidak Ada Tagihan Aktif</h3>
                <p style="font-size:14px; opacity:0.9;">Bagus sekali! Semua tagihan Anda sudah lunas atau belum ada tagihan baru yang diterbitkan.</p>
            </div>
        </div>

        <!-- Dummy Example for demonstration -->
        <div style="margin-top:20px;">
            <h3 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:15px; font-weight:700; color:#0f172a; margin-bottom:12px;">Contoh Tampilan Tagihan (Dummy)</h3>
            <div style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:24px; display:flex; justify-content:space-between; align-items:center;">
                <div>
                    <div style="display:flex; align-items:center; gap:8px; margin-bottom:8px;">
                        <span style="background:#fef2f2; color:#dc2626; padding:4px 10px; border-radius:20px; font-size:11px; font-weight:700;">Belum Dibayar</span>
                        <span style="font-size:12px; font-weight:600; color:#64748b;">Batas Waktu: 10 Okt 2026</span>
                    </div>
                    <h4 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:16px; font-weight:700; color:#0f172a;">SPP Bulan Oktober 2026</h4>
                    <p style="font-size:13px; color:#64748b; margin-top:2px;">Iuran rutin bulanan sekolah.</p>
                </div>
                <div style="text-align:right;">
                    <div style="font-family:'Plus Jakarta Sans',sans-serif; font-size:20px; font-weight:800; color:#0f172a; margin-bottom:8px;">Rp 250.000</div>
                    <button style="background:#2563eb; color:#fff; border:none; padding:8px 16px; border-radius:8px; font-size:13px; font-weight:600; cursor:pointer; box-shadow:0 4px 12px rgba(37,99,235,0.3);">Bayar Sekarang</button>
                </div>
            </div>
        </div>
        @endforelse
    </div>
</x-student-layout>
