@extends('layouts.app')
@section('title', 'My Consultations – NaijaHealth')

@section('topbar')
    <x-topbar title="My Consultations" breadcrumb="Dashboard / Consultations" />
@endsection

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <h2 class="font-heading text-xl text-brand-dark">Consultation History</h2>
        <a href="{{ route('dashboard.consultations.create') }}" class="bg-primary hover:bg-primary-light text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors">Request New</a>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-card border border-brand-border overflow-hidden shadow-sm mb-6">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3 border-b border-brand-border">Doctor / Specialist</th>
                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3 border-b border-brand-border">Symptom Summary</th>
                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3 border-b border-brand-border">Date</th>
                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3 border-b border-brand-border">Status</th>
                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3 border-b border-brand-border text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    <tr class="hover:bg-brand-bg/50 transition-colors">
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-brand-bg3 flex items-center justify-center text-xs font-bold text-primary">SM</div>
                                <span class="font-bold text-brand-dark">Dr. Sule Musa</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle text-brand-mid">Child Fever (Active)</td>
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle text-brand-mid">Today, 9:00 AM</td>
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle">
                            <span class="bg-blue-100 text-blue-700 text-xs font-bold px-2.5 py-1 rounded-full">Active</span>
                        </td>
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle text-right">
                            <button class="bg-accent hover:bg-accent-dark text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">View Thread</button>
                        </td>
                    </tr>
                    <tr class="hover:bg-brand-bg/50 transition-colors bg-brand-bg/20">
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-brand-bg3 flex items-center justify-center text-xs font-bold text-primary">CE</div>
                                <span class="font-bold text-brand-dark">Dr. Chidi Eze</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle text-brand-mid">Severe Headache</td>
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle text-brand-mid">Oct 10, 2026</td>
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle">
                            <span class="bg-green-100 text-green-700 text-xs font-bold px-2.5 py-1 rounded-full">Resolved</span>
                        </td>
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle text-right">
                            <button class="border border-brand-border text-brand-mid hover:bg-brand-bg3 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">View History</button>
                        </td>
                    </tr>
                    <tr class="hover:bg-brand-bg/50 transition-colors">
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-brand-bg3 flex items-center justify-center text-xs font-bold text-primary">EN</div>
                                <span class="font-bold text-brand-dark">Dr. Emeka Nwosu</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle text-brand-mid">Routine checkup advice</td>
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle text-brand-mid">Sep 25, 2026</td>
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle">
                            <span class="bg-green-100 text-green-700 text-xs font-bold px-2.5 py-1 rounded-full">Resolved</span>
                        </td>
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle text-right">
                            <button class="border border-brand-border text-brand-mid hover:bg-brand-bg3 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">View History</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Active Chat Thread -->
    <div class="bg-white rounded-card border border-brand-border shadow-sm flex flex-col h-[500px]">
        <div class="px-5 py-4 border-b border-brand-border flex items-center justify-between bg-brand-bg2">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-full bg-white border border-brand-border flex items-center justify-center text-sm font-bold text-primary">SM</div>
                <div>
                    <h3 class="font-bold text-brand-dark">Dr. Sule Musa</h3>
                    <p class="text-xs text-brand-mid">Paediatrics • <span class="text-blue-600 font-semibold">Active Session</span></p>
                </div>
            </div>
            <button class="border border-red-200 text-red-500 hover:bg-red-50 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">End Session</button>
        </div>
        
        <div class="flex-1 p-5 flex flex-col gap-4 overflow-y-auto bg-brand-bg">
            <div class="bg-primary text-white rounded-xl rounded-br-sm px-4 py-2.5 text-sm max-w-[70%] self-end shadow-sm">
                Good morning doctor. My 3-year-old child has been running a fever since last night. Temp is around 38.5C.
                <div class="text-[10px] text-white/70 text-right mt-1">09:05 AM</div>
            </div>
            
            <div class="bg-white border border-brand-border text-brand-dark rounded-xl rounded-bl-sm px-4 py-2.5 text-sm max-w-[70%] self-start shadow-sm">
                Good morning Amaka. I'm sorry to hear that. Has the child been vomiting or experiencing any diarrhea?
                <div class="text-[10px] text-brand-mid mt-1">09:08 AM</div>
            </div>
            
            <div class="bg-primary text-white rounded-xl rounded-br-sm px-4 py-2.5 text-sm max-w-[70%] self-end shadow-sm">
                No vomiting, but he has refused to eat his breakfast this morning. He just drank some water.
                <div class="text-[10px] text-white/70 text-right mt-1">09:10 AM</div>
            </div>

            <div class="bg-white border border-brand-border text-brand-dark rounded-xl rounded-bl-sm px-4 py-2.5 text-sm max-w-[70%] self-start shadow-sm">
                Okay, it is very important that he stays hydrated. You can give him paracetamol syrup according to his weight to bring the fever down. Have you noticed any rashes or skin changes?
                <div class="text-[10px] text-brand-mid mt-1">09:12 AM</div>
            </div>
        </div>
        
        <div class="p-4 border-t border-brand-border bg-white flex gap-3 items-end">
            <textarea rows="1" placeholder="Type your message..." class="flex-1 px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-brand-bg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans text-brand-dark resize-none"></textarea>
            <button class="bg-primary hover:bg-primary-light text-white w-10 h-10 rounded-lg flex items-center justify-center transition-colors shrink-0">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"></path></svg>
            </button>
        </div>
    </div>
@endsection
