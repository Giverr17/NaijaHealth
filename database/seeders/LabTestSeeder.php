<?php

namespace Database\Seeders;

use App\Enums\LabOrderStatus;
use App\Models\LabOrder;
use App\Models\LabResult;
use App\Models\LabTest;
use App\Models\User;
use Illuminate\Database\Seeder;

class LabTestSeeder extends Seeder
{
    public function run(): void
    {
        // --- Lab test catalog --------------------------------------------------
        $catalog = [
            ['name' => 'Full Blood Count (FBC)',          'price' => 3500,  'description' => 'Measures red cells, white cells and platelets.'],
            ['name' => 'Malaria Parasite (MP)',           'price' => 1500,  'description' => 'Detects malaria parasites in a blood smear.'],
            ['name' => 'Widal Test (Typhoid)',            'price' => 2000,  'description' => 'Screens for typhoid fever antibodies.'],
            ['name' => 'Fasting Blood Sugar (FBS)',       'price' => 1800,  'description' => 'Blood glucose level after fasting.'],
            ['name' => 'Lipid Profile',                   'price' => 6000,  'description' => 'Cholesterol and triglyceride panel.'],
            ['name' => 'Liver Function Test (LFT)',       'price' => 7000,  'description' => 'Assesses liver enzymes and function.'],
            ['name' => 'Hepatitis B Surface Antigen',     'price' => 2500,  'description' => 'Screens for Hepatitis B infection.'],
            ['name' => 'Urinalysis',                      'price' => 1500,  'description' => 'Physical and chemical analysis of urine.'],
            ['name' => 'HIV Screening',                   'price' => 2000,  'description' => 'Rapid screening for HIV antibodies.'],
            ['name' => 'Packed Cell Volume (PCV)',        'price' => 1000,  'description' => 'Proportion of blood made up of red cells.'],
        ];

        foreach ($catalog as $test) {
            LabTest::updateOrCreate(
                ['name' => $test['name']],
                ['price' => $test['price'], 'description' => $test['description'], 'is_active' => true]
            );
        }

        // --- Sample orders (only if the seeded users exist) --------------------
        $patient    = User::where('email', 'patient@naijahealth.test')->first();
        $doctor     = User::where('email', 'doctor@naijahealth.test')->first();
        $technician = User::where('email', 'labtech@naijahealth.test')->first();

        $mp    = LabTest::where('name', 'Malaria Parasite (MP)')->first();
        $widal = LabTest::where('name', 'Widal Test (Typhoid)')->first();
        $fbc   = LabTest::where('name', 'Full Blood Count (FBC)')->first();

        if (! ($patient && $doctor && $mp && $widal && $fbc)) {
            return;
        }

        // Pending — waiting for a technician to pick up.
        LabOrder::updateOrCreate(
            ['patient_id' => $patient->id, 'doctor_id' => $doctor->id, 'lab_test_id' => $mp->id],
            ['status' => LabOrderStatus::Pending, 'clinical_notes' => 'Persistent fever and chills; rule out malaria.']
        );

        // Processing — picked up but not yet resulted.
        LabOrder::updateOrCreate(
            ['patient_id' => $patient->id, 'doctor_id' => $doctor->id, 'lab_test_id' => $widal->id],
            ['status' => LabOrderStatus::Processing, 'clinical_notes' => 'Prolonged fever; rule out typhoid.']
        );

        // Completed — has a result attached.
        $completed = LabOrder::updateOrCreate(
            ['patient_id' => $patient->id, 'doctor_id' => $doctor->id, 'lab_test_id' => $fbc->id],
            ['status' => LabOrderStatus::Completed, 'clinical_notes' => 'Routine pre-treatment check.']
        );

        if ($technician) {
            LabResult::updateOrCreate(
                ['lab_order_id' => $completed->id],
                [
                    'technician_id' => $technician->id,
                    'findings'      => 'All measured values fall within the normal reference range. No abnormalities detected.',
                    'result_file'   => null,
                ]
            );
        }
    }
}
