<?php

namespace App\Models;

use App\Enums\LabOrderStatus;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['patient_id', 'doctor_id', 'lab_test_id', 'status', 'clinical_notes'])]
class LabOrder extends Model
{
    protected function casts(): array
    {
        return [
            'status' => LabOrderStatus::class,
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

    public function test()
    {
        return $this->belongsTo(LabTest::class, 'lab_test_id');
    }

    public function result()
    {
        return $this->hasOne(LabResult::class, 'lab_order_id');
    }
}
