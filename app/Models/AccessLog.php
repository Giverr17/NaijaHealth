<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['doctor_id', 'patient_id', 'action', 'accessed_at'])]
class AccessLog extends Model
{
    protected function casts(): array
    {
        return [
            'accessed_at' => 'datetime',
        ];
    }

    /**
     * The doctor who accessed the records.
     */
    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    /**
     * The patient whose records were accessed.
     */
    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }
}
