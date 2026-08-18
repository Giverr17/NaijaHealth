<div>
    @section('topbar')
        <x-topbar title="Request Record Access" breadcrumb="Records / Request Access" />
    @endsection

    <div class="max-w-xl mx-auto">
        <div class="mb-6">
            <h2 class="font-heading text-2xl font-bold text-brand-dark">Request Access to Medical Records</h2>
            <p class="text-sm text-brand-mid mt-1">The patient will be notified and must approve your request before you can view their history.</p>
        </div>

        {{-- Patient Card --}}
        <div class="bg-white rounded-[14px] border border-brand-border p-5 shadow-sm mb-6 flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center text-2xl shrink-0">
                👤
            </div>
            <div>
                <p class="font-bold text-brand-dark text-base">{{ $patient->name }}</p>
                <p class="text-xs text-brand-mid mt-0.5">
                    UID: <span class="font-mono text-brand-dark">{{ $patient->patient_uid ?? '—' }}</span>
                    &nbsp;·&nbsp; {{ $patient->state ?? 'State not set' }}
                </p>
            </div>
        </div>

        {{-- Request Form --}}
        <div class="bg-white rounded-[14px] border border-brand-border p-6 shadow-sm">
            <form wire:submit="submitRequest" class="space-y-5">

                <div>
                    <label for="access-reason" class="block text-xs font-semibold text-brand-mid mb-1.5">
                        Reason for Access Request <span class="text-red-500">*</span>
                    </label>
                    <textarea id="access-reason"
                              wire:model="reason"
                              rows="5"
                              placeholder="Describe why you need access to this patient's full medical history (e.g. referred for specialist consultation, emergency treatment)…"
                              class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans resize-none"></textarea>
                    @error('reason') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>

                {{-- Info note --}}
                <div class="bg-blue-50 border border-blue-200 rounded-lg px-4 py-3 text-xs text-blue-800 flex gap-2">
                    <span class="shrink-0">ℹ️</span>
                    <span>If approved, access will be valid for <strong>48 hours</strong>. Your name and state (<strong>{{ auth()->user()->state ?? 'not set' }}</strong>) will be shared with the patient.</span>
                </div>

                <div class="flex gap-3 pt-1">
                    <button type="submit"
                            class="flex-1 bg-primary hover:bg-primary-light text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition-colors text-center">
                        <span wire:loading.remove wire:target="submitRequest">Send Request</span>
                        <span wire:loading wire:target="submitRequest">Sending…</span>
                    </button>
                    <a href="{{ route('records.find') }}" wire:navigate
                       class="px-4 py-2.5 border border-brand-border rounded-lg text-sm font-semibold text-brand-dark hover:bg-brand-bg3 transition-colors text-center">
                        Cancel
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
