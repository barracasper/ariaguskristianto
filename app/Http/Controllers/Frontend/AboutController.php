<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\SocialMedia;
use App\Models\Experience;
use App\Models\Skill;
use App\Models\Certification;
use App\Models\Education;

class AboutController extends Controller
{
    public function index()
    {
        // Data profil
        $about = About::first();
        
        // Data sosial media
        $socialMedia = SocialMedia::all();
        
        // Data pengalaman - TAMPILKAN SEMUA (tidak dibatasi)
        $experiences = Experience::orderBy('start_date', 'desc')->get();  // ← Diubah jadi getAll
        
        // Data skills (6 terbaru untuk ditampilkan)
        $skills = Skill::latest()->take(6)->get();
        
        // Data sertifikasi (semua)
        $certifications = Certification::orderBy('issued_date', 'desc')->get();
        
        // Data pendidikan (semua, diurutkan dari terbaru)
        $educations = Education::orderBy('start_year', 'desc')->get();
        
        // Statistik
        $stats = [
            'years_experience' => 8,
            'projects_completed' => 120,
            'happy_clients' => 95,
            'certifications_count' => Certification::count(),
        ];
        
        return view('frontend.about', compact(
            'about', 
            'socialMedia', 
            'experiences', 
            'skills', 
            'certifications',
            'educations',
            'stats'
        ));
    }
    
    public function downloadCv()
    {
        $about = About::first();
        
        if ($about && $about->cv_file) {
            $filePath = storage_path('app/public/' . $about->cv_file);
            
            if (file_exists($filePath)) {
                return response()->download($filePath);
            }
        }
        
        return redirect()->back()->with('error', 'CV file not found.');
    }
}