<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LearningMaterial;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;

class LearningMaterialController extends Controller
{
    public function index()
    {
        // Admin sees all, Teacher sees their own (if we implement roles, for now we just show all or filter by teacher if they are a teacher)
        $query = LearningMaterial::with(['teacher.user', 'subject', 'schoolClass'])->latest();
        
        // Simple role check based on name/email or if Teacher record exists for them
        $teacher = Teacher::where('user_id', Auth::id())->first();
        if ($teacher && !Auth::user()->hasRole('Admin')) {
            $query->where('teacher_id', $teacher->id);
        }

        $materials = $query->paginate(15);
        return view('teacher.materials.index', compact('materials'));
    }

    public function create()
    {
        $subjects = Subject::all();
        $classes = SchoolClass::all();
        // Allow choosing teacher if Admin, else default to current teacher
        $teachers = Teacher::with('user')->get(); 
        
        return view('teacher.materials.create', compact('subjects', 'classes', 'teachers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'subject_id' => 'required|exists:subjects,id',
            'school_class_id' => 'required|exists:school_classes,id',
            'teacher_id' => 'nullable|exists:teachers,id',
            'file' => 'required|file|max:10240', // max 10MB
        ]);

        if ($request->hasFile('file')) {
            $path = $request->file('file')->store('materials', 'public');
            $validated['file_path'] = $path;
        }

        // Auto-assign teacher if not provided (i.e., teacher is uploading)
        if (empty($validated['teacher_id'])) {
            $teacher = Teacher::where('user_id', Auth::id())->first();
            if ($teacher) {
                $validated['teacher_id'] = $teacher->id;
            } else {
                return back()->withErrors(['teacher_id' => 'Anda bukan guru, harap pilih guru.']);
            }
        }
        
        unset($validated['file']); // remove file from array before create

        LearningMaterial::create($validated);

        return redirect()->route('teacher.materials.index')->with('success', 'Materi pelajaran berhasil diunggah.');
    }

    public function destroy(LearningMaterial $material)
    {
        if (Storage::disk('public')->exists($material->file_path)) {
            Storage::disk('public')->delete($material->file_path);
        }
        $material->delete();
        return redirect()->route('teacher.materials.index')->with('success', 'Materi berhasil dihapus.');
    }
}
