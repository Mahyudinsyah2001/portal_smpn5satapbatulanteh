<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StudentRegistration;

class AdminPPDBController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Get all registrations ordered by latest
        $registrations = StudentRegistration::orderBy('created_at', 'desc')->paginate(15);
        return view('admin.ppdb.index', compact('registrations'));
    }

    /**
     * Update the status of a specific registration.
     */
    public function update(Request $request, StudentRegistration $registration)
    {
        $validated = $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $registration->update(['status' => $validated['status']]);

        $message = $validated['status'] == 'approved' 
            ? 'Pendaftaran siswa berhasil disetujui.' 
            : 'Pendaftaran siswa telah ditolak.';

        return redirect()->route('admin.ppdb.index')->with('success', $message);
    }
}
