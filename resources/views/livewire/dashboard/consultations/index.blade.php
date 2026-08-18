<div>
    @section('topbar')
        <x-topbar title="My Consultations" breadcrumb="Dashboard / Consultations" />
    @endsection

    <div class="mb-6 flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
        <div>
            <h2 class="font-heading text-2xl font-bold text-brand-dark">Consultation History</h2>
            <p class="text-sm text-brand-mid mt-1">View and manage your doctor consultations.</p>
        </div>
        <a href="{{ route('dashboard.consultations.create') }}" class="bg-primary hover:bg-primary-light text-white px-5 py-2.5 rounded-lg text-sm font-semibold transition-colors shadow-sm flex items-center gap-2">
            <span>🩺</span> Request New
        </a>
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
                        <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border">Doctor</th>
                        <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border">Symptoms</th>
                        <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border">Date</th>
                        <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border">Status</th>
                    </tr>
                </thead>
                <tbody class="text-sm divide-y divide-brand-border">
                    @forelse($consultations as $consultation)
                        <tr class="hover:bg-brand-bg/30 transition-colors cursor-pointer"
                            onclick="window.location='{{ route('dashboard.consultations.show', $consultation) }}'">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-brand-bg3 flex items-center justify-center text-xs font-bold text-primary">
                                        {{ $consultation->doctor ? substr($consultation->doctor->name, 0, 2) : '??' }}
                                    </div>
                                    <span class="font-bold text-brand-dark">{{ $consultation->doctor?->name ?? 'Unassigned' }}</span>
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
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-5 py-12 text-center text-brand-mid">
                                <div class="text-4xl mb-3 opacity-30">💬</div>
                                <p class="font-semibold">No consultations yet.</p>
                                <p class="text-xs mt-1">Request your first consultation to get started.</p>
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
