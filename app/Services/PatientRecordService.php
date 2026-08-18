<?php

namespace App\Services;

use App\Enums\AccessRequestStatus;
use App\Models\AccessLog;
use App\Models\AccessRequest;
use App\Models\User;

class PatientRecordService
{
    /**
     * Determine whether a doctor may view a patient's full record history.
     *
     * Access is granted when either:
     *   (a) the doctor has at least one consultation with the patient, OR
     *   (b) an approved, non-expired RecordAccessRequest exists.
     */
    public function canAccess(User $doctor, User $patient): bool
    {
        // (a) Existing consultation relationship
        $hasConsultation = $doctor->consultationsAsDoctor()
            ->where('patient_id', $patient->id)
            ->exists();

        if ($hasConsultation) {
            return true;
        }

        // (b) Approved, non-expired access request
        return AccessRequest::where('requester_id', $doctor->id)
            ->where('patient_id', $patient->id)
            ->where('status', AccessRequestStatus::Approved)
            ->where(function ($q) {
                $q->whereNull('expires_at')
                  ->orWhere('expires_at', '>', now());
            })
            ->exists();
    }

    /**
     * Log an access event and return the patient's full health history.
     *
     * @return array{
     *   patient: User,
     *   consultations: \Illuminate\Database\Eloquent\Collection,
     *   lab_orders: \Illuminate\Database\Eloquent\Collection,
     * }
     */
    public function getFullHistory(User $patient, User $doctor): array
    {
        // Audit log
        AccessLog::create([
            'doctor_id'   => $doctor->id,
            'patient_id'  => $patient->id,
            'action'      => 'view_full_history',
            'accessed_at' => now(),
        ]);

        $consultations = $patient->consultationsAsPatient()
            ->with(['doctor', 'messages'])
            ->latest()
            ->get();

        $labOrders = $patient->labOrders()
            ->with(['test', 'doctor', 'result.technician'])
            ->latest()
            ->get();

        // TODO: prescriptions not yet implemented — no prescriptions table exists.

        return [
            'patient'       => $patient->load([]),
            'consultations' => $consultations,
            'lab_orders'    => $labOrders,
        ];
    }
}
