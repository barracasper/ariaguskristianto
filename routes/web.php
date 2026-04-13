<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\AboutController;
use App\Http\Controllers\Frontend\ResumeController;
use App\Http\Controllers\Frontend\PortfolioController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EducationController;
use App\Http\Controllers\Admin\ExperienceController;
use App\Http\Controllers\Admin\SkillController;
use App\Http\Controllers\Admin\CertificationController;
use App\Http\Controllers\Admin\PortfolioController as AdminPortfolioController;
use App\Http\Controllers\Admin\AboutController as AdminAboutController;
use App\Http\Controllers\Admin\ContactMessageController;
use App\Http\Middleware\AdminMiddleware;

// ============================================
// FRONTEND ROUTES
// ============================================
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [AboutController::class, 'index'])->name('about');
Route::get('/resume', [ResumeController::class, 'index'])->name('resume');
Route::get('/portfolio', [PortfolioController::class, 'index'])->name('portfolio');
Route::get('/portfolio/{id}', [PortfolioController::class, 'show'])->name('portfolio.show');
Route::get('/contact', [ContactController::class, 'index'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');
Route::get('/download-cv', [AboutController::class, 'downloadCv'])->name('download.cv');

// ============================================
// AUTHENTICATION ROUTES
// ============================================
Route::middleware('guest')->group(function () {
    Route::get('/login', function () {
        return view('auth.login');
    })->name('login');
    
    Route::post('/login', function (\Illuminate\Http\Request $request) {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
        
        if (\Illuminate\Support\Facades\Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/admin/dashboard');
        }
        
        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    });
});

// Logout route
Route::post('/logout', function (\Illuminate\Http\Request $request) {
    \Illuminate\Support\Facades\Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');

// ============================================
// ADMIN ROUTES (Protected)
// ============================================
Route::middleware(['auth', AdminMiddleware::class])->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // ========================================
    // Education Routes (CRUD)
    // ========================================
    Route::prefix('educations')->name('educations.')->group(function () {
        Route::get('/', [EducationController::class, 'index'])->name('index');
        Route::get('/create', [EducationController::class, 'create'])->name('create');
        Route::post('/', [EducationController::class, 'store'])->name('store');
        Route::get('/{education}/edit', [EducationController::class, 'edit'])->name('edit');
        Route::put('/{education}', [EducationController::class, 'update'])->name('update');
        Route::delete('/{education}', [EducationController::class, 'destroy'])->name('destroy');
    });
    
    // Alternative: Gunakan resource (lebih ringkas)
    // Route::resource('/educations', EducationController::class);
    
    // ========================================
    // Experience Routes (CRUD)
    // ========================================
    Route::prefix('experiences')->name('experiences.')->group(function () {
        Route::get('/', [ExperienceController::class, 'index'])->name('index');
        Route::get('/create', [ExperienceController::class, 'create'])->name('create');
        Route::post('/', [ExperienceController::class, 'store'])->name('store');
        Route::get('/{experience}/edit', [ExperienceController::class, 'edit'])->name('edit');
        Route::put('/{experience}', [ExperienceController::class, 'update'])->name('update');
        Route::delete('/{experience}', [ExperienceController::class, 'destroy'])->name('destroy');
    });
    
    // ========================================
    // Skills Routes (CRUD)
    // ========================================
    Route::prefix('skills')->name('skills.')->group(function () {
        Route::get('/', [SkillController::class, 'index'])->name('index');
        Route::get('/create', [SkillController::class, 'create'])->name('create');
        Route::post('/', [SkillController::class, 'store'])->name('store');
        Route::get('/{skill}/edit', [SkillController::class, 'edit'])->name('edit');
        Route::put('/{skill}', [SkillController::class, 'update'])->name('update');
        Route::delete('/{skill}', [SkillController::class, 'destroy'])->name('destroy');
    });
    
    // ========================================
    // Certifications Routes (CRUD)
    // ========================================
    Route::prefix('certifications')->name('certifications.')->group(function () {
        Route::get('/', [CertificationController::class, 'index'])->name('index');
        Route::get('/create', [CertificationController::class, 'create'])->name('create');
        Route::post('/', [CertificationController::class, 'store'])->name('store');
        Route::get('/{certification}/edit', [CertificationController::class, 'edit'])->name('edit');
        Route::put('/{certification}', [CertificationController::class, 'update'])->name('update');
        Route::delete('/{certification}', [CertificationController::class, 'destroy'])->name('destroy');
    });
    
    // ========================================
    // Portfolios Routes (CRUD)
    // ========================================
    Route::prefix('portfolios')->name('portfolios.')->group(function () {
        Route::get('/', [AdminPortfolioController::class, 'index'])->name('index');
        Route::get('/create', [AdminPortfolioController::class, 'create'])->name('create');
        Route::post('/', [AdminPortfolioController::class, 'store'])->name('store');
        Route::get('/{portfolio}/edit', [AdminPortfolioController::class, 'edit'])->name('edit');
        Route::put('/{portfolio}', [AdminPortfolioController::class, 'update'])->name('update');
        Route::delete('/{portfolio}', [AdminPortfolioController::class, 'destroy'])->name('destroy');
        Route::delete('/portfolio-images/{id}', [AdminPortfolioController::class, 'deleteImage'])->name('deleteImage');
    });
    
    // ========================================
    // About/Profile Routes
    // ========================================
    Route::prefix('about')->name('about.')->group(function () {
        Route::get('/edit', [AdminAboutController::class, 'edit'])->name('edit');
        Route::put('/update', [AdminAboutController::class, 'update'])->name('update');
    });
    
    // ========================================
    // Messages Routes
    // ========================================
    Route::prefix('messages')->name('messages.')->group(function () {
        Route::get('/', [ContactMessageController::class, 'index'])->name('index');
        Route::get('/{message}', [ContactMessageController::class, 'show'])->name('show');
        Route::post('/{message}/mark-read', [ContactMessageController::class, 'markAsRead'])->name('mark-read');
        Route::delete('/{message}', [ContactMessageController::class, 'destroy'])->name('destroy');
    });
});