<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\About;
use App\Models\Portfolio;

class HomeController extends Controller
{
    public function index()
    {
        $about = About::first();
        $portfolios = Portfolio::latest()->take(3)->get();
        
        return view('frontend.home', compact('about', 'portfolios'));
    }
}