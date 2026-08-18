<?php

namespace App\Models;

use App\Enums\DoctorVerificationStatus;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
    'user_id', 'legal_name', 'mdcn_number', 'specialty', 'experience_years',
    'nma_number', 'hospital_name', 'state', 'lga', 'hospital_address',
    'license_file_path', 'id_file_path', 'status', 'rejection_reason',
    'reviewed_at', 'reviewed_by'
])]
class DoctorVerification extends Model
{
    protected function casts(): array
    {
        return [
            'reviewed_at' => 'datetime',
            'status' => DoctorVerificationStatus::class,
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
