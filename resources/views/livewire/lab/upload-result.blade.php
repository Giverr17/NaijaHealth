<div>
    @section('topbar')
        <x-topbar title="Upload Result" breadcrumb="Laboratory / Queue / Upload" />
    @endsection

    <div class="mb-6 flex items-center justify-between gap-4">
        <div>
            <h2 class="font-heading text-2xl font-bold text-brand-dark">Upload Test Result</h2>
            <p class="text-sm text-brand-mid mt-1">Record the findings for this lab order.</p>
        </div>
        <a href="{{ route('lab.queue') }}" class="text-sm text-brand-mid hover:text-brand-dark transition-colors">← Back to Queue</a>
    </div>

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">{{ session('error') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        {{-- Order summary --}}
        <div class="bg-white rounded-[14px] border border-brand-border shadow-sm h-fit overflow-hidden">
            <div class="px-5 py-4 border-b border-brand-border flex items-center justify-between">
                <h3 class="font-heading text-lg font-bold text-brand-dark">Order</h3>
                <x-lab-status-badge :status="$order->status" />
            </div>
            <div class="p-5 space-y-3 text-sm">
                <div>
                    <div class="text-xs font-semibold text-brand-mid uppercase tracking-wider">Test</div>
                    <div class="font-bold text-brand-dark">{{ $order->test->name }}</div>
                </div>
                <div>
                    <div class="text-xs font-semibold text-brand-mid uppercase tracking-wider">Patient</div>
                    <div class="text-brand-dark">{{ $order->patient->name }}</div>
                </div>
                <div>
                    <div class="text-xs font-semibold text-brand-mid uppercase tracking-wider">Ordered By</div>
                    <div class="text-brand-dark">{{ $order->doctor->name }}</div>
                </div>
                @if($order->clinical_notes)
                    <div>
                        <div class="text-xs font-semibold text-brand-mid uppercase tracking-wider">Clinical Notes</div>
                        <div class="text-brand-mid">{{ $order->clinical_notes }}</div>
                    </div>
                @endif
            </div>
        </div>

        {{-- Result form --}}
        <div class="lg:col-span-2 bg-white rounded-[14px] border border-brand-border shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-brand-border">
                <h3 class="font-heading text-lg font-bold text-brand-dark">Findings</h3>
            </div>
            <form wire:submit="submit" class="p-5 space-y-5">
                <div>
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">Result / Findings</label>
                    <textarea wire:model="findings" rows="8" placeholder="Enter the measured values, observations, and interpretation..."
                        class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors resize-none"></textarea>
                    @error('findings') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">Attach Result File (Optional — PDF or image, max 5MB)</label>
                    <input wire:model="resultFile" type="file" accept=".pdf,.jpg,.jpeg,.png"
                        class="w-full text-sm text-brand-mid file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-brand-bg3 file:text-primary hover:file:bg-brand-bg2">
                    <div wire:loading wire:target="resultFile" class="text-xs text-brand-mid mt-1">Uploading...</div>
                    @error('resultFile') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="pt-2 flex gap-3">
                    <button type="submit" class="bg-primary hover:bg-primary-light text-white px-5 py-2.5 rounded-lg text-sm font-semibold transition-colors">
                        <span wire:loading.remove wire:target="submit">Save Result & Notify Patient</span>
                        <span wire:loading wire:target="submit">Saving...</span>
                    </button>
                    <a href="{{ route('lab.queue') }}" class="border border-brand-border text-brand-dark hover:bg-brand-bg3 px-5 py-2.5 rounded-lg text-sm font-semibold transition-colors">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
