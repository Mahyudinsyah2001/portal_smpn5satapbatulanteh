<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SchoolClass;
use App\Models\Assignment;
use App\Models\StudentSubmission;
use App\Models\Teacher;
use App\Models\Schedule;
use App\Models\Student;
use App\Models\Attendance;
use App\Models\Grade;
use App\Models\AcademicYear;
use App\Models\ClassAnnouncement;
use App\Models\ClassDiscussion;
use Illuminate\Support\Facades\Hash;

class TeacherPortalController extends Controller
{
    private function getTeacher()
    {
        return Teacher::firstOrCreate(
            ['user_id' => auth()->id()],
            ['nip' => '-', 'phone' => '-', 'gender' => 'L', 'address' => '-']
        );
    }

    private function getIndonesianDay($englishDay)
    {
        $days = [
            'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu',
            'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu', 'Sunday' => 'Minggu',
        ];
        return $days[$englishDay] ?? $englishDay;
    }

    public function dashboard()
    {
        $teacher = $this->getTeacher();
        $totalClasses = Schedule::where('teacher_id', $teacher->id)->distinct('school_class_id')->count('school_class_id');
        $schedulesToday = Schedule::where('teacher_id', $teacher->id)
                            ->where('day', $this->getIndonesianDay(date('l')))
                            ->with(['schoolClass', 'subject'])->orderBy('start_time')->get();
        $pendingSubmissions = StudentSubmission::whereHas('assignment', function($q) use ($teacher) {
            $q->where('teacher_id', $teacher->id);
        })->whereNull('grade')->count();
        return view('teacher.dashboard', compact('teacher', 'totalClasses', 'schedulesToday', 'pendingSubmissions'));
    }

    public function profile()
    {
        $user = auth()->user();
        $teacher = $this->getTeacher();
        return view('teacher.profile', compact('user', 'teacher'));
    }

    public function schedule()
    {
        $teacher = $this->getTeacher();
        $schedules = Schedule::where('teacher_id', $teacher->id)
            ->with(['schoolClass', 'subject'])
            ->orderByRaw("FIELD(day, 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu')")
            ->orderBy('start_time')->get()->groupBy('day');
        return view('teacher.schedule', compact('schedules'));
    }

    public function attendance(Request $request)
    {
        $teacher = $this->getTeacher();
        $classes = SchoolClass::all();
        $selectedClass = $request->get('class_id');
        $selectedDate = $request->get('date', date('Y-m-d'));
        $students = $existingAttendances = [];
        if ($selectedClass) {
            $students = Student::where('school_class_id', $selectedClass)->with('user')->get();
            $existingAttendances = Attendance::where('school_class_id', $selectedClass)
                ->where('date', $selectedDate)->get()->keyBy('student_id');
        }
        return view('teacher.attendance', compact('classes', 'selectedClass', 'selectedDate', 'students', 'existingAttendances', 'teacher'));
    }

    public function storeAttendance(Request $request)
    {
        $request->validate(['class_id' => 'required', 'date' => 'required|date', 'attendance' => 'required|array']);
        $teacher = $this->getTeacher();
        foreach ($request->attendance as $studentId => $data) {
            Attendance::updateOrCreate(
                ['student_id' => $studentId, 'school_class_id' => $request->class_id, 'date' => $request->date],
                ['teacher_id' => $teacher->id, 'status' => $data['status'], 'note' => $data['note'] ?? null]
            );
        }
        return back()->with('success', 'Absensi berhasil disimpan.');
    }

    public function grades(Request $request)
    {
        $classes = SchoolClass::all();
        $subjects = \App\Models\Subject::all();
        $academicYears = AcademicYear::all();
        $selectedClass = $request->get('class_id');
        $selectedSubject = $request->get('subject_id');
        $selectedYear = $request->get('academic_year_id');
        $students = $existingGrades = [];
        if ($selectedClass && $selectedSubject && $selectedYear) {
            $students = Student::where('school_class_id', $selectedClass)->with('user')->get();
            $existingGrades = Grade::where('subject_id', $selectedSubject)
                ->where('academic_year_id', $selectedYear)
                ->whereIn('student_id', $students->pluck('id'))->get()->keyBy('student_id');
        }
        return view('teacher.grades', compact('classes', 'subjects', 'academicYears', 'selectedClass', 'selectedSubject', 'selectedYear', 'students', 'existingGrades'));
    }

    public function storeGrades(Request $request)
    {
        $request->validate(['class_id' => 'required', 'subject_id' => 'required', 'academic_year_id' => 'required', 'grades' => 'required|array']);
        foreach ($request->grades as $studentId => $data) {
            Grade::updateOrCreate(
                ['student_id' => $studentId, 'subject_id' => $request->subject_id, 'academic_year_id' => $request->academic_year_id],
                [
                    'daily_score'   => $data['daily_score'] ?? null,
                    'midterm_score' => $data['midterm_score'] ?? null,
                    'final_score'   => $data['final_score'] ?? null,
                    'average_score' => $data['average_score'] ?? null,
                    'note'          => $data['note'] ?? null,
                ]
            );
        }
        return back()->with('success', 'Nilai berhasil disimpan.');
    }

    public function submissions()
    {
        $teacher = $this->getTeacher();
        $submissions = StudentSubmission::whereHas('assignment', fn($q) => $q->where('teacher_id', $teacher->id))
            ->with(['assignment.subject', 'assignment.schoolClass', 'student.user'])->latest()->paginate(20);
        return view('teacher.submissions', compact('submissions'));
    }

    public function gradeSubmission(Request $request, StudentSubmission $submission)
    {
        $request->validate(['grade' => 'required|numeric|min:0|max:100', 'feedback' => 'nullable|string']);
        $submission->update(['grade' => $request->grade, 'feedback' => $request->feedback]);
        return back()->with('success', 'Nilai tugas berhasil disimpan.');
    }

    public function announcements(Request $request)
    {
        $teacher = $this->getTeacher();
        $classes = SchoolClass::all();
        $selectedClass = $request->get('class_id');
        $announcements = ClassAnnouncement::where('teacher_id', $teacher->id)
            ->when($selectedClass, fn($q) => $q->where('school_class_id', $selectedClass))
            ->with('schoolClass')->latest()->get();
        return view('teacher.announcements', compact('classes', 'selectedClass', 'announcements', 'teacher'));
    }

    public function storeAnnouncement(Request $request)
    {
        $request->validate(['school_class_id' => 'required', 'title' => 'required|string|max:255', 'content' => 'required|string']);
        $teacher = $this->getTeacher();
        ClassAnnouncement::create(['school_class_id' => $request->school_class_id, 'teacher_id' => $teacher->id, 'title' => $request->title, 'content' => $request->content]);
        return back()->with('success', 'Pengumuman berhasil dipublikasikan.');
    }

    public function deleteAnnouncement(ClassAnnouncement $announcement)
    {
        $announcement->delete();
        return back()->with('success', 'Pengumuman dihapus.');
    }

    public function discussions(Request $request)
    {
        $classes = SchoolClass::all();
        $selectedClass = $request->get('class_id');
        $discussions = [];
        if ($selectedClass) {
            $discussions = ClassDiscussion::where('school_class_id', $selectedClass)->with('user')->oldest()->get();
        }
        return view('teacher.discussions', compact('classes', 'selectedClass', 'discussions'));
    }

    public function storeDiscussion(Request $request)
    {
        $request->validate(['school_class_id' => 'required', 'message' => 'required|string']);
        ClassDiscussion::create(['school_class_id' => $request->school_class_id, 'user_id' => auth()->id(), 'message' => $request->message]);
        return back()->with('success', 'Pesan terkirim.');
    }

    public function reportGrades(Request $request)
    {
        $classes = SchoolClass::all();
        $subjects = \App\Models\Subject::all();
        $academicYears = AcademicYear::all();
        $selectedClass = $request->get('class_id');
        $selectedSubject = $request->get('subject_id');
        $selectedYear = $request->get('academic_year_id');
        $students = $grades = [];
        if ($selectedClass && $selectedSubject && $selectedYear) {
            $students = Student::where('school_class_id', $selectedClass)->with('user')->get();
            $grades = Grade::where('subject_id', $selectedSubject)
                ->where('academic_year_id', $selectedYear)
                ->whereIn('student_id', $students->pluck('id'))->get()->keyBy('student_id');
        }
        return view('teacher.reports.grades', compact('classes', 'subjects', 'academicYears', 'selectedClass', 'selectedSubject', 'selectedYear', 'students', 'grades'));
    }

    public function reportAttendance(Request $request)
    {
        $classes = SchoolClass::all();
        $selectedClass = $request->get('class_id');
        $month = $request->get('month', date('m'));
        $year = $request->get('year', date('Y'));
        $students = $attendanceSummary = [];
        if ($selectedClass) {
            $students = Student::where('school_class_id', $selectedClass)->with('user')->get();
            foreach ($students as $student) {
                $records = Attendance::where('student_id', $student->id)
                    ->where('school_class_id', $selectedClass)
                    ->whereMonth('date', $month)->whereYear('date', $year)->get();
                $attendanceSummary[$student->id] = [
                    'Hadir' => $records->where('status', 'Hadir')->count(),
                    'Izin'  => $records->where('status', 'Izin')->count(),
                    'Sakit' => $records->where('status', 'Sakit')->count(),
                    'Alpa'  => $records->where('status', 'Alpa')->count(),
                    'total' => $records->count(),
                ];
            }
        }
        return view('teacher.reports.attendance', compact('classes', 'selectedClass', 'month', 'year', 'students', 'attendanceSummary'));
    }

    public function password()
    {
        return view('teacher.password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password'      => 'required',
            'password'              => 'required|min:8|confirmed',
            'password_confirmation' => 'required',
        ]);
        if (!Hash::check($request->current_password, auth()->user()->password)) {
            return back()->withErrors(['current_password' => 'Password lama tidak sesuai.']);
        }
        auth()->user()->update(['password' => Hash::make($request->password)]);
        return back()->with('success', 'Password berhasil diubah.');
    }
}
