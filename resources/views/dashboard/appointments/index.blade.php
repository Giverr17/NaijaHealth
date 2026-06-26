@extends('layouts.app')
@section('title', 'My Appointments – NaijaHealth')

@section('topbar')
    <x-topbar title="My Appointments" breadcrumb="Dashboard / Appointments" />
@endsection

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <h2 class="font-heading text-xl text-brand-dark">Scheduled Visits</h2>
        <a href="{{ route('dashboard.appointments.create') }}" class="bg-primary hover:bg-primary-light text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors">Book New</a>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-card border border-brand-border overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3 border-b border-brand-border">Doctor</th>
                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3 border-b border-brand-border">Date & Time</th>
                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3 border-b border-brand-border">Reason</th>
                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3 border-b border-brand-border">Status</th>
                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3 border-b border-brand-border text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    <tr class="hover:bg-brand-bg/50 transition-colors">
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-brand-bg3 flex items-center justify-center text-xs font-bold text-primary">FB</div>
                                <div>
                                    <span class="font-bold text-brand-dark block">Dr. Fatima Bello</span>
                                    <span class="text-[11px] text-brand-mid">Maternity & OB-GYN</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle text-brand-mid">Oct 24, 2026<br><span class="text-xs font-semibold">10:00 AM</span></td>
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle text-brand-mid">Routine Checkup</td>
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle">
                            <span class="bg-blue-100 text-blue-700 text-xs font-bold px-2.5 py-1 rounded-full">Confirmed</span>
                        </td>
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle text-right space-x-2">
                            <button class="border border-brand-border text-brand-mid hover:bg-brand-bg3 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">Reschedule</button>
                            <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">Cancel</button>
                        </td>
                    </tr>
                    
                    <tr class="hover:bg-brand-bg/50 transition-colors">
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-brand-bg3 flex items-center justify-center text-xs font-bold text-primary">EN</div>
                                <div>
                                    <span class="font-bold text-brand-dark block">Dr. Emeka Nwosu</span>
                                    <span class="text-[11px] text-brand-mid">General Practice</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle text-brand-mid">Nov 02, 2026<br><span class="text-xs font-semibold">2:30 PM</span></td>
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle text-brand-mid">New Symptoms</td>
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle">
                            <span class="bg-orange-100 text-orange-700 text-xs font-bold px-2.5 py-1 rounded-full">Pending</span>
                        </td>
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle text-right space-x-2">
                            <button class="border border-brand-border text-brand-mid hover:bg-brand-bg3 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">Reschedule</button>
                            <button class="bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">Cancel</button>
                        </td>
                    </tr>

                    <tr class="hover:bg-brand-bg/50 transition-colors bg-brand-bg/20 opacity-70">
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-brand-bg3 flex items-center justify-center text-xs font-bold text-primary">CE</div>
                                <div>
                                    <span class="font-bold text-brand-dark block">Dr. Chidi Eze</span>
                                    <span class="text-[11px] text-brand-mid">Paediatrics</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle text-brand-mid">Sep 15, 2026<br><span class="text-xs font-semibold">11:00 AM</span></td>
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle text-brand-mid">Follow-up Visit</td>
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle">
                            <span class="bg-gray-100 text-gray-500 text-xs font-bold px-2.5 py-1 rounded-full">Completed</span>
                        </td>
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle text-right space-x-2">
                            <button class="border border-brand-border text-brand-mid hover:bg-brand-bg3 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors" disabled>Completed</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
