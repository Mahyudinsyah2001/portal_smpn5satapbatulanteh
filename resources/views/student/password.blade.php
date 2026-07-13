<x-student-layout>
    <div style="margin-bottom:24px;">
        <h1 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:24px; font-weight:800; color:#0f172a; margin-bottom:4px;">Ubah Password</h1>
        <p style="color:#64748b; font-size:14px;">Pastikan akun Anda tetap aman dengan menggunakan kata sandi yang kuat.</p>
    </div>

    @if(session('success'))
    <div style="background:#f0fdf4; border:1px solid #bbf7d0; color:#15803d; padding:12px 16px; border-radius:8px; margin-bottom:20px; font-size:14px; font-weight:600;">
        ✓ {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div style="background:#fef2f2; border:1px solid #fecaca; color:#dc2626; padding:12px 16px; border-radius:8px; margin-bottom:20px; font-size:14px;">
        @foreach($errors->all() as $error) <div>• {{ $error }}</div> @endforeach
    </div>
    @endif

    <div style="max-width:500px;">
        <form method="POST" action="{{ route('student.password.update') }}" style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:24px; box-shadow:0 4px 6px -1px rgba(0,0,0,0.05);">
            @csrf

            <div style="margin-bottom:20px;">
                <label for="current_password" style="display:block; font-size:13px; font-weight:600; color:#475569; margin-bottom:8px;">Password Saat Ini</label>
                <input type="password" id="current_password" name="current_password" required style="width:100%; padding:10px 14px; border:1px solid #cbd5e1; border-radius:8px; font-size:14px; outline:none; transition:border 0.2s;">
            </div>

            <div style="margin-bottom:20px;">
                <label for="password" style="display:block; font-size:13px; font-weight:600; color:#475569; margin-bottom:8px;">Password Baru</label>
                <input type="password" id="password" name="password" required style="width:100%; padding:10px 14px; border:1px solid #cbd5e1; border-radius:8px; font-size:14px; outline:none; transition:border 0.2s;">
                <p style="font-size:11px; color:#94a3b8; margin-top:6px;">Gunakan minimal 8 karakter.</p>
            </div>

            <div style="margin-bottom:24px;">
                <label for="password_confirmation" style="display:block; font-size:13px; font-weight:600; color:#475569; margin-bottom:8px;">Konfirmasi Password Baru</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required style="width:100%; padding:10px 14px; border:1px solid #cbd5e1; border-radius:8px; font-size:14px; outline:none; transition:border 0.2s;">
            </div>

            <div style="display:flex; justify-content:flex-end;">
                <button type="submit" style="background:#2563eb; color:#fff; border:none; padding:10px 20px; border-radius:8px; font-size:14px; font-weight:600; cursor:pointer; box-shadow:0 4px 12px rgba(37,99,235,0.3); transition:background 0.2s;">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
    <script>
        document.querySelectorAll('input').forEach(el => {
            el.addEventListener('focus', () => el.style.borderColor = '#3b82f6');
            el.addEventListener('blur',  () => el.style.borderColor = '#cbd5e1');
        });
    </script>
</x-student-layout>
