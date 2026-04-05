<?php

namespace App\Http\Controllers;

use App\Models\CertificateSetting;
use App\Models\Kelas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CertificateSettingController extends Controller
{
    public function edit()
    {
        $setting = CertificateSetting::current();
        $modules = Kelas::orderBy('order')->get();

        return view('dosen.certificate_settings.edit', compact('setting', 'modules'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'dosen_name' => 'required|string|max:255',
            'cert_number_prefix' => 'required|string|max:100',
            'signature' => 'nullable|image|mimes:png,jpg,jpeg|max:2048',
            'learning_hours' => 'required|array',
            'learning_hours.*' => 'required|integer|min:1',
        ]);

        $setting = CertificateSetting::current();
        $setting->dosen_name = $request->dosen_name;
        $setting->cert_number_prefix = $request->cert_number_prefix;

        // Handle signature upload
        if ($request->hasFile('signature')) {
            // Delete old signature if exists
            if ($setting->signature_path && Storage::disk('public')->exists($setting->signature_path)) {
                Storage::disk('public')->delete($setting->signature_path);
            }
            $setting->signature_path = $request->file('signature')->store('signatures', 'public');
        }

        $setting->save();

        // Update learning hours for each module
        foreach ($request->learning_hours as $kelasId => $hours) {
            Kelas::where('id', $kelasId)->update(['learning_hours' => $hours]);
        }

        return back()->with('success', 'Pengaturan sertifikat berhasil disimpan!');
    }

    public function preview()
    {
        $setting = CertificateSetting::current();
        $modules = Kelas::orderBy('order')->get();

        // Dummy data for preview
        $previewData = [
            'student_name' => 'Ahmad Mahasiswa Contoh',
            'certificate_number' => $setting->cert_number_prefix . date('Y') . '/0001',
            'issued_at' => now(),
            'dosen_name' => $setting->dosen_name ?? 'Nama Dosen',
            'signature_path' => $setting->signature_path,
            'modules' => $modules->map(function ($mod) {
                return [
                    'name' => $mod->name,
                    'learning_hours' => $mod->learning_hours ?? 0,
                    'score' => rand(75, 95), // dummy score for preview
                ];
            })->toArray(),
        ];

        return view('mahasiswa.certificates.global_print', [
            'isPreview' => true,
            'previewData' => $previewData,
            'cert' => null,
        ]);
    }
}
