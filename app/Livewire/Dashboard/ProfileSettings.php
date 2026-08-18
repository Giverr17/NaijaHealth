<?php

namespace App\Livewire\Dashboard;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithFileUploads;
use App\Enums\DoctorVerificationStatus;
use App\Enums\UserRole;
use App\Models\User;
use App\Models\DoctorVerification;
use Illuminate\Support\Str;

class ProfileSettings extends Component
{
    use WithFileUploads;

    public $first_name;
    public $last_name;
    public $email;
    public $phone;
    public $state;
    public $language_pref;

    // Doctor specific fields from users table
    public $specialization;
    public $mdcn_number;
    
    // Doctor verification fields (from doctor_verifications)
    public $has_verification = false;
    public $legal_name;
    public $specialty;
    public $experience_years;
    public $nma_number;
    public $hospital_name;
    public $hospital_state;
    public $hospital_lga;
    public $hospital_address;
    
    // Uploads
    public $license_file;
    public $id_file;

    // Password
    public $current_password;
    public $new_password;
    public $new_password_confirmation;

    public function mount()
    {
        $user = Auth::user();
        
        // Split name into first and last
        $nameParts = explode(' ', $user->name, 2);
        $this->first_name = $nameParts[0] ?? '';
        $this->last_name = $nameParts[1] ?? '';
        
        $this->email = $user->email;
        $this->phone = $user->phone;
        $this->state = $user->state;
        $this->language_pref = $user->language_pref ?? 'en';
        
        if ($user->isDoctor()) {
            $this->specialization = $user->specialization;
            $this->mdcn_number = $user->mdcn_number;
            
            $verification = $user->doctorVerification;
            if ($verification) {
                $this->has_verification = true;
                $this->legal_name = $verification->legal_name;
                $this->specialty = $verification->specialty;
                $this->experience_years = $verification->experience_years;
                $this->nma_number = $verification->nma_number;
                $this->hospital_name = $verification->hospital_name;
                $this->hospital_state = $verification->state;
                $this->hospital_lga = $verification->lga;
                $this->hospital_address = $verification->hospital_address;
            }
        }
    }

    public function updateProfile()
    {
        $rules = [
            'first_name' => 'required|min:2|max:50',
            'last_name' => 'required|min:2|max:50',
            'phone' => 'nullable|string|max:20',
            'state' => 'nullable|string|max:100',
        ];

        $user = Auth::user();

        if ($user->isDoctor()) {
            if ($this->has_verification) {
                $rules['legal_name'] = 'required|string|max:255';
                $rules['mdcn_number'] = 'required|string|max:255';
                $rules['specialty'] = 'required|string|max:255';
                $rules['experience_years'] = 'required|string';
                $rules['nma_number'] = 'nullable|string|max:255';
                $rules['hospital_name'] = 'required|string|max:255';
                $rules['hospital_state'] = 'required|string|max:255';
                $rules['hospital_lga'] = 'required|string|max:255';
                $rules['hospital_address'] = 'required|string|max:255';
                $rules['license_file'] = 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120';
                $rules['id_file'] = 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120';
            } else {
                $rules['specialization'] = 'required|string|max:100';
                $rules['mdcn_number'] = 'required|string|max:50';
            }
        }

        $this->validate($rules);

        $sensitiveChanged = false;
        $userUpdatedData = [
            'name' => trim($this->first_name . ' ' . $this->last_name),
            'phone' => $this->phone,
            'state' => $this->state,
        ];

        if ($user->isDoctor()) {
            if ($this->has_verification) {
                $verification = $user->doctorVerification;
                
                // Track sensitive updates
                if ($verification->legal_name !== $this->legal_name ||
                    $verification->mdcn_number !== $this->mdcn_number ||
                    $verification->nma_number !== $this->nma_number ||
                    $this->license_file !== null ||
                    $this->id_file !== null) {
                    $sensitiveChanged = true;
                }

                $licensePath = $verification->license_file_path;
                if ($this->license_file) {
                    $licensePath = $this->license_file->store('private/doctor_documents');
                }

                $idPath = $verification->id_file_path;
                if ($this->id_file) {
                    $idPath = $this->id_file->store('private/doctor_documents');
                }

                $verification->update([
                    'legal_name' => $this->legal_name,
                    'mdcn_number' => $this->mdcn_number,
                    'specialty' => $this->specialty,
                    'experience_years' => $this->experience_years,
                    'nma_number' => $this->nma_number,
                    'hospital_name' => $this->hospital_name,
                    'state' => $this->hospital_state,
                    'lga' => $this->hospital_lga,
                    'hospital_address' => $this->hospital_address,
                    'license_file_path' => $licensePath,
                    'id_file_path' => $idPath,
                ]);

                // Sync details back to users table
                $userUpdatedData['specialization'] = $this->specialty;
                $userUpdatedData['mdcn_number'] = $this->mdcn_number;

                if ($sensitiveChanged) {
                    $verification->update(['status' => DoctorVerificationStatus::Pending]);

                    // Notify admins
                    $admins = User::where('role', UserRole::Admin)->get();
                    foreach ($admins as $admin) {
                        $admin->notifications()->create([
                            'id' => Str::uuid(),
                            'type' => 'App\Notifications\DoctorDetailsUpdated',
                            'data' => json_encode([
                                'message' => "Doctor " . $user->name . " changed their sensitive credentials (MDCN, NMA, or documents). Their account is under review.",
                                'user_id' => $user->id,
                                'verification_id' => $verification->id
                            ]),
                        ]);
                    }

                    session()->flash('warning', 'Sensitive credentials (MDCN, Name, NMA, or files) were modified. Your verification status is now under review by our admin team.');
                }
            } else {
                $userUpdatedData['specialization'] = $this->specialization;
                $userUpdatedData['mdcn_number'] = $this->mdcn_number;
            }
        }

        $user->update($userUpdatedData);

        session()->flash('profile_success', 'Profile updated successfully.');
    }

    public function updateLanguage()
    {
        $this->validate([
            'language_pref' => 'required|in:en,pcm,yo,ha,ig'
        ]);

        Auth::user()->update([
            'language_pref' => $this->language_pref
        ]);

        session()->flash('lang_success', 'Language preference updated.');
        
        // Also update session immediately
        session(['language' => $this->language_pref]);
        $this->dispatch('languageUpdated');
    }

    public function updatePassword()
    {
        $this->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        $user = Auth::user();

        if (!Hash::check($this->current_password, $user->password)) {
            $this->addError('current_password', 'The provided password does not match your current password.');
            return;
        }

        $user->update([
            'password' => Hash::make($this->new_password)
        ]);

        $this->reset(['current_password', 'new_password', 'new_password_confirmation']);
        session()->flash('password_success', 'Password updated successfully.');
    }

    public function render()
    {
        $states = [
            'Abia', 'Adamawa', 'Akwa Ibom', 'Anambra', 'Bauchi', 'Bayelsa', 'Benue', 'Borno', 
            'Cross River', 'Delta', 'Ebonyi', 'Edo', 'Ekiti', 'Enugu', 'FCT (Abuja)', 'Gombe', 
            'Imo', 'Jigawa', 'Kaduna', 'Kano', 'Katsina', 'Kebbi', 'Kogi', 'Kwara', 'Lagos', 
            'Nasarawa', 'Niger', 'Ogun', 'Ondo', 'Osun', 'Oyo', 'Plateau', 'Rivers', 'Sokoto', 
            'Taraba', 'Yobe', 'Zamfara'
        ];

        return view('livewire.dashboard.profile-settings', [
            'states' => $states
        ])->layout('layouts.app');
    }
}
