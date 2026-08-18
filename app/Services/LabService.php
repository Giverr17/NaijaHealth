<?php

namespace App\Services;

use App\Enums\LabOrderStatus;
use App\Models\LabOrder;
use App\Models\LabResult;
use App\Models\LabTest;
use App\Models\User;
use App\Notifications\LabResultReady;

class LabService
{
    /**
     * A doctor orders a lab test for a patient. Starts life as Pending.
     */
    public function orderTest(User $patient, User $doctor, LabTest $test, ?string $clinicalNotes = null): LabOrder
    {
        return LabOrder::create([
            'patient_id'     => $patient->id,
            'doctor_id'      => $doctor->id,
            'lab_test_id'    => $test->id,
            'status'         => LabOrderStatus::Pending,
            'clinical_notes' => $clinicalNotes,
        ]);
    }

    /**
     * A technician picks up a pending order to work on it.
     */
    public function startProcessing(LabOrder $order): LabOrder
    {
        $order->update(['status' => LabOrderStatus::Processing]);

        return $order;
    }

    /**
     * A technician records the result, which completes the order and notifies the patient.
     */
    public function recordResult(LabOrder $order, User $technician, string $findings, ?string $resultFile = null): LabResult
    {
        $result = LabResult::create([
            'lab_order_id' => $order->id,
            'technician_id' => $technician->id,
            'findings'      => $findings,
            'result_file'   => $resultFile,
        ]);

        $order->update(['status' => LabOrderStatus::Completed]);

        $order->patient->notify(new LabResultReady($order));

        return $result;
    }

    /**
     * Cancel an order that has not yet produced a result.
     */
    public function cancel(LabOrder $order): LabOrder
    {
        $order->update(['status' => LabOrderStatus::Cancelled]);

        return $order;
    }
}
