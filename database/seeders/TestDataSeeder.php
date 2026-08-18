<?php

namespace Database\Seeders;

use App\Enums\AppointmentStatus;
use App\Enums\ArticleStatus;
use App\Enums\ConsultationStatus;
use App\Enums\DoctorVerificationStatus;
use App\Enums\UserRole;
use App\Models\Appointment;
use App\Models\Article;
use App\Models\Consultation;
use App\Models\ConsultationMessage;
use App\Models\DoctorVerification;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Seeds realistic data that exercises every enum-backed column:
 *   - UserRole:               Admin, Doctor, Patient, LabTechnician
 *   - DoctorVerificationStatus: Pending, Approved, Rejected
 *   - AppointmentStatus:      Pending, Confirmed, Completed, Cancelled
 *   - ConsultationStatus:     Pending, Active, Resolved
 *   - ArticleStatus:          Draft, Published
 *
 * Idempotent: safe to re-run (keyed on email / user_id).
 */
class TestDataSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@naijahealth.test')->first()
            ?? $this->makeUser('System Admin', 'admin@naijahealth.test', UserRole::Admin);

        // --- Doctors, each in a different verification state -------------------
        $verifiedDoctor = $this->makeUser('Dr. Emeka Nwosu', 'doctor@naijahealth.test', UserRole::Doctor, [
            'specialization' => 'General Practice',
            'mdcn_number'    => 'MDCN/12345/2026',
            'state'          => 'Lagos',
        ]);
        $this->makeVerification($verifiedDoctor, DoctorVerificationStatus::Approved, $admin, [
            'legal_name'  => 'Emeka Chukwudi Nwosu',
            'mdcn_number' => 'MDCN/12345/2026',
            'specialty'   => 'General Practice',
        ]);

        $verifiedDoctor2 = $this->makeUser('Dr. Aisha Bello', 'doctor.verified@naijahealth.test', UserRole::Doctor, [
            'specialization' => 'Paediatrics',
            'mdcn_number'    => 'MDCN/22222/2026',
            'state'          => 'Abuja',
        ]);
        $this->makeVerification($verifiedDoctor2, DoctorVerificationStatus::Approved, $admin, [
            'legal_name'  => 'Aisha Bello',
            'mdcn_number' => 'MDCN/22222/2026',
            'specialty'   => 'Paediatrics',
            'state'       => 'FCT',
            'lga'         => 'Garki',
        ]);

        $pendingDoctor = $this->makeUser('Dr. Tunde Okafor', 'doctor.pending@naijahealth.test', UserRole::Doctor, [
            'specialization' => 'Cardiology',
            'mdcn_number'    => 'MDCN/33333/2026',
        ]);
        $this->makeVerification($pendingDoctor, DoctorVerificationStatus::Pending, null, [
            'legal_name'  => 'Babatunde Okafor',
            'mdcn_number' => 'MDCN/33333/2026',
            'specialty'   => 'Cardiology',
        ]);

        $rejectedDoctor = $this->makeUser('Dr. Ngozi Eze', 'doctor.rejected@naijahealth.test', UserRole::Doctor, [
            'specialization' => 'Dermatology',
            'mdcn_number'    => 'MDCN/44444/2026',
        ]);
        $this->makeVerification($rejectedDoctor, DoctorVerificationStatus::Rejected, $admin, [
            'legal_name'        => 'Ngozi Eze',
            'mdcn_number'       => 'MDCN/44444/2026',
            'specialty'         => 'Dermatology',
            'rejection_reason'  => 'Uploaded licence document was illegible. Please re-submit a clear scan.',
        ]);

        // --- Patients ----------------------------------------------------------
        $patient = $this->makeUser('Amaka Okonkwo', 'patient@naijahealth.test', UserRole::Patient, ['state' => 'Lagos']);
        $patient2 = $this->makeUser('Chinedu Obi', 'patient2@naijahealth.test', UserRole::Patient, ['state' => 'Enugu']);

        // --- Lab technician (exercises the LabTechnician enum case) -------------
        $this->makeUser('Lab Tech Bola', 'labtech@naijahealth.test', UserRole::LabTechnician, ['state' => 'Oyo']);

        // --- Appointments: one per AppointmentStatus ---------------------------
        $appointments = [
            [AppointmentStatus::Pending,   1, '09:00', 'New Visit', 'Persistent headache for 3 days.'],
            [AppointmentStatus::Confirmed, 2, '11:30', 'Follow-up', 'Review blood pressure medication.'],
            [AppointmentStatus::Completed, -3, '14:00', 'New Visit', 'General check-up. All clear.'],
            [AppointmentStatus::Cancelled, 4, '10:15', 'New Visit', 'Patient requested cancellation.'],
        ];
        foreach ($appointments as [$status, $dayOffset, $time, $visitType, $notes]) {
            Appointment::updateOrCreate(
                [
                    'patient_id' => $patient->id,
                    'doctor_id'  => $verifiedDoctor->id,
                    'status'     => $status,
                ],
                [
                    'appointment_date' => now()->addDays($dayOffset)->toDateString(),
                    'appointment_time' => $time,
                    'visit_type'       => $visitType,
                    'notes'            => $notes,
                ]
            );
        }

        // --- Consultations: one per ConsultationStatus -------------------------
        $pendingConsult = Consultation::updateOrCreate(
            ['patient_id' => $patient->id, 'symptoms_summary' => 'Sore throat and mild fever since yesterday.'],
            ['doctor_id' => null, 'status' => ConsultationStatus::Pending]
        );

        $activeConsult = Consultation::updateOrCreate(
            ['patient_id' => $patient2->id, 'symptoms_summary' => 'Recurring stomach pain after meals.'],
            ['doctor_id' => $verifiedDoctor->id, 'status' => ConsultationStatus::Active]
        );
        $this->seedThread($activeConsult, $patient2, $verifiedDoctor);

        $resolvedConsult = Consultation::updateOrCreate(
            ['patient_id' => $patient->id, 'symptoms_summary' => 'Skin rash on forearm — now cleared.'],
            ['doctor_id' => $verifiedDoctor2->id, 'status' => ConsultationStatus::Resolved, 'resolved_at' => now()->subDay()]
        );
        $this->seedThread($resolvedConsult, $patient, $verifiedDoctor2);

        // --- Articles: Draft + Published ---------------------------------------
        $this->makeArticle($verifiedDoctor, 'Managing Malaria at Home', 'Wellness', ArticleStatus::Published);
        $this->makeArticle($verifiedDoctor2, 'Childhood Vaccination Schedule in Nigeria', 'Paediatrics', ArticleStatus::Published);
        $this->makeArticle($verifiedDoctor, 'Understanding Hypertension (Draft)', 'Wellness', ArticleStatus::Draft);
    }

    /**
     * @param array<string, mixed> $attributes
     */
    private function makeUser(string $name, string $email, UserRole $role, array $attributes = []): User
    {
        return User::updateOrCreate(
            ['email' => $email],
            array_merge([
                'name'     => $name,
                'password' => Hash::make('password'),
                'role'     => $role,
            ], $attributes)
        );
    }

    /**
     * @param array<string, mixed> $overrides
     */
    private function makeVerification(User $doctor, DoctorVerificationStatus $status, ?User $reviewer, array $overrides = []): DoctorVerification
    {
        $reviewed = $status !== DoctorVerificationStatus::Pending;

        return DoctorVerification::updateOrCreate(
            ['user_id' => $doctor->id],
            array_merge([
                'legal_name'        => $doctor->name,
                'mdcn_number'       => $doctor->mdcn_number ?? 'MDCN/00000/2026',
                'specialty'         => $doctor->specialization ?? 'General Practice',
                'experience_years'  => '8',
                'nma_number'        => 'NMA/' . random_int(10000, 99999),
                'hospital_name'     => 'Lagos University Teaching Hospital',
                'state'             => 'Lagos',
                'lga'               => 'Mushin',
                'hospital_address'  => '1-5 Idi-Araba Road, Mushin, Lagos',
                'license_file_path' => 'private/doctor_documents/sample-license.pdf',
                'id_file_path'      => 'private/doctor_documents/sample-id.pdf',
                'status'            => $status,
                'rejection_reason'  => null,
                'reviewed_at'       => $reviewed ? now()->subDays(2) : null,
                'reviewed_by'       => $reviewed ? $reviewer?->id : null,
            ], $overrides)
        );
    }

    private function seedThread(Consultation $consultation, User $patient, User $doctor): void
    {
        $messages = [
            [$patient->id, 'Hello doctor, I have been feeling unwell. Can you help?'],
            [$doctor->id,  'Hello, I am sorry to hear that. Can you describe your symptoms in detail?'],
            [$patient->id, 'Mostly discomfort after eating, and some fatigue.'],
        ];

        foreach ($messages as $i => [$senderId, $body]) {
            ConsultationMessage::updateOrCreate(
                ['consultation_id' => $consultation->id, 'sender_id' => $senderId, 'message' => $body],
                ['is_read' => $i < 2]
            );
        }
    }

    private function makeArticle(User $author, string $title, string $category, ArticleStatus $status): Article
    {
        return Article::updateOrCreate(
            ['slug' => Str::slug($title)],
            [
                'user_id'      => $author->id,
                'title'        => $title,
                'category'     => $category,
                'excerpt'      => 'A practical guide for Nigerian patients and caregivers.',
                'content'      => "## {$title}\n\nThis is seeded sample content used for testing article listing and status filters.",
                'status'       => $status,
                'published_at' => $status === ArticleStatus::Published ? now()->subDays(random_int(1, 10)) : null,
            ]
        );
    }
}
