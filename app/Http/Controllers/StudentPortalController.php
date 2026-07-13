<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\Student;
use App\Models\LearningMaterial;
use App\Models\Assignment;
use App\Models\Schedule;
use App\Models\Attendance;
use App\Models\Grade;
use App\Models\ClassAnnouncement;
use App\Models\StudentSubmission;

class StudentPortalController extends Controller
{
    private function getStudent()
    {
        return Student::with(['user', 'schoolClass.academicYear'])
            ->where('user_id', Auth::id())
            ->first();
    }

    public function dashboard()
    {
        $student = $this->getStudent();

        if (!$student || !$student->school_class_id) {
            $materialsCount   = 0;
            $assignmentsCount = 0;
            $recentAssignments = collect();
            return view('student.dashboard', compact('student', 'materialsCount', 'assignmentsCount', 'recentAssignments'));
        }

        $materialsCount = LearningMaterial::where('school_class_id', $student->school_class_id)->count();

        $assignmentsQuery  = Assignment::where('school_class_id', $student->school_class_id);
        $assignmentsCount  = $assignmentsQuery->count();
        $recentAssignments = Assignment::with(['subject', 'teacher.user'])
            ->where('school_class_id', $student->school_class_id)
            ->latest()
            ->take(3)
            ->get();

        return view('student.dashboard', compact('student', 'materialsCount', 'assignmentsCount', 'recentAssignments'));
    }

    public function materials()
    {
        $student = $this->getStudent();

        if (!$student || !$student->school_class_id) {
            $materials = collect();
            return view('student.materials', compact('materials'));
        }

        $materials = LearningMaterial::with(['teacher.user', 'subject'])
            ->where('school_class_id', $student->school_class_id)
            ->latest()
            ->paginate(12);

        return view('student.materials', compact('materials'));
    }

    public function assignments()
    {
        $student = $this->getStudent();

        if (!$student || !$student->school_class_id) {
            $assignments = collect();
            return view('student.assignments', compact('assignments'));
        }

        $assignments = Assignment::with(['teacher.user', 'subject'])
            ->where('school_class_id', $student->school_class_id)
            ->latest()
            ->paginate(12);

        return view('student.assignments', compact('assignments'));
    }

    public function profile()
    {
        $student = $this->getStudent();
        return view('student.profile', compact('student'));
    }

    public function announcements()
    {
        $student = $this->getStudent();

        $announcements = collect();
        if ($student && $student->school_class_id) {
            $announcements = ClassAnnouncement::with(['teacher.user'])
                ->where('school_class_id', $student->school_class_id)
                ->latest()
                ->get();
        }

        return view('student.announcements', compact('announcements'));
    }

    public function schedule()
    {
        $student = $this->getStudent();

        $schedules = collect();
        if ($student && $student->school_class_id) {
            $schedules = Schedule::with(['subject', 'teacher.user'])
                ->where('school_class_id', $student->school_class_id)
                ->orderByRaw("FIELD(day, 'Senin','Selasa','Rabu','Kamis','Jumat','Sabtu')")
                ->orderBy('start_time')
                ->get();
        }

        return view('student.schedule', compact('schedules'));
    }

    public function attendance()
    {
        $student = $this->getStudent();

        $attendances = collect();
        if ($student) {
            $attendances = Attendance::where('student_id', $student->id)
                ->orderBy('date', 'desc')
                ->get();
        }

        return view('student.attendance', compact('attendances'));
    }

    public function grades()
    {
        $student = $this->getStudent();

        $grades = collect();
        if ($student) {
            $grades = Grade::with(['subject', 'academicYear'])
                ->where('student_id', $student->id)
                ->get()
                ->groupBy(fn($g) => $g->subject->name ?? 'Lainnya');
        }

        return view('student.grades', compact('grades'));
    }

    public function submitAssignment(Assignment $assignment)
    {
        $student = $this->getStudent();
        $submission = StudentSubmission::where('assignment_id', $assignment->id)
            ->where('student_id', optional($student)->id)
            ->first();

        return view('student.assignment-submit', compact('assignment', 'submission'));
    }

    public function storeSubmission(Request $request, Assignment $assignment)
    {
        $student = $this->getStudent();

        if (!$student) {
            return back()->withErrors(['error' => 'Data siswa tidak ditemukan.']);
        }

        $request->validate([
            'notes'  => 'nullable|string',
            'file'   => 'required|file|max:20480',
        ]);

        $path = $request->file('file')->store('submissions', 'public');

        StudentSubmission::updateOrCreate(
            ['assignment_id' => $assignment->id, 'student_id' => $student->id],
            ['file_path' => $path, 'notes' => $request->notes]
        );

        return redirect()->route('student.assignments')->with('success', 'Tugas berhasil dikumpulkan!');
    }

    public function calendar()
    {
        return view('student.calendar');
    }

    public function billing()
    {
        $billings = collect();
        return view('student.billing', compact('billings'));
    }

    public function payments()
    {
        $payments = collect();
        return view('student.payments', compact('payments'));
    }

    public function password()
    {
        return view('student.password');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password'      => 'required',
            'password'              => 'required|min:8|confirmed',
            'password_confirmation' => 'required',
        ]);

        if (!Hash::check($request->current_password, Auth::user()->password)) {
            return back()->withErrors(['current_password' => 'Password lama tidak sesuai.']);
        }

        Auth::user()->update(['password' => Hash::make($request->password)]);
        return back()->with('success', 'Password berhasil diubah.');
    }
}
