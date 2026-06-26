@extends('layouts.app')
@section('title', 'Manage Appointments – NaijaHealth')

@section('topbar')
    <x-topbar title="Manage Appointments" breadcrumb="Doctor Panel / Appointments" />
@endsection

@section('content')
    <!-- Filter Bar -->
    <div class="bg-white rounded-card border border-brand-border p-4 mb-6 shadow-sm flex flex-col sm:flex-row gap-4 items-end">
        <div class="w-full sm:w-1/3">
            <label class="block text-xs font-semibold text-brand-mid mb-1.5">Filter by Status</label>
            <select class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans text-brand-dark">
                <option value="all">All Appointments</option>
                <option value="pending">Pending Approval</option>
                <option value="confirmed">Confirmed</option>
                <option value="completed">Completed</option>
            </select>
        </div>
        <div class="w-full sm:w-1/3">
            <label class="block text-xs font-semibold text-brand-mid mb-1.5">Select Date</label>
            <input type="date" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans text-brand-dark">
        </div>
        <div class="w-full sm:w-auto">
            <button class="w-full sm:w-auto border border-primary text-primary hover:bg-brand-bg3 px-6 py-2.5 rounded-lg text-sm font-semibold transition-colors">Apply Filter</button>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-card border border-brand-border overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3 border-b border-brand-border">Patient Info</th>
                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3 border-b border-brand-border">Date & Time</th>
                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3 border-b border-brand-border">Reason for Visit</th>
                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3 border-b border-brand-border">Status</th>
                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3 border-b border-brand-border text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    <!-- Pending Row -->
                    <tr class="hover:bg-brand-bg/50 transition-colors">
                        <td class="px-4 py-4 border-b border-brand-bg2 align-middle">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-brand-bg3 flex items-center justify-center text-xs font-bold text-primary">KE</div>
                                <div>
                                    <span class="font-bold text-brand-dark block">Kelechi Eze</span>
                                    <span class="text-[11px] text-brand-mid">0801 234 5678</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-4 border-b border-brand-bg2 align-middle text-brand-mid">
                            <span class="font-semibold text-brand-dark block">Nov 02, 2026</span>
                            <span class="text-xs">2:30 PM</span>
                        </td>
                        <td class="px-4 py-4 border-b border-brand-bg2 align-middle">
                            <span class="text-brand-dark font-medium block">New Symptoms</span>
                            <span class="text-[11px] text-brand-mid">Needs urgent checkup for chest pain</span>
                        </td>
                        <td class="px-4 py-4 border-b border-brand-bg2 align-middle">
                            <span class="bg-orange-100 text-orange-700 text-xs font-bold px-2.5 py-1 rounded-full">Pending</span>
                        </td>
                        <td class="px-4 py-4 border-b border-brand-bg2 align-middle text-right space-x-2">
                            <button class="bg-green-500 hover:bg-green-600 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">Approve</button>
                            <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">Decline</button>
                        </td>
                    </tr>
                    
                    <!-- Confirmed Row -->
                    <tr class="hover:bg-brand-bg/50 transition-colors">
                        <td class="px-4 py-4 border-b border-brand-bg2 align-middle">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-brand-bg3 flex items-center justify-center text-xs font-bold text-primary">AO</div>
                                <div>
                                    <span class="font-bold text-brand-dark block">Amaka Okonkwo</span>
                                    <span class="text-[11px] text-brand-mid">0809 876 5432</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-4 border-b border-brand-bg2 align-middle text-brand-mid">
                            <span class="font-semibold text-brand-dark block">Oct 24, 2026</span>
                            <span class="text-xs">10:00 AM</span>
                        </td>
                        <td class="px-4 py-4 border-b border-brand-bg2 align-middle">
                            <span class="text-brand-dark font-medium block">Routine Checkup</span>
                            <span class="text-[11px] text-brand-mid">Regular monthly assessment</span>
                        </td>
                        <td class="px-4 py-4 border-b border-brand-bg2 align-middle">
                            <span class="bg-blue-100 text-blue-700 text-xs font-bold px-2.5 py-1 rounded-full">Confirmed</span>
                        </td>
                        <td class="px-4 py-4 border-b border-brand-bg2 align-middle text-right space-x-2">
                            <button class="bg-primary hover:bg-primary-light text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">Start Visit</button>
                            <button class="border border-brand-border text-brand-mid hover:bg-brand-bg3 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">Reschedule</button>
                        </td>
                    </tr>

                    <!-- Completed Row -->
                    <tr class="hover:bg-brand-bg/50 transition-colors bg-brand-bg/20 opacity-80">
                        <td class="px-4 py-4 border-b border-brand-bg2 align-middle">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-full bg-brand-bg3 flex items-center justify-center text-xs font-bold text-primary">CN</div>
                                <div>
                                    <span class="font-bold text-brand-dark block">Chidinma Nwosu</span>
                                    <span class="text-[11px] text-brand-mid">0812 345 6789</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-4 border-b border-brand-bg2 align-middle text-brand-mid">
                            <span class="font-semibold text-brand-dark block">Oct 10, 2026</span>
                            <span class="text-xs">1:00 PM</span>
                        </td>
                        <td class="px-4 py-4 border-b border-brand-bg2 align-middle">
                            <span class="text-brand-dark font-medium block">Prescription Renewal</span>
                            <span class="text-[11px] text-brand-mid">-</span>
                        </td>
                        <td class="px-4 py-4 border-b border-brand-bg2 align-middle">
                            <span class="bg-gray-100 text-gray-600 text-xs font-bold px-2.5 py-1 rounded-full">Completed</span>
                        </td>
                        <td class="px-4 py-4 border-b border-brand-bg2 align-middle text-right space-x-2">
                            <button class="border border-brand-border text-brand-mid hover:bg-brand-bg3 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">View Notes</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
