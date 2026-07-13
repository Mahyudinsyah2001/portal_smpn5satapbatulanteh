<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\StudentRegistration;
use Illuminate\Support\Str;
use App\Services\WhatsAppService;

class PPDBController extends Controller
{
    public function index()
    {
        return view('ppdb.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'full_name' => 'required|string|max:255',
            'nisn' => 'nullable|string|max:20',
            'date_of_birth' => 'required|date',
            'place_of_birth' => 'required|string|max:255',
            'gender' => 'required|in:L,P',
            'address' => 'required|string',
            'parent_name' => 'required|string|max:255',
            'parent_phone' => 'required|string|max:20',
            'ijazah_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'kk_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'akta_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $validated['registration_number'] = 'PPDB-' . date('Y') . '-' . strtoupper(Str::random(5));
        $validated['status'] = 'pending';

        // Handle File Uploads
        if ($request->hasFile('ijazah_file')) {
            $validated['ijazah_file'] = $request->file('ijazah_file')->store('ppdb_documents', 'public');
        }
        if ($request->hasFile('kk_file')) {
            $validated['kk_file'] = $request->file('kk_file')->store('ppdb_documents', 'public');
        }
        if ($request->hasFile('akta_file')) {
            $validated['akta_file'] = $request->file('akta_file')->store('ppdb_documents', 'public');
        }

        StudentRegistration::create($validated);

        // Send simulated WhatsApp notification
        $waService = new WhatsAppService();
        $message = "Halo Bpk/Ibu {$validated['parent_name']},\n\nPendaftaran PPDB untuk ananda {$validated['full_name']} telah berhasil kami terima dengan nomor pendaftaran: {$validated['registration_number']}.\n\nMohon menunggu informasi validasi dari Admin SMPN 5 SATAP BATULANTEH.";
        $waService->sendMessage($validated['parent_phone'], $message);

        return redirect()->back()->with('success', 'Pendaftaran berhasil dikirim. Nomor Pendaftaran Anda: ' . $validated['registration_number']);
    }
}
