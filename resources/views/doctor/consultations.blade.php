@extends('layouts.app')
@section('title', 'Patient Consultations – NaijaHealth')

@section('topbar')
    <x-topbar title="Patient Consultations" breadcrumb="Doctor Panel / Consultations" />
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 h-[calc(100vh-140px)]">
        
        <!-- Left: Patient Queue -->
        <div class="bg-white rounded-card border border-brand-border shadow-sm flex flex-col h-full overflow-hidden">
            <div class="px-5 py-4 border-b border-brand-border flex justify-between items-center bg-brand-bg2">
                <h3 class="font-heading text-lg font-bold text-brand-dark">Patient Queue</h3>
                <span class="bg-orange-100 text-orange-700 text-xs font-bold px-2.5 py-1 rounded-full">3 Waiting</span>
            </div>
            
            <div class="flex-1 overflow-y-auto">
                <!-- Patient 1 (Active) -->
                <div class="border-b border-brand-bg2 p-4 cursor-pointer hover:bg-orange-50 transition-colors border-l-4 border-l-accent bg-orange-50/50">
                    <div class="flex justify-between items-start mb-2">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-brand-bg3 flex items-center justify-center text-sm font-bold text-primary">AO</div>
                            <div>
                                <h4 class="font-bold text-sm text-brand-dark">Amaka Okonkwo</h4>
                                <p class="text-xs text-brand-mid">Fever / Malaria Symptoms</p>
                            </div>
                        </div>
                        <span class="text-xs text-brand-mid font-semibold">10 min ago</span>
                    </div>
                    <p class="text-xs text-brand-mid line-clamp-2">"My body just dey hot since morning and my head dey ache me well well. I haven't eaten..."</p>
                </div>
                
                <!-- Patient 2 -->
                <div class="border-b border-brand-bg2 p-4 cursor-pointer hover:bg-brand-bg/50 transition-colors border-l-4 border-l-transparent">
                    <div class="flex justify-between items-start mb-2">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-brand-bg3 flex items-center justify-center text-sm font-bold text-primary">YA</div>
                            <div>
                                <h4 class="font-bold text-sm text-brand-dark">Yusuf Abdullahi</h4>
                                <p class="text-xs text-brand-mid">Stomach / Digestive Issues</p>
                            </div>
                        </div>
                        <span class="text-xs text-brand-mid font-semibold">25 min ago</span>
                    </div>
                    <p class="text-xs text-brand-mid line-clamp-2">"I have been feeling serious stomach pain since last night after eating. I have also thrown up twice."</p>
                </div>

                <!-- Patient 3 -->
                <div class="border-b border-brand-bg2 p-4 cursor-pointer hover:bg-brand-bg/50 transition-colors border-l-4 border-l-transparent">
                    <div class="flex justify-between items-start mb-2">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-brand-bg3 flex items-center justify-center text-sm font-bold text-primary">NA</div>
                            <div>
                                <h4 class="font-bold text-sm text-brand-dark">Ngozi Adaeze</h4>
                                <p class="text-xs text-brand-mid">Skin Conditions</p>
                            </div>
                        </div>
                        <span class="text-xs text-brand-mid font-semibold">1 hr ago</span>
                    </div>
                    <p class="text-xs text-brand-mid line-clamp-2">"I noticed some strange rashes on my baby's back this morning. It looks very red and he is crying constantly."</p>
                </div>
            </div>
        </div>

        <!-- Right: Thread Card -->
        <div class="bg-white rounded-card border border-brand-border shadow-sm flex flex-col h-full overflow-hidden">
            <div class="px-5 py-4 border-b border-brand-border flex items-center justify-between bg-brand-bg2">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-white border border-brand-border flex items-center justify-center text-sm font-bold text-primary">AO</div>
                    <div>
                        <h3 class="font-bold text-brand-dark">Amaka Okonkwo</h3>
                        <p class="text-xs text-brand-mid">Pidgin Preference • <span class="text-orange-600 font-semibold">Awaiting Response</span></p>
                    </div>
                </div>
                <button class="border border-green-200 text-green-600 hover:bg-green-50 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">Mark Resolved</button>
            </div>
            
            <div class="flex-1 overflow-y-auto flex flex-col gap-4 p-5 bg-brand-bg">
                <div class="bg-brand-bg3 border border-brand-border text-brand-dark rounded-xl rounded-bl-sm px-4 py-3 text-sm max-w-[80%] self-start shadow-sm">
                    <strong>Initial Complaint:</strong><br>
                    My body just dey hot since morning and my head dey ache me well well. I haven't eaten anything. Should I take malaria drug?
                    <div class="text-[10px] text-brand-mid mt-2">Today, 09:15 AM</div>
                </div>
                
                <div class="bg-brand-bg3 border border-brand-border text-brand-dark rounded-xl rounded-bl-sm px-4 py-3 text-sm max-w-[80%] self-start shadow-sm">
                    I also feel very weak when I try to stand up.
                    <div class="text-[10px] text-brand-mid mt-2">Today, 09:17 AM</div>
                </div>
            </div>
            
            <div class="p-4 border-t border-brand-border bg-white flex flex-col gap-3">
                <label class="block text-xs font-semibold text-brand-mid">Your Response</label>
                <textarea rows="4" placeholder="Type your diagnosis or advice here..." class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-brand-bg focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans text-brand-dark resize-none"></textarea>
                <div class="flex justify-end gap-3">
                    <button class="border border-brand-border text-brand-mid hover:bg-brand-bg3 px-4 py-2 rounded-lg text-sm font-semibold transition-colors">Save Draft</button>
                    <button class="bg-primary hover:bg-primary-light text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors shadow-sm">Send Response</button>
                </div>
            </div>
        </div>

    </div>
@endsection
