<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Portfolio;

class PortfolioController extends Controller
{
    public function index()
    {
        $portfolios = Portfolio::with('images')->latest()->paginate(9);
        
        return view('frontend.portfolio', compact('portfolios'));
    }
    
    public function show($id)
    {
        $portfolio = Portfolio::with('images')->findOrFail($id);
        
        return view('frontend.portfolio-show', compact('portfolio'));
    }
}