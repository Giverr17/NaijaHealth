<?php

use App\Http\Controllers\ConsultationController;
use App\Http\Controllers\DoctorConsultationController;
use App\Http\Controllers\LanguageController;
use App\Livewire\Auth\RegisterLabTechnician;
use App\Livewire\Lab\OrderLabTest;
use App\Livewire\Lab\PatientResults;
use App\Livewire\Lab\PendingTechnicians;
use App\Livewire\Lab\TechnicianQueue;
use App\Livewire\Lab\UploadResult;
use App\Livewire\Records\FindPatient;
use App\Livewire\Records\PendingAccessRequests;
use App\Livewire\Records\RequestAccess;
use App\Livewire\Records\ViewPatientHistory;
use Illuminate\Support\Facades\Route;
use App\Livewire\Auth\Login;
use App\Livewire\Auth\Register;
use App\Models\LabOrder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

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
    } elseif ($user->isLabTechnician()) {
        return redirect()->route('lab.queue');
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

// Laboratory — doctors order tests
Route::middleware(['auth', 'role:doctor', \App\Http\Middleware\EnsureDoctorIsVerified::class])->group(function () {
    Route::get('/lab/order', OrderLabTest::class)->name('lab.order');
});

// Laboratory — technicians process the queue
Route::middleware(['auth', 'role:lab_technician'])->group(function () {
    Route::get('/lab/queue', TechnicianQueue::class)->name('lab.queue');
    Route::get('/lab/upload/{order}', UploadResult::class)->name('lab.upload');
});

// Laboratory — patients view their results
Route::middleware(['auth', 'role:patient'])->group(function () {
    Route::get('/lab/results', PatientResults::class)->name('lab.results');
    Route::get('/lab/results/{order}', function (LabOrder $order) {
        abort_unless($order->patient_id === Auth::id(), 403);
        $order->load(['doctor', 'test', 'result.technician']);
        return view('lab.result-detail', ['order' => $order]);
    })->name('lab.results.show');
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

// ============================================================
// Lab Technician Registration (guest only)
// ============================================================
Route::middleware('guest')->get('/register/lab-technician', RegisterLabTechnician::class)->name('register.lab');

// ============================================================
// Lab Technician Verification — accessible by Admin OR Doctor
// (role check enforced in PendingTechnicians::mount())
// ============================================================
Route::middleware('auth')->get('/lab/verify-technicians', PendingTechnicians::class)->name('lab.verify');

// ============================================================
// Patient Record Access — Doctor side (verified doctors only)
// ============================================================
Route::middleware(['auth', 'role:doctor', \App\Http\Middleware\EnsureDoctorIsVerified::class])->group(function () {
    Route::get('/records/find', FindPatient::class)->name('records.find');
    Route::get('/records/request/{patient}', RequestAccess::class)->name('records.request');
    Route::get('/records/view/{patient}', ViewPatientHistory::class)->name('records.view');
});

// ============================================================
// Patient Record Access — Patient side
// ============================================================
Route::middleware(['auth', 'role:patient'])->group(function () {
    Route::get('/records/pending-requests', PendingAccessRequests::class)->name('records.pending');
});
