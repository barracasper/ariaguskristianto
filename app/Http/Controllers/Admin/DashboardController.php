<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Education;
use App\Models\Experience;
use App\Models\Portfolio;
use App\Models\Contact;
use App\Models\User;
use App\Models\Certification;
use App\Models\Skill;

class DashboardController extends Controller
{
    public function index()
    {
        // Gunakan try-catch untuk menghindari error jika tabel belum ada
        try {
            $totalEducations = Education::count();
        } catch (\Exception $e) {
            $totalEducations = 0;
        }
        
        try {
            $totalExperiences = Experience::count();
        } catch (\Exception $e) {
            $totalExperiences = 0;
        }
        
        try {
            $totalPortfolios = Portfolio::count();
        } catch (\Exception $e) {
            $totalPortfolios = 0;
        }
        
        try {
            $totalMessages = Contact::count();
        } catch (\Exception $e) {
            $totalMessages = 0;
        }
        
        try {
            $totalUsers = User::count();
        } catch (\Exception $e) {
            $totalUsers = 0;
        }
        
        try {
            $totalSkills = Skill::count();
        } catch (\Exception $e) {
            $totalSkills = 0;
        }
        
        try {
            $totalCertifications = Certification::count();
        } catch (\Exception $e) {
            $totalCertifications = 0;
        }
        
        return view('admin.dashboard', compact(
            'totalEducations', 'totalExperiences', 'totalPortfolios',
            'totalMessages', 'totalUsers', 'totalSkills', 'totalCertifications'
        ));
    }
}