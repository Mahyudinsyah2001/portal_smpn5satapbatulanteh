<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Exports\StudentsExport;
use Maatwebsite\Excel\Facades\Excel;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with('user')->paginate(10);
        return view('students.index', compact('students'));
    }

    public function export()
    {
        return Excel::download(new StudentsExport, 'data_siswa_smpn5satap.xlsx');
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'email'          => 'required|string|email|max:255|unique:users',
            'password'       => 'required|string|min:8|confirmed',
            'nis'            => 'nullable|string|max:20',
            'nisn'           => 'nullable|string|max:20',
            'place_of_birth' => 'nullable|string|max:255',
            'date_of_birth'  => 'nullable|date',
            'gender'         => 'required|in:L,P',
            'address'        => 'nullable|string',
            'parent_name'    => 'nullable|string|max:255',
            'parent_phone'   => 'nullable|string|max:20',
            'enrollment_date'=> 'nullable|date',
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);
            $user->assignRole('Siswa');

            Student::create([
                'user_id'        => $user->id,
                'nis'            => $validated['nis'],
                'nisn'           => $validated['nisn'],
                'place_of_birth' => $validated['place_of_birth'],
                'date_of_birth'  => $validated['date_of_birth'],
                'gender'         => $validated['gender'],
                'address'        => $validated['address'],
                'parent_name'    => $validated['parent_name'],
                'parent_phone'   => $validated['parent_phone'],
                'enrollment_date'=> $validated['enrollment_date'],
            ]);
        });

        return redirect()->route('students.index')->with('success', 'Data Siswa berhasil ditambahkan.');
    }

    public function show(Student $student)
    {
        $student->load('user');
        return view('students.show', compact('student'));
    }

    public function edit(Student $student)
    {
        $student->load('user');
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'nis'            => 'nullable|string|max:20',
            'nisn'           => 'nullable|string|max:20',
            'place_of_birth' => 'nullable|string|max:255',
            'date_of_birth'  => 'nullable|date',
            'gender'         => 'required|in:L,P',
            'address'        => 'nullable|string',
            'parent_name'    => 'nullable|string|max:255',
            'parent_phone'   => 'nullable|string|max:20',
            'enrollment_date'=> 'nullable|date',
        ]);

        $student->user->update(['name' => $validated['name']]);
        $student->update([
            'nis'            => $validated['nis'],
            'nisn'           => $validated['nisn'],
            'place_of_birth' => $validated['place_of_birth'],
            'date_of_birth'  => $validated['date_of_birth'],
            'gender'         => $validated['gender'],
            'address'        => $validated['address'],
            'parent_name'    => $validated['parent_name'],
            'parent_phone'   => $validated['parent_phone'],
            'enrollment_date'=> $validated['enrollment_date'],
        ]);

        return redirect()->route('students.index')->with('success', 'Data Siswa berhasil diperbarui.');
    }

    public function destroy(Student $student)
    {
        $student->user()->delete();
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Data Siswa berhasil dihapus.');
    }
}
