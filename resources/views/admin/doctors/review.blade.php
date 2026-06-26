@extends('layouts.app')
@section('title', 'Review Dr. Emeka Nwosu — NaijaHealth')

@section('content')
<div class="px-6 py-8 w-full max-w-7xl mx-auto">
    <!-- Breadcrumb -->
    <div class="text-sm text-brand-mid mb-6 font-semibold">
        Admin &rsaquo; <a href="#" class="hover:text-primary transition-colors">Doctor Verifications</a> &rsaquo; <span class="text-brand-dark">Review</span>
    </div>

    <!-- Top action bar -->
    <div class="bg-white border border-brand-border rounded-[14px] p-4 mb-5 shadow-sm flex flex-col md:flex-row items-center justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-12 h-12 rounded-full bg-brand-bg3 text-primary flex items-center justify-center font-bold font-heading text-xl shrink-0">EN</div>
            <div>
                <h2 class="font-heading text-xl font-bold text-brand-dark leading-tight">Dr. Emeka Nwosu</h2>
                <div class="text-brand-mid text-sm">General Practice</div>
                <div class="text-xs text-brand-mid mt-0.5">Submitted 14 May 2026, 10:30 AM</div>
            </div>
        </div>
        
        <div class="flex items-center gap-3 w-full md:w-auto">
            <a href="#" class="w-full md:w-auto text-center border border-primary text-primary hover:bg-brand-bg3 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">
                &larr; Back to List
            </a>
            <button class="w-full md:w-auto bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors shadow-sm">
                ✗ Reject
            </button>
            <button class="w-full md:w-auto bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors shadow-sm">
                ✓ Approve
            </button>
        </div>
    </div>

    <!-- 2-column layout -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
        
        <!-- LEFT COLUMN (col-span-2) -->
        <div class="lg:col-span-2 space-y-5">
            
            <!-- Details Card -->
            <div class="bg-white rounded-[14px] border border-brand-border overflow-hidden shadow-sm">
                <div class="px-5 py-4 border-b border-brand-border bg-brand-bg/50">
                    <h3 class="font-bold text-brand-dark">Personal & MDCN Details</h3>
                </div>
                
                <div class="p-6">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-y-6 gap-x-8">
                        <div>
                            <div class="text-xs text-brand-mid mb-1 font-semibold uppercase tracking-wider">Full Legal Name</div>
                            <div class="text-sm font-medium text-brand-dark">Emeka Ola Nwosu</div>
                        </div>
                        <div>
                            <div class="text-xs text-brand-mid mb-1 font-semibold uppercase tracking-wider">MDCN Number</div>
                            <div class="text-sm font-medium text-brand-dark">MD/2020/12345</div>
                        </div>
                        <div>
                            <div class="text-xs text-brand-mid mb-1 font-semibold uppercase tracking-wider">Medical Specialty</div>
                            <div class="text-sm font-medium text-brand-dark">General Practice</div>
                        </div>
                        <div>
                            <div class="text-xs text-brand-mid mb-1 font-semibold uppercase tracking-wider">Years Experience</div>
                            <div class="text-sm font-medium text-brand-dark">6–10 years</div>
                        </div>
                        <div>
                            <div class="text-xs text-brand-mid mb-1 font-semibold uppercase tracking-wider">NMA Number</div>
                            <div class="text-sm font-medium text-brand-dark">NMA/2020/4521</div>
                        </div>
                        <div>
                            <div class="text-xs text-brand-mid mb-1 font-semibold uppercase tracking-wider">Email Address</div>
                            <div class="text-sm font-medium text-brand-dark">emeka.dr@email.com</div>
                        </div>
                        <div>
                            <div class="text-xs text-brand-mid mb-1 font-semibold uppercase tracking-wider">Phone Number</div>
                            <div class="text-sm font-medium text-brand-dark">+234 803 456 7890</div>
                        </div>
                        <div>
                            <div class="text-xs text-brand-mid mb-1 font-semibold uppercase tracking-wider">Hospital / Clinic</div>
                            <div class="text-sm font-medium text-brand-dark">Lagos University Teaching Hospital</div>
                        </div>
                        <div>
                            <div class="text-xs text-brand-mid mb-1 font-semibold uppercase tracking-wider">State of Practice</div>
                            <div class="text-sm font-medium text-brand-dark">Lagos</div>
                        </div>
                        <div>
                            <div class="text-xs text-brand-mid mb-1 font-semibold uppercase tracking-wider">City / LGA</div>
                            <div class="text-sm font-medium text-brand-dark">Surulere</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Documents Card -->
            <div class="bg-white rounded-[14px] border border-brand-border overflow-hidden shadow-sm">
                <div class="px-5 py-4 border-b border-brand-border bg-brand-bg/50">
                    <h3 class="font-bold text-brand-dark">Uploaded Documents</h3>
                </div>
                
                <div class="p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <!-- Doc 1 -->
                        <div class="bg-brand-bg3 border border-brand-border rounded-xl p-5 text-center flex flex-col items-center">
                            <div class="text-5xl mb-3">📄</div>
                            <div class="font-bold text-brand-dark mb-1">Medical License Certificate</div>
                            <div class="text-xs text-brand-mid mb-5">PDF &middot; 2.4 MB &middot; Uploaded 14 May 2026</div>
                            
                            <div class="flex gap-3 w-full">
                                <button class="flex-1 border border-primary text-primary hover:bg-white px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors bg-white/50">Preview</button>
                                <button class="flex-1 border border-primary text-primary hover:bg-white px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors bg-white/50">Download</button>
                            </div>
                        </div>

                        <!-- Doc 2 -->
                        <div class="bg-brand-bg3 border border-brand-border rounded-xl p-5 text-center flex flex-col items-center">
                            <div class="text-5xl mb-3">🪪</div>
                            <div class="font-bold text-brand-dark mb-1">Government ID (NIN Slip)</div>
                            <div class="text-xs text-brand-mid mb-5">JPG &middot; 1.1 MB &middot; Uploaded 14 May 2026</div>
                            
                            <div class="flex gap-3 w-full">
                                <button class="flex-1 border border-primary text-primary hover:bg-white px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors bg-white/50">Preview</button>
                                <button class="flex-1 border border-primary text-primary hover:bg-white px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors bg-white/50">Download</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- RIGHT COLUMN (col-span-1) -->
        <div class="space-y-5">
            
            <!-- Checklist Card -->
            <div class="bg-white rounded-[14px] border border-brand-border overflow-hidden shadow-sm">
                <div class="px-5 py-4 border-b border-brand-border bg-brand-bg/50">
                    <h3 class="font-bold text-brand-dark">Verification Checklist</h3>
                </div>
                
                <div class="p-5">
                    <p class="text-xs text-brand-mid mb-4">Check all items against the MDCN register before approving</p>

                    <a href="https://mdcn.gov.ng" target="_blank" class="block bg-blue-50 border border-blue-200 rounded-lg p-3 mb-5 hover:bg-blue-100 transition-colors">
                        <div class="flex items-center gap-2 text-sm text-blue-700 font-bold mb-1">
                            <span>🔗</span> Open MDCN Register
                        </div>
                        <div class="text-xs text-blue-500 font-medium">mdcn.gov.ng — search: MD/2020/12345</div>
                    </a>

                    <div class="space-y-2 mb-5">
                        <label class="flex items-start gap-3 p-3 rounded-lg border border-brand-border hover:bg-brand-bg3 cursor-pointer transition-colors text-sm text-brand-dark">
                            <input type="checkbox" class="mt-0.5 w-4 h-4 text-primary bg-white border-gray-300 rounded focus:ring-primary/20 cursor-pointer shrink-0">
                            <span class="leading-snug">MDCN number confirmed valid and active on mdcn.gov.ng</span>
                        </label>
                        <label class="flex items-start gap-3 p-3 rounded-lg border border-brand-border hover:bg-brand-bg3 cursor-pointer transition-colors text-sm text-brand-dark">
                            <input type="checkbox" class="mt-0.5 w-4 h-4 text-primary bg-white border-gray-300 rounded focus:ring-primary/20 cursor-pointer shrink-0">
                            <span class="leading-snug">Name on MDCN register matches submitted name exactly</span>
                        </label>
                        <label class="flex items-start gap-3 p-3 rounded-lg border border-brand-border hover:bg-brand-bg3 cursor-pointer transition-colors text-sm text-brand-dark">
                            <input type="checkbox" class="mt-0.5 w-4 h-4 text-primary bg-white border-gray-300 rounded focus:ring-primary/20 cursor-pointer shrink-0">
                            <span class="leading-snug">License document is a genuine MDCN certificate</span>
                        </label>
                        <label class="flex items-start gap-3 p-3 rounded-lg border border-brand-border hover:bg-brand-bg3 cursor-pointer transition-colors text-sm text-brand-dark">
                            <input type="checkbox" class="mt-0.5 w-4 h-4 text-primary bg-white border-gray-300 rounded focus:ring-primary/20 cursor-pointer shrink-0">
                            <span class="leading-snug">License is not expired</span>
                        </label>
                        <label class="flex items-start gap-3 p-3 rounded-lg border border-brand-border hover:bg-brand-bg3 cursor-pointer transition-colors text-sm text-brand-dark">
                            <input type="checkbox" class="mt-0.5 w-4 h-4 text-primary bg-white border-gray-300 rounded focus:ring-primary/20 cursor-pointer shrink-0">
                            <span class="leading-snug">Claimed specialty matches MDCN register</span>
                        </label>
                        <label class="flex items-start gap-3 p-3 rounded-lg border border-brand-border hover:bg-brand-bg3 cursor-pointer transition-colors text-sm text-brand-dark">
                            <input type="checkbox" class="mt-0.5 w-4 h-4 text-primary bg-white border-gray-300 rounded focus:ring-primary/20 cursor-pointer shrink-0">
                            <span class="leading-snug">Government ID name matches MDCN register name exactly</span>
                        </label>
                        <label class="flex items-start gap-3 p-3 rounded-lg border border-brand-border hover:bg-brand-bg3 cursor-pointer transition-colors text-sm text-brand-dark">
                            <input type="checkbox" class="mt-0.5 w-4 h-4 text-primary bg-white border-gray-300 rounded focus:ring-primary/20 cursor-pointer shrink-0">
                            <span class="leading-snug">Government ID is a valid Nigerian document</span>
                        </label>
                    </div>

                    <div class="bg-gray-50 border border-gray-200 rounded-lg p-3 text-xs text-gray-500 text-center leading-relaxed">
                        Tick all checklist items to enable the Approve button
                    </div>
                </div>
            </div>

            <!-- Rejection Form Card -->
            <div class="bg-white rounded-[14px] border border-brand-border overflow-hidden shadow-sm">
                <div class="px-5 py-4 border-b border-brand-border bg-brand-bg/50">
                    <h3 class="font-bold text-brand-dark">Rejection Form</h3>
                </div>
                
                <div class="p-5">
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">Rejection Reason</label>
                    <select class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans mb-3">
                        <option>Select a reason…</option>
                        <option>Name mismatch between ID and MDCN register</option>
                        <option>MDCN number not found on register</option>
                        <option>MDCN registration is inactive or expired</option>
                        <option>Document quality too poor to verify</option>
                        <option>Wrong document type uploaded</option>
                        <option>Specialty mismatch</option>
                        <option>Custom reason…</option>
                    </select>

                    <textarea rows="3" placeholder="Add additional details for the doctor…" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans"></textarea>
                    
                    <button class="w-full bg-red-500 hover:bg-red-600 text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition-colors mt-4 shadow-sm">
                        Send Rejection
                    </button>
                </div>
            </div>

            <!-- History Card -->
            <div class="bg-white rounded-[14px] border border-brand-border overflow-hidden shadow-sm">
                <div class="px-5 py-4 border-b border-brand-border bg-brand-bg/50">
                    <h3 class="font-bold text-brand-dark">Verification History</h3>
                </div>
                
                <div class="p-6 text-center text-sm text-brand-mid py-8">
                    <div class="text-3xl mb-2 opacity-50">📋</div>
                    No previous verification attempts
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
