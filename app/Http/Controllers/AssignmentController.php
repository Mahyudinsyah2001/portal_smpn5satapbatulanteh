<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Assignment;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class AssignmentController extends Controller
{
    public function index()
    {
        $query = Assignment::with(['teacher.user', 'subject', 'schoolClass'])->latest();
        
        $teacher = Teacher::where('user_id', Auth::id())->first();
        if ($teacher && !Auth::user()->hasRole('Admin')) {
            $query->where('teacher_id', $teacher->id);
        }

        $assignments = $query->paginate(15);
        return view('teacher.assignments.index', compact('assignments'));
    }

    public function create()
    {
        $subjects = Subject::all();
        $classes = SchoolClass::all();
        $teachers = Teacher::with('user')->get(); 
        
        return view('teacher.assignments.create', compact('subjects', 'classes', 'teachers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'subject_id' => 'required|exists:subjects,id',
            'school_class_id' => 'required|exists:school_classes,id',
            'teacher_id' => 'nullable|exists:teachers,id',
            'due_date' => 'required|date',
            'file' => 'nullable|file|max:10240', // max 10MB
        ]);

        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('assignments', 'public');
            $validated['file_path'] = $path;
        }

        if (empty($validated['teacher_id'])) {
            $teacher = Teacher::where('user_id', Auth::id())->first();
            if ($teacher) {
                $validated['teacher_id'] = $teacher->id;
            } else {
                return back()->withErrors(['teacher_id' => 'Anda bukan guru, harap pilih guru.']);
            }
        }
        
        unset($validated['file']);

        Assignment::create($validated);

        return redirect()->route('teacher.assignments.index')->with('success', 'Tugas berhasil dibuat.');
    }

    public function destroy(Assignment $assignment)
    {
        if ($assignment->file_path && Storage::disk('public')->exists($assignment->file_path)) {
            Storage::disk('public')->delete($assignment->file_path);
        }
        $assignment->delete();
        return redirect()->route('teacher.assignments.index')->with('success', 'Tugas berhasil dihapus.');
    }
}
