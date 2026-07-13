<x-student-layout>
    <div style="margin-bottom:24px;">
        <h1 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:24px; font-weight:800; color:#0f172a; margin-bottom:4px;">Pengumuman</h1>
        <p style="color:#64748b; font-size:14px;">Informasi dan pembaruan terbaru dari sekolah atau guru.</p>
    </div>

    <div style="display:flex; flex-direction:column; gap:16px;">
        @forelse($announcements as $announcement)
        <div style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:24px; box-shadow:0 4px 6px -1px rgba(0,0,0,0.05); border-left:4px solid #2563eb; transition:transform 0.2s;">
            <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:12px;">
                <h3 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:17px; font-weight:700; color:#0f172a; margin:0;">
                    {{ $announcement->title }}
                </h3>
                <span style="font-size:12px; font-weight:600; color:#64748b; background:#f1f5f9; padding:4px 10px; border-radius:20px;">
                    {{ \Carbon\Carbon::parse($announcement->created_at)->diffForHumans() }}
                </span>
            </div>
            
            <div style="font-size:14px; color:#475569; line-height:1.6; margin-bottom:16px;">
                {{ $announcement->content }}
            </div>
            
            <div style="display:flex; align-items:center; gap:8px; border-top:1px solid #f1f5f9; padding-top:12px;">
                <div style="width:24px; height:24px; border-radius:50%; background:#eff6ff; color:#2563eb; display:flex; align-items:center; justify-content:center; font-size:10px; font-weight:700;">
                    {{ substr($announcement->user->name ?? 'A', 0, 1) }}
                </div>
                <span style="font-size:12px; font-weight:600; color:#64748b;">
                    Oleh: {{ $announcement->user->name ?? 'Administrator' }}
                </span>
            </div>
        </div>
        @empty
        <div style="background:#fff; border:1px dashed #cbd5e1; border-radius:12px; padding:60px 20px; text-align:center;">
            <div style="width:64px; height:64px; border-radius:50%; background:#f8fafc; color:#94a3b8; display:flex; align-items:center; justify-content:center; margin:0 auto 16px;">
                <svg width="32" height="32" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
            </div>
            <h3 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:16px; font-weight:700; color:#0f172a; margin-bottom:8px;">Belum Ada Pengumuman</h3>
            <p style="color:#64748b; font-size:14px; max-width:400px; margin:0 auto;">Saat ini belum ada pengumuman terbaru dari sekolah maupun wali kelas Anda.</p>
        </div>
        @endforelse
    </div>
</x-student-layout>
