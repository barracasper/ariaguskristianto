<?php

namespace App\Http\Controllers\Admin;  // ← Pastikan namespace-nya Admin

use App\Http\Controllers\Controller;
use App\Models\About;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AboutController extends Controller  // ← Nama class AboutController
{
    public function edit()
    {
        $about = About::first();
        return view('admin.about.edit', compact('about'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'full_name' => 'required|string|max:255',
            'job_title' => 'required|string|max:255',
            'description' => 'required|string',
            'email' => 'nullable|email',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string',
            'profile_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'cv_file' => 'nullable|file|mimes:pdf|max:5120'
        ]);

        $about = About::first();
        
        if (!$about) {
            $about = new About();
        }

        $data = $request->except(['profile_image', 'cv_file']);
        
        if ($request->hasFile('profile_image')) {
            if ($about->profile_image) {
                Storage::disk('public')->delete($about->profile_image);
            }
            $data['profile_image'] = $request->file('profile_image')->store('about', 'public');
        }
        
        if ($request->hasFile('cv_file')) {
            if ($about->cv_file) {
                Storage::disk('public')->delete($about->cv_file);
            }
            $data['cv_file'] = $request->file('cv_file')->store('cv', 'public');
        }

        $about->fill($data);
        $about->save();

        return redirect()->route('admin.about.edit')
            ->with('success', 'Profil berhasil diupdate!');
    }
}