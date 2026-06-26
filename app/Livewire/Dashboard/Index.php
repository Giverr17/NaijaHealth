<?php

namespace App\Livewire\Dashboard;

use App\Models\Appointment;
use App\Models\Consultation;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.app')]
#[Title('Dashboard – NaijaHealth')]
class Index extends Component
{
    public function render()
    {
        $userId = Auth::id();

        $stats = [
            'upcoming_appointments' => Appointment::where('patient_id', $userId)
                ->whereIn('status', ['pending', 'confirmed'])
                ->count(),
            
            'active_consultations' => Consultation::where('patient_id', $userId)
                ->where('status', 'active')
                ->count(),
        ];

        $upcomingAppointments = Appointment::where('patient_id', $userId)
            ->whereIn('status', ['pending', 'confirmed'])
            ->with('doctor')
            ->orderBy('appointment_date', 'asc')
            ->orderBy('appointment_time', 'asc')
            ->take(3)
            ->get();

        $recentConsultations = Consultation::where('patient_id', $userId)
            ->with('doctor')
            ->orderBy('created_at', 'desc')
            ->take(3)
            ->get();

        return view('livewire.dashboard.index', [
            'stats' => $stats,
            'upcomingAppointments' => $upcomingAppointments,
            'recentConsultations' => $recentConsultations,
        ]);
    }
}
