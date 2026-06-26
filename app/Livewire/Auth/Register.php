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

    public function register()
    {
        $rules = [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:patient,doctor',
        ];

        if ($this->role === 'doctor') {
            $rules['specialization'] = 'required|string|max:255';
            $rules['mdcn_number'] = 'required|string|max:255';
        }

        $this->validate($rules);

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => $this->role,
            'specialization' => $this->role === 'doctor' ? $this->specialization : null,
            'mdcn_number' => $this->role === 'doctor' ? $this->mdcn_number : null,
        ]);

        Auth::login($user);

        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isDoctor()) {
            return redirect()->route('doctor.dashboard');
        }

        return redirect()->route('dashboard.index');
    }

    public function render()
    {
        return view('components.auth.register');
    }
}
