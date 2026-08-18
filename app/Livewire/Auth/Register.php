<?php

namespace App\Livewire\Auth;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.guest')]
#[Title('Register – NaijaHealth')]
class Register extends Component
{
    public $role = 'patient'; // default
    public $name = '';
    public $email = '';
    public $password = '';
    public $password_confirmation = '';
    
    // Doctor specific fields
    public $specialization = '';
    public $mdcn_number = '';

    // Lab Technician specific fields
    public $state = '';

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

    public function register()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:patient,doctor,lab_technician',
        ];

        if ($this->role === 'doctor') {
            $rules['specialization'] = 'required|string|max:255';
            $rules['mdcn_number'] = 'required|string|max:255';
        }

        if ($this->role === 'lab_technician') {
            $rules['state'] = 'required|string|in:' . implode(',', self::nigerianStates());
        }

        $this->validate($rules);

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => $this->role,
            'state' => $this->role === 'lab_technician' ? $this->state : null,
            'specialization' => $this->role === 'doctor' ? $this->specialization : null,
            'mdcn_number' => $this->role === 'doctor' ? $this->mdcn_number : null,
        ]);

        if ($this->role === 'lab_technician') {
            \App\Models\LabTechnicianProfile::create([
                'user_id' => $user->id,
                'state' => $this->state,
                'verified' => false,
            ]);
        }

        Auth::login($user);

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isDoctor()) {
            return redirect()->route('doctor.dashboard');
        } elseif ($user->isLabTechnician()) {
            return redirect()->route('lab.queue');
        }

        return redirect()->route('dashboard.index');
    }

    public function render()
    {
        return view('components.auth.register', [
            'states' => self::nigerianStates(),
        ]);
    }
}
