<?php

namespace App\Livewire\Auth;

use App\Enums\UserRole;
use App\Models\LabTechnicianProfile;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.guest')]
#[Title('Lab Technician Registration – NaijaHealth')]
class RegisterLabTechnician extends Component
{
    public string $name  = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public string $state = '';

    /**
     * Full list of Nigerian states (36 states + FCT).
     */
    public static function nigerianStates(): array
    {
        return [
            'Abia', 'Adamawa', 'Akwa Ibom', 'Anambra', 'Bauchi', 'Bayelsa',
            'Benue', 'Borno', 'Cross River', 'Delta', 'Ebonyi', 'Edo',
            'Ekiti', 'Enugu', 'FCT – Abuja', 'Gombe', 'Imo', 'Jigawa',
            'Kaduna', 'Kano', 'Katsina', 'Kebbi', 'Kogi', 'Kwara',
            'Lagos', 'Nasarawa', 'Niger', 'Ogun', 'Ondo', 'Osun',
            'Oyo', 'Plateau', 'Rivers', 'Sokoto', 'Taraba', 'Yobe', 'Zamfara',
        ];
    }

    public function register(): void
    {
        $this->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'state'    => 'required|string|in:' . implode(',', self::nigerianStates()),
        ]);

        $user = User::create([
            'name'     => $this->name,
            'email'    => $this->email,
            'password' => Hash::make($this->password),
            'role'     => UserRole::LabTechnician,
            'state'    => $this->state,
        ]);

        LabTechnicianProfile::create([
            'user_id'  => $user->id,
            'state'    => $this->state,
            'verified' => false,
        ]);

        Auth::login($user);

        $this->redirect(route('lab.queue'), navigate: true);
    }

    public function render()
    {
        return view('livewire.auth.register-lab-technician', [
            'states' => self::nigerianStates(),
        ]);
    }
}
