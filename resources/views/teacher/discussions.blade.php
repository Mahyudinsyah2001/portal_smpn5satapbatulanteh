<x-teacher-layout>
    <div style="margin-bottom:24px;">
        <h1 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:24px; font-weight:800; color:#0f172a;">Diskusi Kelas</h1>
        <p style="color:#64748b; font-size:14px; margin-top:4px;">Forum diskusi interaktif bersama siswa.</p>
    </div>

    <!-- Pilih Kelas -->
    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:12px; padding:20px 24px; margin-bottom:24px; display:flex; align-items:center; gap:16px;">
        <div style="font-weight:600; color:#0f172a; font-size:14px; white-space:nowrap;">Diskusi Kelas:</div>
        <form method="GET" style="display:flex; gap:12px; flex:1;">
            <select name="class_id" onchange="this.form.submit()" style="flex:1; max-width:250px; padding:9px 14px; border-radius:8px; border:1px solid #cbd5e1; outline:none; font-family:inherit; font-size:14px; color:#334155; background:#fff;">
                <option value="">-- Pilih Kelas --</option>
                @foreach($classes as $class)
                <option value="{{ $class->id }}" {{ $selectedClass == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                @endforeach
            </select>
        </form>
    </div>

    @if($selectedClass)
    <!-- Chat Area -->
    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; overflow:hidden; box-shadow:0 4px 6px rgba(0,0,0,0.02); display:flex; flex-direction:column; height:500px;">
        <div style="flex:1; overflow-y:auto; padding:24px; display:flex; flex-direction:column; gap:16px;" id="chat-messages">
            @forelse($discussions as $msg)
            @php $isMe = $msg->user_id == auth()->id(); @endphp
            <div style="display:flex; gap:12px; {{ $isMe ? 'flex-direction:row-reverse;' : '' }}">
                <div style="width:36px; height:36px; border-radius:50%; background:{{ $isMe ? '#ecfdf5' : '#eff6ff' }}; color:{{ $isMe ? '#059669' : '#3b82f6' }}; font-weight:700; font-size:14px; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-family:'Plus Jakarta Sans',sans-serif;">
                    {{ substr($msg->user->name ?? '?', 0, 1) }}
                </div>
                <div style="max-width:65%;">
                    <div style="font-size:12px; font-weight:600; color:#64748b; margin-bottom:4px; {{ $isMe ? 'text-align:right;' : '' }}">
                        {{ $isMe ? 'Anda' : ($msg->user->name ?? 'Anonim') }} · {{ $msg->created_at->format('H:i') }}
                    </div>
                    <div style="background: {{ $isMe ? '#ecfdf5' : '#f8fafc' }}; border:1px solid {{ $isMe ? '#a7f3d0' : '#e2e8f0' }}; border-radius: {{ $isMe ? '16px 4px 16px 16px' : '4px 16px 16px 16px' }}; padding:12px 16px; font-size:14px; color:#334155; line-height:1.5;">
                        {{ $msg->message }}
                    </div>
                </div>
            </div>
            @empty
            <div style="text-align:center; margin:auto; color:#94a3b8; font-size:14px;">
                Belum ada diskusi. Mulai percakapan di bawah!
            </div>
            @endforelse
        </div>
        <div style="border-top:1px solid #e2e8f0; padding:16px 20px;">
            <form action="{{ route('teacher.discussions.store') }}" method="POST" style="display:flex; gap:12px; align-items:flex-end;">
                @csrf
                <input type="hidden" name="school_class_id" value="{{ $selectedClass }}">
                <textarea name="message" rows="1" required placeholder="Tulis pesan untuk kelas..." style="flex:1; padding:10px 14px; border-radius:8px; border:1px solid #cbd5e1; outline:none; font-family:inherit; font-size:14px; color:#334155; resize:none;" onkeydown="if(event.ctrlKey && event.key==='Enter') this.form.submit()"></textarea>
                <button type="submit" style="background:#10b981; color:#fff; border:none; padding:10px 18px; border-radius:8px; font-family:inherit; font-weight:600; font-size:14px; cursor:pointer; display:flex; align-items:center; gap:6px; white-space:nowrap;">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/></svg>
                    Kirim
                </button>
            </form>
            <div style="color:#94a3b8; font-size:12px; margin-top:6px;">Ctrl + Enter untuk kirim cepat</div>
        </div>
    </div>

    <script>
        // Scroll to bottom of chat
        const chatMessages = document.getElementById('chat-messages');
        chatMessages.scrollTop = chatMessages.scrollHeight;
    </script>
    @else
    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; padding:60px 20px; text-align:center;">
        <div style="color:#cbd5e1; margin-bottom:16px;">
            <svg width="64" height="64" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto;"><path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"/></svg>
        </div>
        <h3 style="font-size:18px; font-weight:700; color:#0f172a; margin-bottom:8px;">Pilih Kelas untuk Diskusi</h3>
        <p style="color:#64748b; font-size:14px;">Pilih kelas di menu di atas untuk melihat dan ikut berdiskusi.</p>
    </div>
    @endif
</x-teacher-layout>
