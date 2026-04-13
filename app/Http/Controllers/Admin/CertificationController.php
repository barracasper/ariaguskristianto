<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Certification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CertificationController extends Controller
{
    public function index()
    {
        $certifications = Certification::latest()->get();
        return view('admin.certifications.index', compact('certifications'));
    }

    public function create()
    {
        return view('admin.certifications.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'issuer' => 'required|string|max:255',
            'issued_date' => 'required|date',
            'expiry_date' => 'nullable|date|after:issued_date',
            'credential_id' => 'nullable|string|max:255',
            'certificate_image' => 'nullable|image|mimes:jpeg,png,jpg,pdf|max:2048'
        ]);

        $data = $request->except('certificate_image');
        
        if ($request->hasFile('certificate_image')) {
            $data['certificate_image'] = $request->file('certificate_image')->store('certifications', 'public');
        }

        Certification::create($data);

        return redirect()->route('admin.certifications.index')
            ->with('success', 'Sertifikasi berhasil ditambahkan!');
    }

    public function edit(Certification $certification)
    {
        return view('admin.certifications.edit', compact('certification'));
    }

    public function update(Request $request, Certification $certification)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'issuer' => 'required|string|max:255',
            'issued_date' => 'required|date',
            'expiry_date' => 'nullable|date|after:issued_date',
            'credential_id' => 'nullable|string|max:255',
            'certificate_image' => 'nullable|image|mimes:jpeg,png,jpg,pdf|max:2048'
        ]);

        $data = $request->except('certificate_image');
        
        if ($request->hasFile('certificate_image')) {
            if ($certification->certificate_image) {
                Storage::disk('public')->delete($certification->certificate_image);
            }
            $data['certificate_image'] = $request->file('certificate_image')->store('certifications', 'public');
        }

        $certification->update($data);

        return redirect()->route('admin.certifications.index')
            ->with('success', 'Sertifikasi berhasil diupdate!');
    }

    public function destroy(Certification $certification)
    {
        if ($certification->certificate_image) {
            Storage::disk('public')->delete($certification->certificate_image);
        }
        $certification->delete();

        return redirect()->route('admin.certifications.index')
            ->with('success', 'Sertifikasi berhasil dihapus!');
    }
}