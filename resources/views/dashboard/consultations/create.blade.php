@extends('layouts.app')
@section('title', 'Request Consultation – NaijaHealth')

@section('topbar')
    <x-topbar title="Request Consultation" breadcrumb="Dashboard / Consultations / New" />
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        
        <!-- Form Side -->
        <div class="bg-white rounded-card border border-brand-border shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-brand-border">
                <h3 class="font-heading text-lg font-bold text-brand-dark">Consultation Details</h3>
            </div>
            <div class="p-5 space-y-5">
                
                <!-- Emergency Warning -->
                <div class="bg-orange-50 border-l-4 border-orange-400 rounded-r-lg p-3 text-xs text-orange-800 flex gap-2">
                    <span class="text-orange-500 font-bold">⚠️</span>
                    <p><strong>Emergency Notice:</strong> If you are experiencing severe chest pain, heavy bleeding, or difficulty breathing, please visit the nearest hospital emergency room immediately. Do not wait for a virtual consultation.</p>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">Select Doctor (Optional)</label>
                    <select class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans text-brand-dark">
                        <option value="">Any Available Doctor</option>
                        <option>Dr. Emeka Nwosu (General Practice)</option>
                        <option>Dr. Fatima Bello (Maternity)</option>
                        <option>Dr. Chidi Eze (Paediatrics)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">Symptom Category</label>
                    <select class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans text-brand-dark">
                        <option value="">Select Category</option>
                        <option>Fever / Malaria Symptoms</option>
                        <option>Stomach / Digestive Issues</option>
                        <option>Maternal / Pregnancy</option>
                        <option>Skin Conditions</option>
                        <option>Other</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">Describe your symptoms</label>
                    <textarea rows="5" placeholder="Please describe how you are feeling, when it started, and any other relevant details..." class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans text-brand-dark resize-none"></textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">Preferred Language for Consultation</label>
                    <select class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans text-brand-dark">
                        <option value="en">English</option>
                        <option value="pcm">Pidgin</option>
                        <option value="yo">Yorùbá</option>
                        <option value="ha">Hausa</option>
                        <option value="ig">Igbo</option>
                    </select>
                </div>

                <div class="pt-2">
                    <button type="button" class="w-full bg-primary hover:bg-primary-light text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition-colors">Submit Request</button>
                </div>

            </div>
        </div>

        <!-- Available Doctors Side -->
        <div class="bg-white rounded-card border border-brand-border shadow-sm h-fit overflow-hidden">
            <div class="px-5 py-4 border-b border-brand-border flex items-center justify-between">
                <h3 class="font-heading text-lg font-bold text-brand-dark">Available Doctors Online</h3>
                <span class="bg-green-100 text-green-700 text-xs font-bold px-2.5 py-1 rounded-full">3 Online</span>
            </div>
            <div class="p-0">
                <!-- Doctor 1 -->
                <div class="border-b border-brand-bg2 p-4 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-brand-bg3 flex items-center justify-center text-sm font-bold text-primary">EN</div>
                        <div>
                            <h4 class="font-bold text-sm text-brand-dark">Dr. Emeka Nwosu</h4>
                            <p class="text-xs text-brand-mid">General Practice • ~5m response</p>
                        </div>
                    </div>
                    <span class="bg-green-100 text-green-700 text-xs font-bold px-2.5 py-1 rounded-full">Online</span>
                </div>
                <!-- Doctor 2 -->
                <div class="border-b border-brand-bg2 p-4 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-brand-bg3 flex items-center justify-center text-sm font-bold text-primary">CE</div>
                        <div>
                            <h4 class="font-bold text-sm text-brand-dark">Dr. Chidi Eze</h4>
                            <p class="text-xs text-brand-mid">Paediatrics • ~10m response</p>
                        </div>
                    </div>
                    <span class="bg-green-100 text-green-700 text-xs font-bold px-2.5 py-1 rounded-full">Online</span>
                </div>
                <!-- Doctor 3 -->
                <div class="p-4 flex items-center justify-between opacity-60">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-full bg-brand-bg3 flex items-center justify-center text-sm font-bold text-primary">FB</div>
                        <div>
                            <h4 class="font-bold text-sm text-brand-dark">Dr. Fatima Bello</h4>
                            <p class="text-xs text-brand-mid">Maternity • Currently in session</p>
                        </div>
                    </div>
                    <span class="bg-orange-100 text-orange-700 text-xs font-bold px-2.5 py-1 rounded-full">Busy</span>
                </div>
            </div>
        </div>

    </div>
@endsection
