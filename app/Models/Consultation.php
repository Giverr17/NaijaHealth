<?php

namespace App\Models;

use App\Enums\ConsultationStatus;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['patient_id', 'doctor_id', 'symptoms_summary', 'status', 'resolved_at'])]
class Consultation extends Model
{
    protected function casts(): array
    {
        return [
            'resolved_at' => 'datetime',
            'status' => ConsultationStatus::class,
        ];
    }

    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function messages()
    {
        return $this->hasMany(ConsultationMessage::class);
    }
}
