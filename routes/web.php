<?php

use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\DoctorConsultationController;
use App\Http\Controllers\LanguageController;
use Illuminate\Support\Facades\Route;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
// Public
Route::get('/', function () { return view('welcome'); })->name('home');
Route::post('/language', [LanguageController::class, 'switch'])
     ->name('language.switch');
// Auth (Livewire)
Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
    Route::get('/register', Register::class)->name('register');
});

// Logout
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/');
})->name('logout');

// Generic Redirect based on role
Route::middleware('auth')->get('/redirect', function () {
    $user = Auth::user();
    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    } elseif ($user->isDoctor()) {
        return redirect()->route('doctor.dashboard');
    }
    return redirect()->route('dashboard.index');
})->name('dashboard.redirect');

// --- Protected Routes ---

// Community User Dashboard
Route::middleware(['auth', 'role:patient'])->prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/', \App\Livewire\Dashboard\Index::class)->name('index');
    Route::get('/consultations', \App\Livewire\Dashboard\Consultations\Index::class)->name('consultations.index');
    Route::get('/consultations/create', \App\Livewire\Dashboard\Consultations\Create::class)->name('consultations.create');
    Route::get('/consultations/{consultation}', [ConsultationController::class, 'show'])->name('consultations.show');
    Route::get('/appointments', \App\Livewire\Dashboard\Appointments\Index::class)->name('appointments.index');
    Route::get('/appointments/create', \App\Livewire\Dashboard\Appointments\Create::class)->name('appointments.create');
    Route::get('/chatbot', \App\Livewire\Dashboard\Chatbot::class)->name('chatbot');
    Route::get('/profile', \App\Livewire\Dashboard\ProfileSettings::class)->name('profile');
});

// Publicly accessible Articles (Health Library)
Route::prefix('dashboard')->name('dashboard.')->group(function () {
    Route::get('/articles', \App\Livewire\Dashboard\Articles\Index::class)->name('articles.index');
    Route::get('/articles/{article:slug}', \App\Livewire\Dashboard\Articles\Show::class)->name('articles.show');
});

// Doctor Dashboard Routes
Route::middleware(['auth', 'role:doctor'])->prefix('doctor')->name('doctor.')->group(function () {
    
    // Unverified routes (Accessible by all doctors)
    Route::get('/verify', \App\Livewire\Doctor\Verification\Verify::class)->name('verify');
    Route::get('/verification/pending', \App\Livewire\Doctor\Verification\Pending::class)->name('verification.pending');
    Route::get('/verification/rejected', \App\Livewire\Doctor\Verification\Rejected::class)->name('verification.rejected');

    // Verified routes (Requires approved status)
    Route::middleware([\App\Http\Middleware\EnsureDoctorIsVerified::class])->group(function () {
        Route::get('/dashboard', function () { return view('doctor.dashboard'); })->name('dashboard');
        Route::get('/consultations', \App\Livewire\Doctor\Consultations\Index::class)->name('consultations');
        Route::get('/consultations/{consultation}', [DoctorConsultationController::class, 'show'])->name('consultations.show');
        Route::get('/appointments', \App\Livewire\Doctor\Appointments\Index::class)->name('appointments');

        // Article Management
        Route::get('/articles', \App\Livewire\Doctor\Articles\Index::class)->name('articles.index');
        Route::get('/articles/create', \App\Livewire\Doctor\Articles\Editor::class)->name('articles.create');
        Route::get('/articles/{article}/edit', \App\Livewire\Doctor\Articles\Editor::class)->name('articles.edit');
        
        Route::get('/profile', \App\Livewire\Dashboard\ProfileSettings::class)->name('profile');
    });
});

// Admin Dashboard
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', \App\Livewire\Admin\Dashboard::class)->name('dashboard');
    Route::get('/articles', \App\Livewire\Admin\Articles\Index::class)->name('articles');
    Route::get('/users', \App\Livewire\Admin\Users::class)->name('users');
    Route::get('/analytics', \App\Livewire\Admin\Analytics::class)->name('analytics');
    
    // Doctor Verification Management (Livewire)
    Route::get('/doctors/pending', \App\Livewire\Admin\Doctors\Pending::class)->name('doctors.pending');
    Route::get('/doctors/review/{verification}', \App\Livewire\Admin\Doctors\Review::class)->name('doctors.review');
});
