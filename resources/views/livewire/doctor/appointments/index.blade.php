<div>
    @section('topbar')
        <x-topbar title="Manage Appointments" breadcrumb="Doctor / Appointments" />
    @endsection

    <div class="mb-6">
        <h2 class="font-heading text-2xl font-bold text-brand-dark">Appointment Management</h2>
        <p class="text-sm text-brand-mid mt-1">Review and manage patient appointment requests.</p>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">{{ session('success') }}</div>
    @endif

    {{-- Stats --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-[14px] border border-brand-border p-5 shadow-sm border-l-4 border-l-blue-500">
            <div class="text-brand-mid text-xs font-bold uppercase tracking-wider mb-1">Today's Appointments</div>
            <div class="font-heading text-3xl font-bold text-brand-dark">{{ $stats['today'] }}</div>
        </div>
        <div class="bg-white rounded-[14px] border border-brand-border p-5 shadow-sm border-l-4 border-l-orange-500">
            <div class="text-brand-mid text-xs font-bold uppercase tracking-wider mb-1">Awaiting Confirmation</div>
            <div class="font-heading text-3xl font-bold text-brand-dark">{{ $stats['pending'] }}</div>
        </div>
        <div class="bg-white rounded-[14px] border border-brand-border p-5 shadow-sm border-l-4 border-l-green-500">
            <div class="text-brand-mid text-xs font-bold uppercase tracking-wider mb-1">Confirmed</div>
            <div class="font-heading text-3xl font-bold text-brand-dark">{{ $stats['confirmed'] }}</div>
        </div>
    </div>

    {{-- Filters --}}
    <div class="bg-white p-4 rounded-[14px] border border-brand-border mb-5 shadow-sm flex flex-col md:flex-row gap-4">
        <select wire:model.live="statusFilter" class="w-full md:w-48 px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors">
            <option value="">All Statuses</option>
            @foreach(\App\Enums\AppointmentStatus::options() as $opt)
                <option value="{{ $opt['value'] }}">{{ $opt['label'] }}</option>
            @endforeach
        </select>
        <input wire:model.live="dateFilter" type="date" class="w-full md:w-48 px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors" placeholder="Filter by date">
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-[14px] border border-brand-border overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border">Patient</th>
                        <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border">Date</th>
                        <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border">Time</th>
                        <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border">Reason</th>
                        <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border">Status</th>
                        <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-brand-border">
                    @forelse($appointments as $appointment)
                        <tr class="hover:bg-brand-bg/30 transition-colors">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-brand-bg3 flex items-center justify-center text-xs font-bold text-primary">
                                        {{ substr($appointment->patient->name, 0, 2) }}
                                    </div>
                                    <div>
                                        <span class="font-bold text-brand-dark block">{{ $appointment->patient->name }}</span>
                                        <span class="text-xs text-brand-mid">{{ $appointment->patient->email }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 font-medium text-brand-dark">{{ $appointment->appointment_date->format('M d, Y') }}</td>
                            <td class="px-5 py-4 text-brand-mid">{{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}</td>
                            <td class="px-5 py-4 text-brand-mid">{{ $appointment->visit_type ?? '—' }}</td>
                            <td class="px-5 py-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider
                                    @if($appointment->status === \App\Enums\AppointmentStatus::Pending) bg-orange-100 text-orange-700
                                    @elseif($appointment->status === \App\Enums\AppointmentStatus::Confirmed) bg-blue-100 text-blue-700
                                    @elseif($appointment->status === \App\Enums\AppointmentStatus::Completed) bg-green-100 text-green-700
                                    @else bg-red-100 text-red-700 @endif">
                                    {{ $appointment->status->label() }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    @if($appointment->status === \App\Enums\AppointmentStatus::Pending)
                                        <button wire:click="confirm({{ $appointment->id }})" class="bg-primary hover:bg-primary-light text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">Confirm</button>
                                        <button wire:click="cancel({{ $appointment->id }})" class="border border-red-200 text-red-500 hover:bg-red-50 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">Decline</button>
                                    @elseif($appointment->status === \App\Enums\AppointmentStatus::Confirmed)
                                        <button wire:click="complete({{ $appointment->id }})" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">Complete</button>
                                    @else
                                        <span class="text-xs text-brand-mid italic">{{ $appointment->status->label() }}</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-brand-mid">
                                <div class="text-4xl mb-3 opacity-30">📅</div>
                                <p class="font-semibold">No appointments found.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($appointments->hasPages())
            <div class="px-5 py-4 border-t border-brand-border bg-brand-bg/20">{{ $appointments->links() }}</div>
        @endif
    </div>
</div>
