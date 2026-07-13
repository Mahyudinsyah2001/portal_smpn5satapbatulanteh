<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SchoolClass;
use App\Models\Teacher;
use App\Models\AcademicYear;

class SchoolClassController extends Controller
{
    public function index()
    {
        $classes = SchoolClass::with(['homeroomTeacher', 'academicYear'])->paginate(15);
        return view('school_classes.index', compact('classes'));
    }

    public function create()
    {
        $teachers = Teacher::with('user')->get();
        // If no academic years exist, create a default one in the database
        $academicYears = AcademicYear::all();
        
        if ($academicYears->isEmpty()) {
            $defaultYear = AcademicYear::create([
                'name' => '2025/2026',
                'is_active' => true
            ]);
            $academicYears = collect([$defaultYear]);
        }

        return view('school_classes.create', compact('teachers', 'academicYears'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'academic_year_id' => 'required|integer',
            'homeroom_teacher_id' => 'nullable|exists:teachers,id',
        ]);

        SchoolClass::create($validated);

        return redirect()->route('school_classes.index')->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function edit(SchoolClass $schoolClass)
    {
        $teachers = Teacher::with('user')->get();
        $academicYears = AcademicYear::all();
        if ($academicYears->isEmpty()) {
            $defaultYear = AcademicYear::create([
                'name' => '2025/2026',
                'is_active' => true
            ]);
            $academicYears = collect([$defaultYear]);
        }

        return view('school_classes.edit', compact('schoolClass', 'teachers', 'academicYears'));
    }

    public function update(Request $request, SchoolClass $schoolClass)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'academic_year_id' => 'required|integer',
            'homeroom_teacher_id' => 'nullable|exists:teachers,id',
        ]);

        $schoolClass->update($validated);

        return redirect()->route('school_classes.index')->with('success', 'Data kelas berhasil diperbarui.');
    }

    public function destroy(SchoolClass $schoolClass)
    {
        $schoolClass->delete();
        return redirect()->route('school_classes.index')->with('success', 'Kelas berhasil dihapus.');
    }
}
