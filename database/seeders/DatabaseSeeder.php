<?php

namespace Database\Seeders;

use App\Enums\UserRole;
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
        // Admin account. The doctor/patient accounts and all the data used to
        // exercise the enum-backed columns live in TestDataSeeder.
        User::updateOrCreate(['email' => 'admin@naijahealth.test'], [
            'name' => 'System Admin',
            'email' => 'admin@naijahealth.test',
            'password' => Hash::make('password'),
            'role' => UserRole::Admin,
        ]);

        $this->call(TestDataSeeder::class);
        $this->call(LabTestSeeder::class);
    }
}
