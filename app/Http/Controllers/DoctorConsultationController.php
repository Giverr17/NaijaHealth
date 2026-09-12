<?php
// app/Http/Controllers/DoctorConsultationController.php

namespace App\Http\Controllers;

use App\Models\Consultation;
use Illuminate\Support\Facades\Auth;

class DoctorConsultationController extends Controller
{
    // Doctor's patient queue
    public function index()
    {
        return view('doctor.consultations.index');
    }

    // Show the conversation thread for a specific patient
    public function show(Consultation $consultation)
    {
        // The doctor can view if they are the assigned doctor, or the consultation is still unassigned
        abort_unless(
            $consultation->doctor_id === Auth::id() || is_null($consultation->doctor_id),
            403
        );

        return view('doctor.consultations.show', [
            'consultation' => $consultation
        ]);
    }
}