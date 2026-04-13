<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Education;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EducationController extends Controller
{
    public function index()
    {
        $educations = Education::latest()->get();
        return view('admin.educations.index', compact('educations'));
    }

    public function create()
    {
        return view('admin.educations.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'degree' => 'required|string|max:255',
            'institution' => 'required|string|max:255',
            'start_year' => 'required|digits:4',
            'end_year' => 'nullable|digits:4',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->except('image');
        
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('educations', 'public');
        }

        Education::create($data);

        return redirect()->route('admin.educations.index')
            ->with('success', 'Pendidikan berhasil ditambahkan!');
    }

    public function edit(Education $education)
    {
        return view('admin.educations.edit', compact('education'));
    }

    public function update(Request $request, Education $education)
    {
        $request->validate([
            'degree' => 'required|string|max:255',
            'institution' => 'required|string|max:255',
            'start_year' => 'required|digits:4',
            'end_year' => 'nullable|digits:4',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        $data = $request->except('image');
        
        if ($request->hasFile('image')) {
            if ($education->image) {
                Storage::disk('public')->delete($education->image);
            }
            $data['image'] = $request->file('image')->store('educations', 'public');
        }

        $education->update($data);

        return redirect()->route('admin.educations.index')
            ->with('success', 'Pendidikan berhasil diupdate!');
    }

    public function destroy(Education $education)
    {
        if ($education->image) {
            Storage::disk('public')->delete($education->image);
        }
        $education->delete();

        return redirect()->route('admin.educations.index')
            ->with('success', 'Pendidikan berhasil dihapus!');
    }
}