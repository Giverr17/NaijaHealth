<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['lab_order_id', 'technician_id', 'findings', 'result_file'])]
class LabResult extends Model
{
    public function order()
    {
        return $this->belongsTo(LabOrder::class, 'lab_order_id');
    }

    public function technician()
    {
        return $this->belongsTo(User::class, 'technician_id');
    }
}
