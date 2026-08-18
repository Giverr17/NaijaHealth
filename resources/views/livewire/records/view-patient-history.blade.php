<div>
    @section('topbar')
        <x-topbar title="Patient History" breadcrumb="Records / View History" />
    @endsection

    <div class="mb-6 flex items-start justify-between gap-4">
        <div>
            <h2 class="font-heading text-2xl font-bold text-brand-dark">{{ $patient->name }}'s Medical History</h2>
            <p class="text-sm text-brand-mid mt-1">
                UID: <span class="font-mono text-brand-dark">{{ $patient->patient_uid ?? '—' }}</span>
                &nbsp;·&nbsp; {{ $patient->state ?? 'State unknown' }}
                &nbsp;·&nbsp; {{ $patient->phone ?? 'No phone' }}
            </p>
        </div>
        <a href="{{ route('records.find') }}" wire:navigate
           class="shrink-0 border border-brand-border hover:bg-brand-bg3 text-brand-dark px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
            ← Back to Search
        </a>
    </div>

    {{-- CONSULTATIONS --}}
    <section class="mb-8">
        <h3 class="font-heading text-lg font-bold text-brand-dark mb-4 flex items-center gap-2">
            <span>🩺</span> Consultations ({{ $consultations->count() }})
        </h3>

        @if($consultations->isEmpty())
            <div class="bg-white rounded-[14px] border border-brand-border p-6 text-center text-brand-mid shadow-sm">
                <p class="text-sm">No consultation records found.</p>
            </div>
        @else
            <div class="space-y-3">
                @foreach($consultations as $consultation)
                    <div class="bg-white rounded-[14px] border border-brand-border p-5 shadow-sm">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <p class="font-semibold text-brand-dark text-sm">
                                    {{ $consultation->symptoms_summary ?? 'General Consultation' }}
                                </p>
                                <p class="text-xs text-brand-mid mt-1">
                                    Doctor: {{ $consultation->doctor->name ?? '—' }}
                                    &nbsp;·&nbsp; {{ $consultation->created_at->format('M d, Y') }}
                                </p>
                            </div>
                            <span class="shrink-0 inline-flex items-center px-2.5 py-1 rounded-full text-xs font-semibold border
                                {{ $consultation->status->value === 'resolved'
                                    ? 'bg-green-50 text-green-700 border-green-200'
                                    : 'bg-blue-50 text-blue-700 border-blue-200' }}">
                                {{ $consultation->status->label() }}
                            </span>
                        </div>
                        @if($consultation->messages->isNotEmpty())
                            <p class="text-xs text-brand-mid mt-2">{{ $consultation->messages->count() }} message(s) exchanged</p>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif
    </section>

    {{-- LAB ORDERS & RESULTS --}}
    <section>
        <h3 class="font-heading text-lg font-bold text-brand-dark mb-4 flex items-center gap-2">
            <span>🧪</span> Lab Orders & Results ({{ $labOrders->count() }})
        </h3>

        @if($labOrders->isEmpty())
            <div class="bg-white rounded-[14px] border border-brand-border p-6 text-center text-brand-mid shadow-sm">
                <p class="text-sm">No lab orders found.</p>
            </div>
        @else
            <div class="bg-white rounded-[14px] border border-brand-border overflow-hidden shadow-sm">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr>
                                <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border">Test</th>
                                <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border">Ordered By</th>
                                <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border">Status</th>
                                <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border">Findings</th>
                                <th class="px-5 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border">Date</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm divide-y divide-brand-border">
                            @foreach($labOrders as $order)
                                <tr class="hover:bg-brand-bg/20 transition-colors">
                                    <td class="px-5 py-4 font-semibold text-brand-dark">{{ $order->test->name ?? '—' }}</td>
                                    <td class="px-5 py-4 text-brand-mid">{{ $order->doctor->name ?? '—' }}</td>
                                    <td class="px-5 py-4"><x-lab-status-badge :status="$order->status" /></td>
                                    <td class="px-5 py-4 text-brand-mid text-xs">
                                        {{ $order->result?->findings ?? '—' }}
                                    </td>
                                    <td class="px-5 py-4 text-brand-mid text-xs">{{ $order->created_at->format('M d, Y') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif
    </section>
</div>
