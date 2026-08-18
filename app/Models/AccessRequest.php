<?php

namespace App\Models;

use App\Enums\AccessRequestStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'patient_id', 'requester_id', 'status', 'reason', 'doctor_state', 'responded_at', 'approved_at', 'expires_at',
])]
class AccessRequest extends Model
{
    protected function casts(): array
    {
        return [
            'status'       => AccessRequestStatus::class,
            'responded_at' => 'datetime',
            'approved_at'  => 'datetime',
            'expires_at'   => 'datetime',
        ];
    }

    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }

    public function requester()
    {
        return $this->belongsTo(User::class, 'requester_id');
    }
}
