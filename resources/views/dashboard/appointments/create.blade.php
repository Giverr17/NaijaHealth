@extends('layouts.app')
@section('title', 'Book Appointment – NaijaHealth')

@section('topbar')
    <x-topbar title="Book Appointment" breadcrumb="Dashboard / Appointments / Book" />
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Form Side -->
        <div class="bg-white rounded-card border border-brand-border shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-brand-border">
                <h3 class="font-heading text-lg font-bold text-brand-dark">Booking Details</h3>
            </div>
            <div class="p-5 space-y-5">
                
                <div>
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">Select Doctor</label>
                    <select class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans text-brand-dark">
                        <option value="">Select Doctor</option>
                        <option>Dr. Emeka Nwosu (General Practice)</option>
                        <option>Dr. Fatima Bello (Maternity)</option>
                        <option>Dr. Chidi Eze (Paediatrics)</option>
                        <option>Dr. Sule Musa (Cardiology)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">Reason for Visit</label>
                    <select class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans text-brand-dark">
                        <option value="">Select Reason</option>
                        <option>Routine Checkup</option>
                        <option>Follow-up Visit</option>
                        <option>New Symptoms</option>
                        <option>Prescription Renewal</option>
                        <option>Vaccination / Immunization</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">Preferred Date</label>
                    <input type="date" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans text-brand-dark">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">Additional Notes (Optional)</label>
                    <textarea rows="3" placeholder="Any specific requirements or previous history..." class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans text-brand-dark resize-none"></textarea>
                </div>

                <div class="pt-2">
                    <button type="button" class="w-full bg-primary hover:bg-primary-light text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition-colors">Confirm Booking</button>
                </div>

            </div>
        </div>

        <!-- Available Slots Side -->
        <div class="bg-white rounded-card border border-brand-border shadow-sm h-fit overflow-hidden">
            <div class="px-5 py-4 border-b border-brand-border">
                <h3 class="font-heading text-lg font-bold text-brand-dark">Available Time Slots</h3>
                <p class="text-xs text-brand-mid mt-1">For selected date: <strong>Select a date first</strong></p>
            </div>
            <div class="p-5">
                
                <div class="grid grid-cols-3 gap-3 mb-6">
                    <button class="bg-green-50 border border-green-200 text-green-700 hover:bg-green-100 rounded-lg py-2 text-sm font-semibold transition-colors">09:00 AM</button>
                    <button class="bg-gray-100 border border-gray-200 text-gray-400 line-through rounded-lg py-2 text-sm font-semibold cursor-not-allowed">09:30 AM</button>
                    <button class="bg-gray-100 border border-gray-200 text-gray-400 line-through rounded-lg py-2 text-sm font-semibold cursor-not-allowed">10:00 AM</button>
                    
                    <button class="bg-green-50 border border-green-200 text-green-700 hover:bg-green-100 rounded-lg py-2 text-sm font-semibold transition-colors">10:30 AM</button>
                    <button class="bg-green-50 border border-green-200 text-green-700 hover:bg-green-100 rounded-lg py-2 text-sm font-semibold transition-colors">11:00 AM</button>
                    <button class="bg-gray-100 border border-gray-200 text-gray-400 line-through rounded-lg py-2 text-sm font-semibold cursor-not-allowed">11:30 AM</button>
                </div>

                <div class="flex items-center justify-center gap-6 text-xs text-brand-mid border-t border-brand-border pt-4">
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full bg-green-500"></div> Available
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-3 h-3 rounded-full bg-gray-300"></div> Booked
                    </div>
                </div>

            </div>
        </div>

    </div>
@endsection
