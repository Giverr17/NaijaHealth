@extends('layouts.app')
@section('title', 'Doctor Dashboard – NaijaHealth')

@section('topbar')
    <x-topbar title="Doctor Panel" breadcrumb="Home / Doctor Dashboard" />
@endsection

@section('content')
    <!-- Banner -->
    <div class="bg-gradient-to-r from-primary-dark to-primary rounded-card p-6 text-white mb-5 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-6 sm:gap-0 shadow-sm">
        <div>
            <h2 class="font-heading text-2xl font-bold mb-1">Good morning 👨‍⚕️, {{ auth()->user()->name }}</h2>
            <p class="text-sm text-white/70">{{ auth()->user()->specialization ?? 'Medical Professional' }} • Nigeria</p>
        </div>
        <div class="flex gap-4 w-full sm:w-auto overflow-x-auto pb-2 sm:pb-0">
            <div class="bg-white/10 px-4 py-2 rounded-lg backdrop-blur-sm">
                <p class="text-xs text-white/70 uppercase tracking-widest font-bold">Pending Consultations</p>
                <p class="text-xl font-bold">{{ auth()->user()->consultationsAsDoctor()->where('status', \App\Enums\ConsultationStatus::Pending)->count() }}</p>
            </div>
            <div class="bg-white/10 px-4 py-2 rounded-lg backdrop-blur-sm">
                <p class="text-xs text-white/70 uppercase tracking-widest font-bold">Today's Appointments</p>
                <p class="text-xl font-bold">{{ auth()->user()->appointmentsAsDoctor()->whereDate('appointment_date', today())->count() }}</p>
            </div>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-card border border-brand-border p-5 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="text-3xl font-bold text-brand-dark">{{ auth()->user()->appointmentsAsDoctor()->distinct('patient_id')->count() }}</span>
                <div class="w-8 h-8 rounded-full bg-blue-50 flex items-center justify-center text-blue-600">👥</div>
            </div>
            <p class="text-xs font-semibold text-brand-mid uppercase tracking-wide">Unique Patients</p>
        </div>
        <div class="bg-white rounded-card border border-brand-border p-5 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="text-3xl font-bold text-brand-dark">{{ auth()->user()->consultationsAsDoctor()->where('status', \App\Enums\ConsultationStatus::Pending)->count() }}</span>
                <div class="w-8 h-8 rounded-full bg-orange-50 flex items-center justify-center text-orange-600">💬</div>
            </div>
            <p class="text-xs font-semibold text-brand-mid uppercase tracking-wide">Pending Consultations</p>
        </div>
        <div class="bg-white rounded-card border border-brand-border p-5 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="text-3xl font-bold text-brand-dark">{{ auth()->user()->appointmentsAsDoctor()->whereDate('appointment_date', today())->count() }}</span>
                <div class="w-8 h-8 rounded-full bg-green-50 flex items-center justify-center text-green-600">📅</div>
            </div>
            <p class="text-xs font-semibold text-brand-mid uppercase tracking-wide">Today's Appointments</p>
        </div>
        <div class="bg-white rounded-card border border-brand-border p-5 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="text-3xl font-bold text-brand-dark">{{ auth()->user()->articles()->count() }}</span>
                <div class="w-8 h-8 rounded-full bg-brand-bg3 flex items-center justify-center text-primary">📑</div>
            </div>
            <p class="text-xs font-semibold text-brand-mid uppercase tracking-wide">My Articles</p>
        </div>
    </div>

    <!-- Today's Schedule -->
    <div class="bg-white rounded-card border border-brand-border overflow-hidden shadow-sm">
        <div class="px-5 py-4 border-b border-brand-border flex items-center justify-between">
            <h3 class="font-heading text-lg font-bold text-brand-dark">Today's Schedule</h3>
            <a href="{{ route('doctor.appointments') }}" class="text-xs font-semibold text-primary hover:text-primary-light">View Full Calendar</a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3 border-b border-brand-border">Time</th>
                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3 border-b border-brand-border">Patient</th>
                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3 border-b border-brand-border">Type</th>
                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3 border-b border-brand-border">Status</th>
                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3 border-b border-brand-border text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @forelse(auth()->user()->appointmentsAsDoctor()->whereDate('appointment_date', today())->get() as $appointment)
                        <tr class="hover:bg-brand-bg/50 transition-colors">
                            <td class="px-4 py-3 border-b border-brand-bg2 align-middle font-bold text-brand-dark">
                                {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}
                            </td>
                            <td class="px-4 py-3 border-b border-brand-bg2 align-middle">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-brand-bg3 flex items-center justify-center text-xs font-bold text-primary">
                                        {{ substr($appointment->patient->name, 0, 2) }}
                                    </div>
                                    <div>
                                        <span class="font-bold text-brand-dark block">{{ $appointment->patient->name }}</span>
                                        <span class="text-[11px] text-brand-mid">{{ $appointment->reason ?? 'Routine Checkup' }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 border-b border-brand-bg2 align-middle">
                                <span class="bg-gray-100 text-gray-700 text-xs font-bold px-2.5 py-1 rounded-full">{{ $appointment->type ?? 'General' }}</span>
                            </td>
                            <td class="px-4 py-3 border-b border-brand-bg2 align-middle">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider 
                                    @if($appointment->status === \App\Enums\AppointmentStatus::Pending) bg-orange-100 text-orange-700
                                    @elseif($appointment->status === \App\Enums\AppointmentStatus::Confirmed) bg-blue-100 text-blue-700
                                    @else bg-green-100 text-green-700 @endif">
                                    {{ $appointment->status->label() }}
                                </span>
                            </td>
                            <td class="px-4 py-3 border-b border-brand-bg2 align-middle text-right">
                                <button class="bg-primary hover:bg-primary-light text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">Start Session</button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-brand-mid">
                                No appointments scheduled for today.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
