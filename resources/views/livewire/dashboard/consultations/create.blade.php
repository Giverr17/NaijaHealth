<div>
    @section('topbar')
        <x-topbar title="Request Consultation" breadcrumb="Dashboard / Consultations / New" />
    @endsection

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Form Side --}}
        <div class="bg-white rounded-card border border-brand-border shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-brand-border">
                <h3 class="font-heading text-lg font-bold text-brand-dark">Consultation Details</h3>
            </div>
            <form wire:submit="submit" class="p-5 space-y-5">
                {{-- Emergency Warning --}}
                <div class="bg-orange-50 border-l-4 border-orange-400 rounded-r-lg p-3 text-xs text-orange-800 flex gap-2">
                    <span class="text-orange-500 font-bold">⚠️</span>
                    <p><strong>Emergency Notice:</strong> If you are experiencing severe chest pain, heavy bleeding, or difficulty breathing, please visit the nearest hospital immediately.</p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">Select Doctor (Optional)</label>
                    <select wire:model="doctor_id" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors">
                        <option value="">Any Available Doctor</option>
                        @foreach($doctors as $doctor)
                            <option value="{{ $doctor->id }}">{{ $doctor->name }} ({{ $doctor->specialization ?? 'General' }})</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">Symptom Category</label>
                    <select wire:model="symptoms_category" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors">
                        <option value="">Select Category</option>
                        <option>Fever / Malaria Symptoms</option>
                        <option>Stomach / Digestive Issues</option>
                        <option>Maternal / Pregnancy</option>
                        <option>Skin Conditions</option>
                        <option>Other</option>
                    </select>
                    @error('symptoms_category') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">Describe your symptoms</label>
                    <textarea wire:model="symptoms_summary" rows="5" placeholder="Please describe how you are feeling, when it started, and any other relevant details..."
                        class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors resize-none"></textarea>
                    @error('symptoms_summary') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full bg-primary hover:bg-primary-light text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition-colors">
                        Submit Request
                    </button>
                </div>
            </form>
        </div>

        {{-- Available Doctors Side --}}
        <div class="bg-white rounded-card border border-brand-border shadow-sm h-fit overflow-hidden">
            <div class="px-5 py-4 border-b border-brand-border flex items-center justify-between">
                <h3 class="font-heading text-lg font-bold text-brand-dark">Available Doctors</h3>
                <span class="bg-green-100 text-green-700 text-xs font-bold px-2.5 py-1 rounded-full">{{ $doctors->count() }} Verified</span>
            </div>
            <div class="p-0">
                @forelse($doctors as $doctor)
                    <div class="border-b border-brand-bg2 p-4 flex items-center justify-between">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-brand-bg3 flex items-center justify-center text-sm font-bold text-primary">{{ substr($doctor->name, 0, 2) }}</div>
                            <div>
                                <h4 class="font-bold text-sm text-brand-dark">{{ $doctor->name }}</h4>
                                <p class="text-xs text-brand-mid">{{ $doctor->specialization ?? 'General Practice' }}</p>
                            </div>
                        </div>
                        <span class="bg-green-100 text-green-700 text-xs font-bold px-2.5 py-1 rounded-full">Verified</span>
                    </div>
                @empty
                    <div class="p-6 text-center text-brand-mid text-sm">No verified doctors available yet.</div>
                @endforelse
            </div>
        </div>
    </div>
</div>
