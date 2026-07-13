<x-teacher-layout>
    <div style="margin-bottom:24px;">
        <h1 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:24px; font-weight:800; color:#0f172a;">Ganti Password</h1>
        <p style="color:#64748b; font-size:14px; margin-top:4px;">Perbarui kata sandi akun Anda untuk menjaga keamanan.</p>
    </div>

    @if(session('success'))
    <div style="background:#ecfdf5; border:1px solid #a7f3d0; color:#059669; padding:16px; border-radius:12px; margin-bottom:24px; font-size:14px; font-weight:600; display:flex; align-items:center; gap:10px;">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        {{ session('success') }}
    </div>
    @endif

    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; box-shadow:0 4px 6px rgba(0,0,0,0.02); max-width:500px; overflow:hidden;">
        <div style="padding:24px 28px; border-bottom:1px solid #f1f5f9; font-weight:700; color:#0f172a; display:flex; align-items:center; gap:10px;">
            <div style="width:36px; height:36px; border-radius:8px; background:#ecfdf5; color:#10b981; display:flex; align-items:center; justify-content:center;">
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 7a2 2 0 012 2m4 0a6 6 0 01-7.743 5.743L11 17H9v2H7v2H4a1 1 0 01-1-1v-2.586a1 1 0 01.293-.707l5.964-5.964A6 6 0 1121 9z"/></svg>
            </div>
            Ubah Kata Sandi
        </div>

        <form action="{{ route('teacher.password.update') }}" method="POST" style="padding:28px;">
            @csrf
            <div style="display:flex; flex-direction:column; gap:20px;">
                <div>
                    <label style="display:block; font-size:13px; font-weight:600; color:#475569; margin-bottom:8px;">Password Lama</label>
                    <div style="position:relative;">
                        <input type="password" id="current_pass" name="current_password" required placeholder="Masukkan password saat ini" style="width:100%; padding:10px 40px 10px 14px; border-radius:8px; border:1px solid {{ $errors->has('current_password') ? '#ef4444' : '#cbd5e1' }}; outline:none; font-family:inherit; font-size:14px; color:#334155; box-sizing:border-box;">
                        <button type="button" onclick="togglePass('current_pass')" style="position:absolute; right:12px; top:50%; transform:translateY(-50%); background:none; border:none; cursor:pointer; color:#94a3b8; padding:0;">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </button>
                    </div>
                    @error('current_password')<div style="color:#e11d48; font-size:12px; margin-top:4px;">{{ $message }}</div>@enderror
                </div>

                <div style="height:1px; background:#f1f5f9;"></div>

                <div>
                    <label style="display:block; font-size:13px; font-weight:600; color:#475569; margin-bottom:8px;">Password Baru</label>
                    <div style="position:relative;">
                        <input type="password" id="new_pass" name="password" required placeholder="Minimal 8 karakter" style="width:100%; padding:10px 40px 10px 14px; border-radius:8px; border:1px solid {{ $errors->has('password') ? '#ef4444' : '#cbd5e1' }}; outline:none; font-family:inherit; font-size:14px; color:#334155; box-sizing:border-box;">
                        <button type="button" onclick="togglePass('new_pass')" style="position:absolute; right:12px; top:50%; transform:translateY(-50%); background:none; border:none; cursor:pointer; color:#94a3b8; padding:0;">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </button>
                    </div>
                    @error('password')<div style="color:#e11d48; font-size:12px; margin-top:4px;">{{ $message }}</div>@enderror
                </div>

                <div>
                    <label style="display:block; font-size:13px; font-weight:600; color:#475569; margin-bottom:8px;">Konfirmasi Password Baru</label>
                    <div style="position:relative;">
                        <input type="password" id="confirm_pass" name="password_confirmation" required placeholder="Ulangi password baru" style="width:100%; padding:10px 40px 10px 14px; border-radius:8px; border:1px solid #cbd5e1; outline:none; font-family:inherit; font-size:14px; color:#334155; box-sizing:border-box;">
                        <button type="button" onclick="togglePass('confirm_pass')" style="position:absolute; right:12px; top:50%; transform:translateY(-50%); background:none; border:none; cursor:pointer; color:#94a3b8; padding:0;">
                            <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                        </button>
                    </div>
                </div>

                <div style="background:#f8fafc; border:1px solid #e2e8f0; border-radius:8px; padding:14px; font-size:13px; color:#64748b;">
                    <strong style="color:#334155;">Tips Keamanan:</strong>
                    <ul style="margin:8px 0 0 16px; line-height:1.8;">
                        <li>Gunakan minimal 8 karakter</li>
                        <li>Campurkan huruf, angka, dan simbol</li>
                        <li>Jangan gunakan password yang sama</li>
                    </ul>
                </div>

                <button type="submit" style="background:#10b981; color:#fff; font-family:inherit; font-weight:600; font-size:14px; padding:13px 24px; border-radius:8px; border:none; cursor:pointer; box-shadow:0 4px 6px rgba(16,185,129,0.2); transition:0.2s;" onmouseover="this.style.background='#059669';" onmouseout="this.style.background='#10b981';">
                    Perbarui Password
                </button>
            </div>
        </form>
    </div>

    <script>
        function togglePass(id) {
            const input = document.getElementById(id);
            input.type = input.type === 'password' ? 'text' : 'password';
        }
    </script>
</x-teacher-layout>
