<?php

namespace App\Livewire\Lab;

use App\Enums\LabOrderStatus;
use App\Models\LabOrder;
use App\Services\LabService;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.app')]
#[Title('Lab Test Queue – NaijaHealth')]
class TechnicianQueue extends Component
{
    use WithPagination;

    public $statusFilter = '';
    public bool $isPending = false;

    public function mount(): void
    {
        $user    = auth()->user();
        $profile = $user->labTechnicianProfile;

        // Unverified technicians cannot process orders
        if ($profile && ! $profile->verified) {
            $this->isPending = true;
        }
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function startProcessing($id, LabService $lab)
    {
        $order = LabOrder::findOrFail($id);
        $lab->startProcessing($order);
        session()->flash('success', 'Order moved to processing.');
    }

    public function render()
    {
        $techState = auth()->user()->labTechnicianProfile?->state;

        $orders = LabOrder::with(['patient', 'doctor', 'test', 'result'])
            ->when($this->statusFilter, fn ($q) => $q->where('status', $this->statusFilter))
            ->when(! $this->statusFilter, fn ($q) => $q->whereIn('status', [LabOrderStatus::Pending, LabOrderStatus::Processing]))
            // Soft-preference: surface orders where patient's or doctor's state matches
            // the technician's own state, without excluding anything
            ->when($techState, function ($q) use ($techState) {
                $q->orderByRaw("
                    CASE
                        WHEN EXISTS (
                            SELECT 1 FROM users
                            WHERE users.id = lab_orders.patient_id
                              AND users.state = ?
                        ) THEN 0
                        WHEN EXISTS (
                            SELECT 1 FROM users
                            WHERE users.id = lab_orders.doctor_id
                              AND users.state = ?
                        ) THEN 1
                        ELSE 2
                    END ASC
                ", [$techState, $techState]);
            })
            ->latest()
            ->paginate(10);

        $stats = [
            'pending'    => LabOrder::where('status', LabOrderStatus::Pending)->count(),
            'processing' => LabOrder::where('status', LabOrderStatus::Processing)->count(),
            'completed'  => LabOrder::where('status', LabOrderStatus::Completed)->count(),
        ];

        return view('livewire.lab.technician-queue', compact('orders', 'stats'));
    }
}
