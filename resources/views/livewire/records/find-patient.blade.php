<div>
    @section('topbar')
        <x-topbar title="Find Patient Records" breadcrumb="Records / Find Patient" />
    @endsection

    <div class="mb-6">
        <h2 class="font-heading text-2xl font-bold text-brand-dark">Find Patient Records</h2>
        <p class="text-sm text-brand-mid mt-1">Search by Patient UID, name, or phone number to view or request access to their records.</p>
    </div>

    {{-- Search Form --}}
    <div class="bg-white rounded-[14px] border border-brand-border p-5 shadow-sm mb-6">
        <form wire:submit="search" class="flex gap-3">
            <div class="flex-1">
                <input id="patient-search-query" type="text" wire:model="query"
                       placeholder="Enter Patient UID, full name, or phone number…"
                       class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
                @error('query') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
            <button type="submit"
                    class="bg-primary hover:bg-primary-light text-white px-5 py-2.5 rounded-lg text-sm font-semibold transition-colors shrink-0">
                <span wire:loading.remove wire:target="search">🔍 Search</span>
                <span wire:loading wire:target="search">Searching…</span>
            </button>
        </form>
    </div>

    {{-- Results --}}
    @if($results !== null)
        @if($results->isEmpty())
            <div class="bg-white rounded-[14px] border border-brand-border p-10 text-center shadow-sm">
                <div class="text-4xl mb-3 opacity-30">🔍</div>
                <p class="font-semibold text-brand-dark">No patients found.</p>
                <p class="text-sm text-brand-mid mt-1">Try a different UID, name, or phone number.</p>
            </div>
        @else
            <div class="bg-white rounded-[14px] border border-brand-border overflow-hidden shadow-sm">
                <div class="px-5 py-3 border-b border-brand-border bg-brand-bg/30 text-xs font-bold text-brand-mid uppercase tracking-wide">
                    {{ $results->count() }} result(s)
                </div>
                <ul class="divide-y divide-brand-border">
                    @foreach($results as $patient)
                        @php $canAccess = $service->canAccess($doctor, $patient); @endphp
                        <li class="px-5 py-4 flex items-center justify-between gap-4 hover:bg-brand-bg/20 transition-colors">
                            <div class="min-w-0">
                                <p class="font-bold text-brand-dark text-sm">{{ $patient->name }}</p>
                                <p class="text-xs text-brand-mid mt-0.5">
                                    UID: <span class="font-mono text-brand-dark">{{ $patient->patient_uid ?? '—' }}</span>
                                    &nbsp;·&nbsp; {{ $patient->phone ?? 'No phone' }}
                                    &nbsp;·&nbsp; {{ $patient->state ?? 'State unknown' }}
                                </p>
                            </div>
                            <div class="shrink-0">
                                @if($canAccess)
                                    <a href="{{ route('records.view', $patient) }}"
                                       class="bg-primary hover:bg-primary-light text-white px-4 py-2 rounded-lg text-xs font-semibold transition-colors inline-block">
                                        📋 View Records
                                    </a>
                                @else
                                    <a href="{{ route('records.request', $patient) }}"
                                       class="border border-brand-border hover:bg-brand-bg3 text-brand-dark px-4 py-2 rounded-lg text-xs font-semibold transition-colors inline-block">
                                        🔒 Request Access
                                    </a>
                                @endif
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        @endif
    @endif
</div>
