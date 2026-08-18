<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Enums\DoctorVerificationStatus;
use App\Enums\UserRole;
use App\Models\User;
use App\Models\DoctorVerification;

#[Layout('layouts.app')]
class Users extends Component
{
    use WithPagination;

    public $search = '';
    public $roleFilter = 'all';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedRoleFilter()
    {
        $this->resetPage();
    }

    public function toggleSuspension(int $userId)
    {
        $user = User::findOrFail($userId);
        if ($user->id === auth()->id()) {
            session()->flash('error', 'You cannot suspend yourself.');
            return;
        }

        $user->update([
            'is_suspended' => !$user->is_suspended
        ]);

        $status = $user->is_suspended ? 'suspended' : 'activated';
        session()->flash('success', "User {$user->name} has been {$status}.");
    }

    public function changeRole(int $userId, string $newRole)
    {
        $user = User::findOrFail($userId);
        if ($user->id === auth()->id()) {
            session()->flash('error', 'You cannot change your own role.');
            return;
        }

        if (!in_array($newRole, ['patient', 'doctor', 'admin'])) {
            return;
        }

        $user->update([
            'role' => $newRole
        ]);

        session()->flash('success', "User {$user->name}'s role updated to {$newRole}.");
    }

    public function approveDoctor(int $userId)
    {
        $user = User::findOrFail($userId);
        $verification = $user->doctorVerification;

        if ($verification) {
            $verification->update([
                'status' => DoctorVerificationStatus::Approved,
                'reviewed_at' => now(),
                'reviewed_by' => auth()->id()
            ]);

            // Notify user
            $user->notifications()->create([
                'id' => \Illuminate\Support\Str::uuid(),
                'type' => 'App\Notifications\DoctorVerificationApproved',
                'data' => json_encode([
                    'message' => 'Congratulations! Your doctor verification request has been approved. You now have full access to consultations.',
                ]),
            ]);

            session()->flash('success', "Doctor {$user->name}'s verification has been approved.");
        } else {
            session()->flash('error', "No pending verification request found for {$user->name}.");
        }
    }

    public function render()
    {
        // Stats
        $patientCount = User::where('role', UserRole::Patient)->count();
        $doctorCount = User::where('role', UserRole::Doctor)
            ->whereHas('doctorVerification', fn($q) => $q->where('status', DoctorVerificationStatus::Approved))
            ->count();
        $adminCount = User::where('role', UserRole::Admin)->count();

        // Users Query
        $users = User::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%')
                      ->orWhere('state', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->roleFilter !== 'all', function ($query) {
                $query->where('role', $this->roleFilter);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.admin.users', [
            'users' => $users,
            'patientCount' => $patientCount,
            'doctorCount' => $doctorCount,
            'adminCount' => $adminCount,
        ]);
    }
}
