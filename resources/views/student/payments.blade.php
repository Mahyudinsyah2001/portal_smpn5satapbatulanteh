<x-student-layout>
    <div style="margin-bottom:24px;">
        <h1 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:24px; font-weight:800; color:#0f172a; margin-bottom:4px;">Riwayat Pembayaran</h1>
        <p style="color:#64748b; font-size:14px;">Daftar seluruh transaksi yang telah berhasil Anda lakukan.</p>
    </div>

    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; overflow:hidden; box-shadow:0 4px 6px -1px rgba(0,0,0,0.05);">
        <table style="width:100%; border-collapse:collapse; text-align:left;">
            <thead>
                <tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0;">
                    <th style="padding:16px 20px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Tanggal</th>
                    <th style="padding:16px 20px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">No. Referensi</th>
                    <th style="padding:16px 20px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px;">Deskripsi</th>
                    <th style="padding:16px 20px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px; text-align:right;">Jumlah</th>
                    <th style="padding:16px 20px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase; letter-spacing:0.5px; text-align:center;">Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($payments as $payment)
                <!-- Dynamic payments here -->
                @empty
                <tr>
                    <td colspan="5" style="padding:40px 20px; text-align:center; color:#64748b;">
                        <svg width="40" height="40" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto 12px; opacity:0.5;"><path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/></svg>
                        <p style="font-size:14px;">Belum ada riwayat pembayaran yang tercatat.</p>
                    </td>
                </tr>
                <!-- Dummy Example for UI -->
                <tr style="border-top:1px solid #f1f5f9; background:#fafafa; opacity:0.6;">
                    <td style="padding:16px 20px; font-size:13.5px; color:#334155;">10 Sep 2026</td>
                    <td style="padding:16px 20px; font-size:13.5px; font-family:monospace; color:#475569;">INV-20260910-001</td>
                    <td style="padding:16px 20px; font-size:14px; font-weight:600; color:#0f172a;">SPP Bulan September 2026</td>
                    <td style="padding:16px 20px; text-align:right; font-weight:700; color:#0f172a;">Rp 250.000</td>
                    <td style="padding:16px 20px; text-align:center;">
                        <span style="background:#f0fdf4; color:#16a34a; padding:4px 10px; border-radius:6px; font-size:12px; font-weight:600;">Lunas</span>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-student-layout>
