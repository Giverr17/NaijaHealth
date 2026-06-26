<?php

namespace App\Livewire\Admin\Doctors;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\DoctorVerification;
use Livewire\WithPagination;

#[Layout('layouts.app')]
class Pending extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = 'pending';

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedStatusFilter()
    {
        $this->resetPage();
    }

    public function render()
    {
        $verifications = DoctorVerification::query()
            ->with('user')
            ->when($this->search, function ($query) {
                $query->where('legal_name', 'like', '%' . $this->search . '%')
                      ->orWhere('mdcn_number', 'like', '%' . $this->search . '%');
            })
            ->when($this->statusFilter, function ($query) {
                $query->where('status', $this->statusFilter);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.admin.doctors.pending', [
            'verifications' => $verifications
        ]);
    }
}
