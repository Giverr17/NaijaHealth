{{-- resources/views/dashboard/consultations/show.blade.php --}}

@extends('layouts.app')
@section('title', 'Consultation Thread — NaijaHealth')

@section('content')

    {{-- Breadcrumb --}}
    <div class="text-xs text-brand-mid mb-4">
        <a href="{{ route('dashboard.consultations.index') }}"
           class="hover:text-primary">My Consultations</a>
        <span class="mx-2">›</span>
        <span>Thread</span>
    </div>

    {{-- Consultation info card --}}
    <div class="bg-white rounded-[14px] border border-brand-border overflow-hidden mb-5">
        <div class="px-5 py-4 border-b border-brand-border flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-brand-bg3 flex items-center
                            justify-center text-xs font-bold text-primary shrink-0">
                    {{ $consultation->doctor ? substr($consultation->doctor->name, 0, 2) : '??' }}
                </div>
                <div>
                    <div class="font-semibold text-brand-dark text-sm">
                        {{ $consultation->doctor?->name ?? 'Unassigned Doctor' }}
                    </div>
                    <div class="text-xs text-brand-mid">
                        {{ $consultation->doctor?->doctorProfile?->specialty ?? 'Pending Assignment' }}
                        <span class="hidden sm:inline">·</span><br class="sm:hidden" /> Started {{ $consultation->created_at->diffForHumans() }}
                    </div>
                </div>
            </div>
            <div class="flex items-center gap-3 w-full sm:w-auto justify-between sm:justify-end">
                <span class="text-xs font-bold px-2.5 py-1 rounded-full
                    {{ $consultation->status === \App\Enums\ConsultationStatus::Active
                        ? 'bg-green-100 text-green-700'
                        : ($consultation->status === \App\Enums\ConsultationStatus::Resolved
                            ? 'bg-gray-100 text-gray-500'
                            : 'bg-orange-100 text-orange-700') }}">
                    {{ $consultation->status->label() }}
                </span>
                <a href="{{ route('dashboard.consultations.index') }}"
                   class="text-xs border border-brand-border text-brand-mid
                          px-3 py-1.5 rounded-lg hover:bg-brand-bg3 transition-colors">
                    ← Back
                </a>
            </div>
        </div>

        {{-- Original symptoms --}}
        <div class="px-5 py-4 bg-brand-bg border-b border-brand-border">
            <div class="text-xs font-semibold text-brand-mid mb-1 uppercase tracking-wide">
                Your Original Symptoms
            </div>
            <p class="text-sm text-brand-dark leading-relaxed">
                {{ $consultation->symptoms_summary }}
            </p>
        </div>

        {{-- Live chat thread --}}
        <livewire:consultations.consultation-thread
            :consultation="$consultation" />
    </div>

@endsection