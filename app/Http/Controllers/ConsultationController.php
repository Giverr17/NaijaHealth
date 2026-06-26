<?php
// app/Http/Controllers/ConsultationController.php

namespace App\Http\Controllers;

use App\Models\Consultation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ConsultationController extends Controller
{
    // Patient consultation history list
    public function index()
    {
        return view('dashboard.consultations.index');
    }

    // New consultation request form
    public function create()
    {
        return view('dashboard.consultations.create');
    }

    // Store handled by Livewire ConsultationCreate component
    public function store() {}

    // Show the conversation thread
    public function show(Consultation $consultation)
    {
        // Make sure only the patient who owns it can view
        abort_if($consultation->patient_id !== Auth::id(), 403);

        return view('dashboard.consultations.show', [
            'consultation' => $consultation
        ]);
    }
}