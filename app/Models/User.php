<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'phone', 'state', 'role', 'is_suspended', 'specialization', 'mdcn_number', 'language_pref'])]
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
        ];
    }

    public function isAdmin(): bool
    {
        return strtolower($this->role ?? '') === 'admin';
    }

    public function isDoctor(): bool
    {
        return strtolower($this->role ?? '') === 'doctor';
    }

    public function isPatient(): bool
    {
        return strtolower($this->role ?? '') === 'patient';
    }

    public function isVerifiedDoctor(): bool
    {
        return $this->isDoctor()
            && $this->relationLoaded('doctorVerification')
                ? $this->doctorVerification?->status === 'approved'
                : $this->doctorVerification()->where('status', 'approved')->exists();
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
}
