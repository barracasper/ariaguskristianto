<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Skill;
use App\Models\Certification;

class ResumeController extends Controller
{
    public function index()
    {
        $educations = Education::orderBy('start_year', 'desc')->get();
        $experiences = Experience::orderBy('start_date', 'desc')->get();
        $skills = Skill::orderBy('name')->get();
        $certifications = Certification::orderBy('issued_date', 'desc')->get();
        
        return view('frontend.resume', compact('educations', 'experiences', 'skills', 'certifications'));
    }
}