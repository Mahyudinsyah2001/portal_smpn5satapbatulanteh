<?php

namespace App\Http\Controllers;

use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class TeacherController extends Controller
{
    public function index()
    {
        $teachers = Teacher::with('user')->paginate(10);
        return view('teachers.index', compact('teachers'));
    }

    public function create()
    {
        return view('teachers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'nip' => 'nullable|string',
            'nuptk' => 'nullable|string',
            'phone' => 'nullable|string',
            'gender' => 'required|in:L,P',
            'address' => 'nullable|string',
            'subject_specialty' => 'nullable|string',
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);
            
            $user->assignRole('Guru');

            Teacher::create([
                'user_id' => $user->id,
                'nip' => $validated['nip'],
                'nuptk' => $validated['nuptk'],
                'phone' => $validated['phone'],
                'gender' => $validated['gender'],
                'address' => $validated['address'],
                'subject_specialty' => $validated['subject_specialty'],
            ]);
        });

        return redirect()->route('teachers.index')->with('success', 'Data Guru berhasil ditambahkan.');
    }

    public function show(Teacher $teacher)
    {
        return view('teachers.show', compact('teacher'));
    }

    public function edit(Teacher $teacher)
    {
        return view('teachers.edit', compact('teacher'));
    }

    public function update(Request $request, Teacher $teacher)
    {
        $validated = $request->validate([
            'name'             => 'required|string|max:255',
            'nip'              => 'nullable|string',
            'nuptk'            => 'nullable|string',
            'phone'            => 'nullable|string',
            'gender'           => 'required|in:L,P',
            'address'          => 'nullable|string',
            'subject_specialty'=> 'nullable|string',
        ]);

        $teacher->user->update(['name' => $validated['name']]);
        $teacher->update([
            'nip'              => $validated['nip'],
            'nuptk'            => $validated['nuptk'],
            'phone'            => $validated['phone'],
            'gender'           => $validated['gender'],
            'address'          => $validated['address'],
            'subject_specialty'=> $validated['subject_specialty'],
        ]);

        return redirect()->route('teachers.index')->with('success', 'Data Guru berhasil diperbarui.');
    }

    public function destroy(Teacher $teacher)
    {
        $teacher->user()->delete();
        $teacher->delete();
        return redirect()->route('teachers.index')->with('success', 'Guru berhasil dihapus.');
    }
}
