<?php

namespace App\Livewire\Lab;

use App\Enums\LabOrderStatus;
use App\Models\LabOrder;
use App\Services\LabService;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;
use Livewire\WithFileUploads;

#[Layout('layouts.app')]
#[Title('Upload Lab Result – NaijaHealth')]
class UploadResult extends Component
{
    use WithFileUploads;

    public LabOrder $order;
    public $findings = '';
    public $resultFile;

    public function mount(LabOrder $order)
    {
        $this->order = $order->load(['patient', 'doctor', 'test', 'result']);
    }

    public function submit(LabService $lab)
    {
        if ($this->order->status === LabOrderStatus::Completed) {
            session()->flash('error', 'A result has already been recorded for this order.');

            return redirect()->route('lab.queue');
        }

        $this->validate([
            'findings'   => 'required|string|max:5000',
            'resultFile' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $path = $this->resultFile ? $this->resultFile->store('lab_results', 'public') : null;

        $lab->recordResult($this->order, Auth::user(), $this->findings, $path);

        session()->flash('success', 'Result uploaded and the patient has been notified.');

        return redirect()->route('lab.queue');
    }

    public function render()
    {
        return view('livewire.lab.upload-result');
    }
}
