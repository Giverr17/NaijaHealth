<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\DoctorVerificationStatus;
use App\Enums\UserRole;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'phone', 'state', 'patient_uid', 'role', 'is_suspended', 'specialization', 'mdcn_number', 'language_pref'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => UserRole::class,
            'is_suspended' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === UserRole::Admin;
    }

    public function isDoctor(): bool
    {
        return $this->role === UserRole::Doctor;
    }

    public function isPatient(): bool
    {
        return $this->role === UserRole::Patient;
    }

    public function isLabTechnician(): bool
    {
        return $this->role === UserRole::LabTechnician;
    }

    public function isVerifiedDoctor(): bool
    {
        return $this->isDoctor()
            && $this->relationLoaded('doctorVerification')
                ? $this->doctorVerification?->status === DoctorVerificationStatus::Approved
                : $this->doctorVerification()->where('status', DoctorVerificationStatus::Approved)->exists();
    }

    public function articles()
    {
        return $this->hasMany(Article::class);
    }

    public function appointmentsAsPatient()
    {
        return $this->hasMany(Appointment::class, 'patient_id');
    }

    public function appointmentsAsDoctor()
    {
        return $this->hasMany(Appointment::class, 'doctor_id');
    }

    public function consultationsAsPatient()
    {
        return $this->hasMany(Consultation::class, 'patient_id');
    }

    public function consultationsAsDoctor()
    {
        return $this->hasMany(Consultation::class, 'doctor_id');
    }

    public function chatbotMessages()
    {
        return $this->hasMany(ChatbotMessage::class);
    }

    public function chatbotSessions()
    {
        return $this->hasMany(ChatbotSession::class);
    }

    public function doctorVerification()
    {
        return $this->hasOne(DoctorVerification::class);
    }

    // Lab orders for this user as the patient the test is for.
    public function labOrders()
    {
        return $this->hasMany(LabOrder::class, 'patient_id');
    }

    // Lab orders this user (a doctor) requested.
    public function orderedLabOrders()
    {
        return $this->hasMany(LabOrder::class, 'doctor_id');
    }

    // Lab results uploaded by this user (a lab technician).
    public function labResults()
    {
        return $this->hasMany(LabResult::class, 'technician_id');
    }

    // Access requests targeting this user's records (as the global patient).
    public function accessRequests()
    {
        return $this->hasMany(AccessRequest::class, 'patient_id');
    }

    // Access requests this user (a provider) has made for other patients.
    public function accessRequestsMade()
    {
        return $this->hasMany(AccessRequest::class, 'requester_id');
    }

    // Lab technician profile for this user (only populated when role = LabTechnician).
    public function labTechnicianProfile()
    {
        return $this->hasOne(LabTechnicianProfile::class);
    }

    // Access log entries where this user (a doctor) accessed another patient's records.
    public function accessLogs()
    {
        return $this->hasMany(AccessLog::class, 'doctor_id');
    }
}
