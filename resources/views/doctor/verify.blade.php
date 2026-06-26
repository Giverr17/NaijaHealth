@extends('layouts.guest')
@section('title', 'Verify Your Medical Credentials — NaijaHealth')

@section('content')
<div class="max-w-2xl mx-auto w-full">
    <!-- Intro Banner -->
    <div class="bg-gradient-to-r from-primary to-primary-light rounded-[14px] p-6 text-white mb-6 text-center shadow-sm">
        <div class="text-4xl mb-3">🛡️</div>
        <h2 class="font-heading text-2xl font-bold mb-2">Doctor Credential Verification</h2>
        <p class="text-sm text-white/90 leading-relaxed max-w-lg mx-auto mb-4">
            To protect our patients, all doctors must be verified against the Medical and Dental Council of Nigeria (MDCN) register before accessing the platform.
        </p>
        <div class="inline-block bg-black/20 rounded-full px-3 py-1 text-xs font-semibold">
            🔒 Your documents are stored securely and privately
        </div>
    </div>

    <!-- Progress Bar -->
    <div class="flex items-center justify-between mb-6 px-4">
        <div class="flex flex-col items-center flex-1">
            <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center text-white text-xs font-bold shadow-sm z-10 relative">1</div>
            <span class="text-xs font-bold text-primary mt-2 text-center">Personal & MDCN Details</span>
        </div>
        <div class="h-1 bg-gray-200 flex-1 -ml-10 -mr-10 z-0 relative top-[-10px]"></div>
        <div class="flex flex-col items-center flex-1">
            <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 text-xs font-bold z-10 relative">2</div>
            <span class="text-xs font-semibold text-gray-400 mt-2 text-center">Upload Documents</span>
        </div>
        <div class="h-1 bg-gray-200 flex-1 -ml-10 -mr-10 z-0 relative top-[-10px]"></div>
        <div class="flex flex-col items-center flex-1">
            <div class="w-8 h-8 rounded-full bg-gray-200 flex items-center justify-center text-gray-500 text-xs font-bold z-10 relative">3</div>
            <span class="text-xs font-semibold text-gray-400 mt-2 text-center">Review & Submit</span>
        </div>
    </div>

    <!-- Main Form Card -->
    <div class="bg-white rounded-[14px] border border-brand-border overflow-hidden shadow-sm text-left">
        <div class="px-5 py-4 border-b border-brand-border flex items-center justify-between bg-brand-bg/50">
            <h3 class="font-bold text-brand-dark">Step 1 of 3 — Personal & MDCN Details</h3>
            <span class="text-xs text-brand-mid font-semibold">Step 1 of 3</span>
        </div>
        
        <div class="p-6">
            <div class="text-xs uppercase tracking-widest text-brand-mid font-bold mb-4">Personal Information</div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">First Name</label>
                    <input type="text" value="Emeka" readonly class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-gray-50 text-brand-dark font-sans focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">Last Name</label>
                    <input type="text" value="Nwosu" readonly class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-gray-50 text-brand-dark font-sans focus:outline-none">
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-xs font-semibold text-brand-mid mb-1.5">Full Legal Name as on MDCN Register</label>
                <input type="text" placeholder="e.g. Emeka Ola Nwosu" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
                <p class="text-xs text-brand-mid mt-1">This must match your name exactly as it appears on the MDCN register</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">Email Address</label>
                    <input type="email" value="doctor@naijahealth.test" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">Phone Number</label>
                    <input type="tel" placeholder="+234..." class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
                </div>
            </div>

            <div class="border-t border-brand-border my-6"></div>

            <div class="text-xs uppercase tracking-widest text-brand-mid font-bold mb-4">MDCN Registration Details</div>

            <div class="mb-4">
                <label class="block text-xs font-semibold text-brand-mid mb-1.5">MDCN Registration Number</label>
                <input type="text" placeholder="MD/YYYY/NNNNN" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans mb-2">
                <p class="text-xs text-brand-mid mb-2">Your unique Medical and Dental Council of Nigeria number</p>
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 text-xs text-blue-700 leading-relaxed">
                    ℹ️ Your MDCN number can be found on your medical license certificate or by contacting the MDCN at mdcn.gov.ng
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">Medical Specialty</label>
                    <select class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
                        <option>Select Specialty...</option>
                        <option>General Practice</option>
                        <option>Paediatrics</option>
                        <option>Obstetrics & Gynaecology</option>
                        <option>Cardiology</option>
                        <option>Surgery</option>
                        <option>Psychiatry</option>
                        <option>Ophthalmology</option>
                        <option>Dermatology</option>
                        <option>Internal Medicine</option>
                        <option>Emergency Medicine</option>
                        <option>Radiology</option>
                        <option>Other</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">Years of Experience</label>
                    <select class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
                        <option>1–5 years</option>
                        <option>6–10 years</option>
                        <option>11–15 years</option>
                        <option>16–20 years</option>
                        <option>20+ years</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-brand-mid mb-1.5">NMA Membership Number <span class="text-gray-400 font-normal">(Optional)</span></label>
                <input type="text" placeholder="NMA/..." class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans mb-1">
                <p class="text-xs text-brand-mid">Nigerian Medical Association membership number</p>
            </div>

            <div class="border-t border-brand-border my-6"></div>

            <div class="text-xs uppercase tracking-widest text-brand-mid font-bold mb-4">Current Practice</div>

            <div class="mb-4">
                <label class="block text-xs font-semibold text-brand-mid mb-1.5">Hospital / Clinic Name</label>
                <input type="text" placeholder="e.g. Lagos University Teaching Hospital" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <div>
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">State of Practice</label>
                    <select class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
                        <option>Lagos</option>
                        <option>Abuja (FCT)</option>
                        <option>Rivers</option>
                        <option>Kano</option>
                        <option>Oyo</option>
                        <option>Enugu</option>
                        <!-- Other states omitted for brevity -->
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">City / LGA</label>
                    <input type="text" placeholder="e.g. Surulere" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
                </div>
            </div>

            <div class="mb-4">
                <label class="block text-xs font-semibold text-brand-mid mb-1.5">Hospital / Clinic Address</label>
                <textarea rows="2" placeholder="Full street address..." class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans"></textarea>
            </div>

            <div class="border-t border-brand-border my-6"></div>

            <div class="bg-brand-bg3 border border-brand-border rounded-lg p-4 flex items-start gap-3">
                <div class="text-xl">🔒</div>
                <p class="text-sm text-brand-dark leading-relaxed">
                    Your submitted information and documents are protected under Nigeria's Data Protection Regulation (NDPR). They will only be accessed by NaijaHealth administrators for verification purposes and will never be shared with third parties.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mt-8">
                <button type="button" class="w-full sm:w-auto border border-brand-border text-brand-mid hover:bg-brand-bg3 px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
                    &larr; Back to Login
                </button>
                <button type="button" class="w-full sm:w-auto bg-primary hover:bg-primary-light text-white px-6 py-2.5 rounded-lg text-sm font-semibold transition-colors shadow-sm">
                    Continue to Documents &rarr;
                </button>
            </div>
        </div>
    </div>
</div>
@endsection
