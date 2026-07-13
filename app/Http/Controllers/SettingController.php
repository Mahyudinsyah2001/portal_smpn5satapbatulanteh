<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SchoolProfile;

class SettingController extends Controller
{
    public function index()
    {
        $profile = SchoolProfile::first();
        if (!$profile) {
            $profile = new SchoolProfile([
                'name' => 'SMPN 5 SATAP BATULANTEH',
                'address' => 'Jl. Pendidikan No. 123, Kota Cerdas',
                'phone' => '021-1234567',
                'email' => 'info@smpn5satapbatulanteh.sch.id',
                'website' => 'www.smpn5satapbatulanteh.sch.id',
                'principal_name' => 'Budi Santoso, M.Pd',
                'principal_nip' => '198001012005011003'
            ]);
        }
        return view('settings.index', compact('profile'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string',
            'phone' => 'required|string|max:50',
            'email' => 'required|email|max:255',
            'website' => 'nullable|string|max:255',
            'principal_name' => 'required|string|max:255',
            'principal_nip' => 'nullable|string|max:50',
        ]);

        $profile = SchoolProfile::first();
        if ($profile) {
            $profile->update($validated);
        } else {
            SchoolProfile::create($validated);
        }

        return redirect()->route('settings.index')->with('success', 'Pengaturan sistem berhasil diperbarui.');
    }
}
