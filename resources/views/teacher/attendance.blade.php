<x-teacher-layout>
    <div class="mb-8">
        <h1 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:24px; font-weight:800; color:#0f172a;">Absensi Siswa</h1>
        <p style="color:#64748b; font-size:14px; margin-top:4px;">Kelola data kehadiran siswa untuk kelas yang Anda ajar.</p>
    </div>

    @if(session('success'))
    <div style="background:#ecfdf5; border:1px solid #a7f3d0; color:#059669; padding:16px; border-radius:12px; margin-bottom:24px; font-size:14px; font-weight:600; display:flex; align-items:center; gap:12px;">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        {{ session('success') }}
    </div>
    @endif

    <!-- Filter/Pencarian -->
    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; box-shadow:0 4px 6px rgba(0,0,0,0.02); margin-bottom:24px; overflow:hidden;">
        <div style="padding:20px; border-bottom:1px solid #f1f5f9; font-weight:700; color:#0f172a;">Pilih Kelas & Tanggal</div>
        <div style="padding:24px;">
            <form action="{{ route('teacher.attendance') }}" method="GET" style="display:flex; gap:16px; flex-wrap:wrap; align-items:flex-end;">
                <div style="flex:1; min-width:200px;">
                    <label style="display:block; font-size:13px; font-weight:600; color:#475569; margin-bottom:8px;">Kelas</label>
                    <select name="class_id" required style="width:100%; padding:10px 14px; border-radius:8px; border:1px solid #cbd5e1; outline:none; font-family:inherit; font-size:14px; color:#334155; background:#fff;">
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ $selectedClass == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="flex:1; min-width:200px;">
                    <label style="display:block; font-size:13px; font-weight:600; color:#475569; margin-bottom:8px;">Tanggal</label>
                    <input type="date" name="date" value="{{ $selectedDate }}" required style="width:100%; padding:10px 14px; border-radius:8px; border:1px solid #cbd5e1; outline:none; font-family:inherit; font-size:14px; color:#334155;">
                </div>
                <div>
                    <button type="submit" style="background:#0f172a; color:#fff; font-family:inherit; font-weight:600; font-size:14px; padding:12px 24px; border-radius:8px; border:none; cursor:pointer; display:flex; align-items:center; gap:8px;">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        Tampilkan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Absensi -->
    @if($selectedClass && count($students) > 0)
    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; box-shadow:0 4px 6px rgba(0,0,0,0.02); overflow:hidden;">
        <form action="{{ route('teacher.attendance.store') }}" method="POST">
            @csrf
            <input type="hidden" name="class_id" value="{{ $selectedClass }}">
            <input type="hidden" name="date" value="{{ $selectedDate }}">
            
            <div style="padding:20px; border-bottom:1px solid #f1f5f9; display:flex; justify-content:space-between; align-items:center;">
                <div style="font-weight:700; color:#0f172a;">Daftar Siswa ({{ count($students) }} Siswa)</div>
                <div style="font-size:13px; color:#64748b;">Tanggal: {{ \Carbon\Carbon::parse($selectedDate)->format('d F Y') }}</div>
            </div>
            
            <div style="overflow-x:auto;">
                <table style="width:100%; border-collapse:collapse; text-align:left;">
                    <thead>
                        <tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0;">
                            <th style="padding:16px 20px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase;">NISN</th>
                            <th style="padding:16px 20px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase;">Nama Siswa</th>
                            <th style="padding:16px 20px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase; text-align:center;">Status Kehadiran</th>
                            <th style="padding:16px 20px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase;">Catatan Tambahan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $student)
                        @php
                            $att = $existingAttendances->get($student->id);
                            $status = $att ? $att->status : 'Hadir'; // Default Hadir
                            $note = $att ? $att->note : '';
                        @endphp
                        <tr style="border-bottom:1px solid #f1f5f9;">
                            <td style="padding:16px 20px; font-size:14px; color:#475569;">{{ $student->nisn }}</td>
                            <td style="padding:16px 20px;">
                                <div style="font-weight:600; color:#0f172a;">{{ $student->user->name ?? 'Anonim' }}</div>
                            </td>
                            <td style="padding:16px 20px; text-align:center;">
                                <div style="display:inline-flex; background:#f1f5f9; border-radius:8px; padding:4px;">
                                    <label style="cursor:pointer; padding:6px 12px; border-radius:6px; font-size:13px; font-weight:600; transition:0.2s; {{ $status == 'Hadir' ? 'background:#10b981; color:#fff;' : 'color:#64748b;' }}">
                                        <input type="radio" name="attendance[{{ $student->id }}][status]" value="Hadir" {{ $status == 'Hadir' ? 'checked' : '' }} style="display:none;" onchange="updateRadioUI(this)">
                                        Hadir
                                    </label>
                                    <label style="cursor:pointer; padding:6px 12px; border-radius:6px; font-size:13px; font-weight:600; transition:0.2s; {{ $status == 'Izin' ? 'background:#f59e0b; color:#fff;' : 'color:#64748b;' }}">
                                        <input type="radio" name="attendance[{{ $student->id }}][status]" value="Izin" {{ $status == 'Izin' ? 'checked' : '' }} style="display:none;" onchange="updateRadioUI(this)">
                                        Izin
                                    </label>
                                    <label style="cursor:pointer; padding:6px 12px; border-radius:6px; font-size:13px; font-weight:600; transition:0.2s; {{ $status == 'Sakit' ? 'background:#3b82f6; color:#fff;' : 'color:#64748b;' }}">
                                        <input type="radio" name="attendance[{{ $student->id }}][status]" value="Sakit" {{ $status == 'Sakit' ? 'checked' : '' }} style="display:none;" onchange="updateRadioUI(this)">
                                        Sakit
                                    </label>
                                    <label style="cursor:pointer; padding:6px 12px; border-radius:6px; font-size:13px; font-weight:600; transition:0.2s; {{ $status == 'Alpa' ? 'background:#ef4444; color:#fff;' : 'color:#64748b;' }}">
                                        <input type="radio" name="attendance[{{ $student->id }}][status]" value="Alpa" {{ $status == 'Alpa' ? 'checked' : '' }} style="display:none;" onchange="updateRadioUI(this)">
                                        Alpa
                                    </label>
                                </div>
                            </td>
                            <td style="padding:16px 20px;">
                                <input type="text" name="attendance[{{ $student->id }}][note]" value="{{ $note }}" placeholder="Opsional..." style="width:100%; padding:8px 12px; border-radius:6px; border:1px solid #e2e8f0; outline:none; font-family:inherit; font-size:13px; color:#334155;">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div style="padding:20px; border-top:1px solid #f1f5f9; display:flex; justify-content:flex-end;">
                <button type="submit" style="background:#10b981; color:#fff; font-family:inherit; font-weight:600; font-size:14px; padding:12px 24px; border-radius:8px; border:none; cursor:pointer; display:flex; align-items:center; gap:8px;">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    Simpan Absensi
                </button>
            </div>
        </form>
    </div>

    <script>
        function updateRadioUI(input) {
            // Find all labels in the same group
            const group = input.closest('div').querySelectorAll('label');
            group.forEach(label => {
                label.style.background = 'transparent';
                label.style.color = '#64748b';
            });
            
            // Set style for selected
            const val = input.value;
            const label = input.closest('label');
            if(val === 'Hadir') { label.style.background = '#10b981'; label.style.color = '#fff'; }
            if(val === 'Izin') { label.style.background = '#f59e0b'; label.style.color = '#fff'; }
            if(val === 'Sakit') { label.style.background = '#3b82f6'; label.style.color = '#fff'; }
            if(val === 'Alpa') { label.style.background = '#ef4444'; label.style.color = '#fff'; }
        }
    </script>
    @elseif($selectedClass)
    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; padding:60px 20px; text-align:center;">
        <div style="color:#cbd5e1; margin-bottom:16px;">
            <svg width="64" height="64" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
        </div>
        <h3 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:18px; font-weight:700; color:#0f172a; margin-bottom:8px;">Belum Ada Siswa</h3>
        <p style="color:#64748b; font-size:14px;">Tidak ada data siswa ditemukan untuk kelas yang dipilih.</p>
    </div>
    @endif
</x-teacher-layout>
