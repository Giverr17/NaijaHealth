<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['user_id', 'state', 'verified', 'verified_by_id', 'verified_at'])]
class LabTechnicianProfile extends Model
{
    protected function casts(): array
    {
        return [
            'verified'    => 'boolean',
            'verified_at' => 'datetime',
        ];
    }

    /**
     * The user this profile belongs to (the lab technician).
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * The admin or doctor who verified this technician.
     */
    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by_id');
    }
}
