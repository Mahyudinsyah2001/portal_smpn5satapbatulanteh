<x-teacher-layout>
    <div class="mb-8">
        <h1 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:24px; font-weight:800; color:#0f172a;">Input Nilai Siswa</h1>
        <p style="color:#64748b; font-size:14px; margin-top:4px;">Kelola nilai harian, UTS, dan UAS siswa untuk mata pelajaran Anda.</p>
    </div>

    @if(session('success'))
    <div style="background:#ecfdf5; border:1px solid #a7f3d0; color:#059669; padding:16px; border-radius:12px; margin-bottom:24px; font-size:14px; font-weight:600; display:flex; align-items:center; gap:12px;">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        {{ session('success') }}
    </div>
    @endif

    <!-- Filter -->
    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; box-shadow:0 4px 6px rgba(0,0,0,0.02); margin-bottom:24px; overflow:hidden;">
        <div style="padding:20px; border-bottom:1px solid #f1f5f9; font-weight:700; color:#0f172a;">Filter Data Nilai</div>
        <div style="padding:24px;">
            <form action="{{ route('teacher.grades') }}" method="GET" style="display:flex; gap:16px; flex-wrap:wrap; align-items:flex-end;">
                <div style="flex:1; min-width:180px;">
                    <label style="display:block; font-size:13px; font-weight:600; color:#475569; margin-bottom:8px;">Kelas</label>
                    <select name="class_id" required style="width:100%; padding:10px 14px; border-radius:8px; border:1px solid #cbd5e1; outline:none; font-family:inherit; font-size:14px; color:#334155; background:#fff;">
                        <option value="">-- Pilih Kelas --</option>
                        @foreach($classes as $class)
                            <option value="{{ $class->id }}" {{ $selectedClass == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="flex:1; min-width:180px;">
                    <label style="display:block; font-size:13px; font-weight:600; color:#475569; margin-bottom:8px;">Mata Pelajaran</label>
                    <select name="subject_id" required style="width:100%; padding:10px 14px; border-radius:8px; border:1px solid #cbd5e1; outline:none; font-family:inherit; font-size:14px; color:#334155; background:#fff;">
                        <option value="">-- Pilih Mapel --</option>
                        @foreach($subjects as $subject)
                            <option value="{{ $subject->id }}" {{ $selectedSubject == $subject->id ? 'selected' : '' }}>{{ $subject->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div style="flex:1; min-width:180px;">
                    <label style="display:block; font-size:13px; font-weight:600; color:#475569; margin-bottom:8px;">Tahun Ajaran</label>
                    <select name="academic_year_id" required style="width:100%; padding:10px 14px; border-radius:8px; border:1px solid #cbd5e1; outline:none; font-family:inherit; font-size:14px; color:#334155; background:#fff;">
                        <option value="">-- Pilih Tahun Ajaran --</option>
                        @foreach($academicYears as $year)
                            <option value="{{ $year->id }}" {{ $selectedYear == $year->id ? 'selected' : '' }}>{{ $year->name }} ({{ ucfirst($year->semester) }})</option>
                        @endforeach
                    </select>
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

    <!-- Tabel Nilai -->
    @if($selectedClass && $selectedSubject && $selectedYear && count($students) > 0)
    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; box-shadow:0 4px 6px rgba(0,0,0,0.02); overflow:hidden;">
        <form action="{{ route('teacher.grades.store') }}" method="POST">
            @csrf
            <input type="hidden" name="class_id" value="{{ $selectedClass }}">
            <input type="hidden" name="subject_id" value="{{ $selectedSubject }}">
            <input type="hidden" name="academic_year_id" value="{{ $selectedYear }}">
            
            <div style="padding:20px; border-bottom:1px solid #f1f5f9; display:flex; justify-content:space-between; align-items:center;">
                <div style="font-weight:700; color:#0f172a;">Data Nilai Siswa ({{ count($students) }} Siswa)</div>
                <div style="display:flex; gap:10px;">
                    <button type="button" onclick="calculateAllAverages()" style="background:#fff; border:1px solid #cbd5e1; color:#475569; font-family:inherit; font-weight:600; font-size:13px; padding:8px 16px; border-radius:6px; cursor:pointer; transition:0.2s;" onmouseover="this.style.background='#f8fafc';">
                        Hitung Rata-rata
                    </button>
                </div>
            </div>
            
            <div style="overflow-x:auto;">
                <table style="width:100%; border-collapse:collapse; text-align:left; min-width:800px;">
                    <thead>
                        <tr style="background:#f8fafc; border-bottom:1px solid #e2e8f0;">
                            <th style="padding:16px 20px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase; width:200px;">Siswa</th>
                            <th style="padding:16px 20px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase; text-align:center;">Nilai Harian (40%)</th>
                            <th style="padding:16px 20px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase; text-align:center;">UTS (30%)</th>
                            <th style="padding:16px 20px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase; text-align:center;">UAS (30%)</th>
                            <th style="padding:16px 20px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase; text-align:center;">Nilai Akhir</th>
                            <th style="padding:16px 20px; font-size:12px; font-weight:700; color:#64748b; text-transform:uppercase;">Catatan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $student)
                        @php
                            $grade = $existingGrades->get($student->id);
                        @endphp
                        <tr style="border-bottom:1px solid #f1f5f9;">
                            <td style="padding:16px 20px;">
                                <div style="font-weight:700; color:#0f172a; font-size:14px;">{{ $student->user->name ?? 'Anonim' }}</div>
                                <div style="color:#64748b; font-size:12px;">NISN: {{ $student->nisn }}</div>
                            </td>
                            <td style="padding:16px 20px; text-align:center;">
                                <input type="number" step="0.01" min="0" max="100" name="grades[{{ $student->id }}][daily_score]" value="{{ $grade->daily_score ?? '' }}" class="score-input" data-student="{{ $student->id }}" style="width:70px; padding:8px; border-radius:6px; border:1px solid #cbd5e1; outline:none; text-align:center; font-family:inherit; font-size:14px;">
                            </td>
                            <td style="padding:16px 20px; text-align:center;">
                                <input type="number" step="0.01" min="0" max="100" name="grades[{{ $student->id }}][midterm_score]" value="{{ $grade->midterm_score ?? '' }}" class="score-input" data-student="{{ $student->id }}" style="width:70px; padding:8px; border-radius:6px; border:1px solid #cbd5e1; outline:none; text-align:center; font-family:inherit; font-size:14px;">
                            </td>
                            <td style="padding:16px 20px; text-align:center;">
                                <input type="number" step="0.01" min="0" max="100" name="grades[{{ $student->id }}][final_score]" value="{{ $grade->final_score ?? '' }}" class="score-input" data-student="{{ $student->id }}" style="width:70px; padding:8px; border-radius:6px; border:1px solid #cbd5e1; outline:none; text-align:center; font-family:inherit; font-size:14px;">
                            </td>
                            <td style="padding:16px 20px; text-align:center;">
                                <input type="number" step="0.01" name="grades[{{ $student->id }}][average_score]" value="{{ $grade->average_score ?? '' }}" id="avg_{{ $student->id }}" readonly style="width:80px; padding:8px; border-radius:6px; border:1px solid #e2e8f0; background:#f8fafc; outline:none; text-align:center; font-family:inherit; font-size:14px; font-weight:700; color:#0f172a;">
                            </td>
                            <td style="padding:16px 20px;">
                                <input type="text" name="grades[{{ $student->id }}][note]" value="{{ $grade->note ?? '' }}" placeholder="Opsional..." style="width:100%; min-width:150px; padding:8px 12px; border-radius:6px; border:1px solid #cbd5e1; outline:none; font-family:inherit; font-size:13px;">
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div style="padding:20px; border-top:1px solid #f1f5f9; display:flex; justify-content:flex-end;">
                <button type="submit" style="background:#10b981; color:#fff; font-family:inherit; font-weight:600; font-size:14px; padding:12px 24px; border-radius:8px; border:none; cursor:pointer; display:flex; align-items:center; gap:8px; box-shadow:0 4px 6px rgba(16,185,129,0.2);">
                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                    Simpan Nilai
                </button>
            </div>
        </form>
    </div>

    <script>
        function calculateAllAverages() {
            const students = @json($students->pluck('id'));
            
            students.forEach(id => {
                const dailyInput = document.querySelector(`input[name="grades[${id}][daily_score]"]`).value;
                const midtermInput = document.querySelector(`input[name="grades[${id}][midterm_score]"]`).value;
                const finalInput = document.querySelector(`input[name="grades[${id}][final_score]"]`).value;
                
                const daily = dailyInput ? parseFloat(dailyInput) : 0;
                const midterm = midtermInput ? parseFloat(midtermInput) : 0;
                const final = finalInput ? parseFloat(finalInput) : 0;
                
                // Formula: 40% Daily + 30% Midterm + 30% Final
                let average = (daily * 0.4) + (midterm * 0.3) + (final * 0.3);
                
                if(dailyInput || midtermInput || finalInput) {
                    document.getElementById(`avg_${id}`).value = average.toFixed(2);
                }
            });
        }
    </script>
    @elseif($selectedClass || $selectedSubject || $selectedYear)
    <div style="background:#fff; border:1px solid #e2e8f0; border-radius:16px; padding:60px 20px; text-align:center;">
        <div style="color:#cbd5e1; margin-bottom:16px;">
            <svg width="64" height="64" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" style="margin:0 auto;"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
        </div>
        <h3 style="font-family:'Plus Jakarta Sans',sans-serif; font-size:18px; font-weight:700; color:#0f172a; margin-bottom:8px;">Data Tidak Ditemukan</h3>
        <p style="color:#64748b; font-size:14px;">Tidak ada data siswa atau parameter filter belum lengkap.</p>
    </div>
    @endif
</x-teacher-layout>
