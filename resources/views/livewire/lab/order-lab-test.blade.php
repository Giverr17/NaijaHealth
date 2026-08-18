<div>
    @section('topbar')
        <x-topbar title="Order Lab Test" breadcrumb="Doctor / Laboratory / Order" />
    @endsection

    <div class="mb-6">
        <h2 class="font-heading text-2xl font-bold text-brand-dark">Order a Lab Test</h2>
        <p class="text-sm text-brand-mid mt-1">Request a laboratory test for one of your patients.</p>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">{{ session('success') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Order form --}}
        <div class="bg-white rounded-[14px] border border-brand-border shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-brand-border">
                <h3 class="font-heading text-lg font-bold text-brand-dark">Test Request</h3>
            </div>
            <form wire:submit="submit" class="p-5 space-y-5">
                <div>
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">Patient</label>
                    <select wire:model="patient_id" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors">
                        <option value="">Select a patient</option>
                        @foreach($patients as $patient)
                            <option value="{{ $patient->id }}">{{ $patient->name }} ({{ $patient->email }})</option>
                        @endforeach
                    </select>
                    @error('patient_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">Lab Test</label>
                    <select wire:model="lab_test_id" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors">
                        <option value="">Select a test</option>
                        @foreach($tests as $test)
                            <option value="{{ $test->id }}">{{ $test->name }} — ₦{{ number_format($test->price, 2) }}</option>
                        @endforeach
                    </select>
                    @error('lab_test_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">Clinical Notes (Optional)</label>
                    <textarea wire:model="clinical_notes" rows="4" placeholder="Reason for the test, relevant symptoms, or instructions for the lab..."
                        class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors resize-none"></textarea>
                    @error('clinical_notes') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full bg-primary hover:bg-primary-light text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition-colors">
                        <span wire:loading.remove wire:target="submit">Order Test</span>
                        <span wire:loading wire:target="submit">Ordering...</span>
                    </button>
                </div>
            </form>
        </div>

        {{-- Recent orders --}}
        <div class="bg-white rounded-[14px] border border-brand-border shadow-sm h-fit overflow-hidden">
            <div class="px-5 py-4 border-b border-brand-border">
                <h3 class="font-heading text-lg font-bold text-brand-dark">My Recent Orders</h3>
            </div>
            <div class="p-0">
                @forelse($recentOrders as $order)
                    <div class="border-b border-brand-bg2 p-4 flex items-center justify-between gap-3">
                        <div>
                            <h4 class="font-bold text-sm text-brand-dark">{{ $order->test->name }}</h4>
                            <p class="text-xs text-brand-mid">{{ $order->patient->name }} • {{ $order->created_at->format('M d, Y') }}</p>
                        </div>
                        <x-lab-status-badge :status="$order->status" />
                    </div>
                @empty
                    <div class="p-6 text-center text-brand-mid text-sm">You have not ordered any tests yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
