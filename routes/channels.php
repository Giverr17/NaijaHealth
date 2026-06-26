<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\Consultation;


Broadcast::channel('consultation.{consultationId}', function ($user, $consultationId) {
    $consultation = Consultation::find($consultationId);

    if (!$consultation) return false;

    return $user->id === $consultation->patient_id
        || $user->id === $consultation->doctor_id;
});
