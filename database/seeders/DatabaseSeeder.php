<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin User
        User::updateOrCreate(['email' => 'admin@naijahealth.test'], [
            'name' => 'System Admin',
            'email' => 'admin@naijahealth.test',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]); 

        // Doctor User
        User::updateOrCreate(['email' => 'doctor@naijahealth.test'], [
            'name' => 'Dr. Emeka Nwosu',
            'email' => 'doctor@naijahealth.test',
            'password' => Hash::make('password'),
            'role' => 'doctor',
            'specialization' => 'General Practice',
            'mdcn_number' => 'MDCN/12345/2026',
        ]);

        // Patient User
        User::updateOrCreate(['email' => 'patient@naijahealth.test'], [
            'name' => 'Amaka Okonkwo',
            'email' => 'patient@naijahealth.test',
            'password' => Hash::make('password'),
            'role' => 'patient',
        ]);
    }
}
