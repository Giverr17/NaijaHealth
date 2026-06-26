<div>
    @section('topbar')
        <x-topbar title="Book Appointment" breadcrumb="Dashboard / Appointments / Book" />
    @endsection

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        {{-- Form Side --}}
        <div class="bg-white rounded-card border border-brand-border shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-brand-border">
                <h3 class="font-heading text-lg font-bold text-brand-dark">Booking Details</h3>
            </div>
            <form wire:submit="submit" class="p-5 space-y-5">

                <div>
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">Select Doctor</label>
                    <select wire:model.live="doctor_id" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors">
                        <option value="">Select Doctor</option>
                        @foreach($doctors as $doctor)
                            <option value="{{ $doctor->id }}">{{ $doctor->name }} ({{ $doctor->specialization ?? 'General Practice' }})</option>
                        @endforeach
                    </select>
                    @error('doctor_id') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">Reason for Visit</label>
                    <select wire:model="reason" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors">
                        <option value="">Select Reason</option>
                        <option value="Routine Checkup">Routine Checkup</option>
                        <option value="Follow-up Visit">Follow-up Visit</option>
                        <option value="New Symptoms">New Symptoms</option>
                        <option value="Prescription Renewal">Prescription Renewal</option>
                        <option value="Vaccination / Immunization">Vaccination / Immunization</option>
                    </select>
                    @error('reason') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">Preferred Date</label>
                    <input wire:model.live="appointment_date" type="date" min="{{ date('Y-m-d') }}"
                        class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors">
                    @error('appointment_date') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">Additional Notes (Optional)</label>
                    <textarea wire:model="notes" rows="3" placeholder="Any specific requirements or previous history..."
                        class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors resize-none"></textarea>
                </div>

                {{-- Selected slot display --}}
                @if($appointment_time)
                    <div class="bg-green-50 border border-green-200 rounded-lg p-3 flex items-center gap-3">
                        <span class="text-green-600 text-lg">✅</span>
                        <div>
                            <p class="text-sm font-bold text-green-800">Selected Time Slot</p>
                            <p class="text-xs text-green-600">{{ \Carbon\Carbon::createFromFormat('H:i', $appointment_time)->format('h:i A') }}</p>
                        </div>
                    </div>
                @endif

                <div class="pt-2">
                    <button type="submit" @if(!$appointment_time) disabled @endif
                        class="w-full bg-primary hover:bg-primary-light text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition-colors disabled:opacity-50 disabled:cursor-not-allowed">
                        Confirm Booking
                    </button>
                </div>
            </form>
        </div>

        {{-- Available Slots Side --}}
        <div class="bg-white rounded-card border border-brand-border shadow-sm h-fit overflow-hidden">
            <div class="px-5 py-4 border-b border-brand-border">
                <h3 class="font-heading text-lg font-bold text-brand-dark">Available Time Slots</h3>
                <p class="text-xs text-brand-mid mt-1">
                    @if($doctor_id && $appointment_date)
                        For: <strong>{{ $appointment_date }}</strong>
                    @else
                        Select a doctor and date to see available slots.
                    @endif
                </p>
            </div>
            <div class="p-5">
                @if(count($availableSlots) > 0)
                    <div class="grid grid-cols-3 gap-3 mb-6">
                        @foreach($availableSlots as $slot)
                            @if($slot['available'])
                                <button wire:click="selectSlot('{{ $slot['time'] }}')"
                                    class="{{ $appointment_time === $slot['time'] ? 'bg-primary text-white border-primary' : 'bg-green-50 border-green-200 text-green-700 hover:bg-green-100' }} border rounded-lg py-2 text-sm font-semibold transition-colors">
                                    {{ $slot['display'] }}
                                </button>
                            @else
                                <button disabled
                                    class="bg-gray-100 border border-gray-200 text-gray-400 line-through rounded-lg py-2 text-sm font-semibold cursor-not-allowed">
                                    {{ $slot['display'] }}
                                </button>
                            @endif
                        @endforeach
                    </div>
                    @error('appointment_time') <div class="text-red-500 text-xs mb-4">{{ $message }}</div> @enderror

                    <div class="flex items-center justify-center gap-6 text-xs text-brand-mid border-t border-brand-border pt-4">
                        <div class="flex items-center gap-2">
                            <div class="w-3 h-3 rounded-full bg-green-500"></div> Available
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-3 h-3 rounded-full bg-gray-300"></div> Booked
                        </div>
                        <div class="flex items-center gap-2">
                            <div class="w-3 h-3 rounded-full bg-primary"></div> Selected
                        </div>
                    </div>
                @else
                    <div class="text-center py-8 text-brand-mid">
                        <div class="text-4xl mb-3 opacity-30">📅</div>
                        <p class="text-sm">Select a doctor and date above to view available time slots.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
