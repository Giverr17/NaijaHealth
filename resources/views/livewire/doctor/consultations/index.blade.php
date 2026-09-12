<div>
    @section('topbar')
        <x-topbar title="Patient Consultations" breadcrumb="Doctor / Consultations" />
    @endsection

    <div class="mb-6">
        <h2 class="font-heading text-2xl font-bold text-brand-dark">Patient Consultations</h2>
        <p class="text-sm text-brand-mid mt-1">Review and respond to patient consultation requests.</p>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">{{ session('success') }}</div>
    @endif

    {{-- Filter --}}
    <div class="bg-white p-4 rounded-[14px] border border-brand-border mb-5 shadow-sm">
        <select wire:model.live="statusFilter" class="w-full md:w-48 px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors">
            <option value="">All Statuses</option>
            @foreach(\App\Enums\ConsultationStatus::options() as $opt)
                <option value="{{ $opt['value'] }}">{{ $opt['label'] }}</option>
            @endforeach
        </select>
    </div>

    {{-- Table --}}
    <div class="bg-white rounded-[14px] border border-brand-border overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border">Patient</th>
                        <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border">Symptoms</th>
                        <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border">Submitted</th>
                        <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border">Status</th>
                        <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-brand-border">
                    @forelse($consultations as $consultation)
                        <tr class="hover:bg-brand-bg/30 transition-colors">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-brand-bg3 flex items-center justify-center text-xs font-bold text-primary">
                                        {{ substr($consultation->patient->name, 0, 2) }}
                                    </div>
                                    <div>
                                        <span class="font-bold text-brand-dark block">{{ $consultation->patient->name }}</span>
                                        <span class="text-xs text-brand-mid">{{ $consultation->patient->email }}</span>
                                    </div>
                                </div>
                            </td>
                            <td class="px-5 py-4 text-brand-mid max-w-xs truncate">{{ $consultation->symptoms_summary }}</td>
                            <td class="px-5 py-4 text-brand-mid">{{ $consultation->created_at->format('M d, Y') }}</td>
                            <td class="px-5 py-4">
                                <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider
                                    @if($consultation->status === \App\Enums\ConsultationStatus::Pending) bg-orange-100 text-orange-700
                                    @elseif($consultation->status === \App\Enums\ConsultationStatus::Active) bg-blue-100 text-blue-700
                                    @else bg-green-100 text-green-700 @endif">
                                    {{ $consultation->status->label() }}
                                </span>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <div class="flex justify-end gap-2">
                                    @if($consultation->status === \App\Enums\ConsultationStatus::Pending)
                                        <a href="{{ route('doctor.consultations.show', $consultation) }}" class="bg-white border border-brand-border text-brand-dark px-3 py-1.5 rounded-lg text-xs font-semibold hover:bg-brand-bg3 transition-colors">View</a>
                                        <button wire:click="accept({{ $consultation->id }})" class="bg-primary hover:bg-primary-light text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">Accept</button>
                                    @elseif($consultation->status === \App\Enums\ConsultationStatus::Active)
                                        <a href="{{ route('doctor.consultations.show', $consultation) }}" class="bg-white border border-brand-border text-brand-dark px-3 py-1.5 rounded-lg text-xs font-semibold hover:bg-brand-bg3 transition-colors">View Thread</a>
                                        <button wire:click="resolveConsultation({{ $consultation->id }})" class="bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">Resolve</button>
                                    @else
                                        <a href="{{ route('doctor.consultations.show', $consultation) }}" class="text-xs text-brand-mid hover:text-primary underline">View</a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-12 text-center text-brand-mid">
                                <div class="text-4xl mb-3 opacity-30">🩺</div>
                                <p class="font-semibold">No consultation requests yet.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($consultations->hasPages())
            <div class="px-5 py-4 border-t border-brand-border bg-brand-bg/20">{{ $consultations->links() }}</div>
        @endif
    </div>
</div>
