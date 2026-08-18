<div>
    @section('title', 'Review Dr. ' . $verification->legal_name . ' — NaijaHealth')

    <div class="px-6 py-8 w-full max-w-7xl mx-auto">
        <!-- Breadcrumb -->
        <div class="text-sm text-brand-mid mb-6 font-semibold">
            Admin &rsaquo; <a href="{{ route('admin.doctors.pending') }}" class="hover:text-primary transition-colors">Doctor Verifications</a> &rsaquo; <span class="text-brand-dark">Review</span>
        </div>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">Success!</strong>
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <strong class="font-bold">Error!</strong>
                <span class="block sm:inline">{{ session('error') }}</span>
            </div>
        @endif

        <!-- Top action bar -->
        <div class="bg-white border border-brand-border rounded-[14px] p-4 mb-5 shadow-sm flex flex-col md:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-full bg-brand-bg3 text-primary flex items-center justify-center font-bold font-heading text-xl shrink-0">
                    {{ substr($verification->legal_name, 0, 1) }}
                </div>
                <div>
                    <h2 class="font-heading text-xl font-bold text-brand-dark leading-tight">Dr. {{ $verification->legal_name }}</h2>
                    <div class="text-brand-mid text-sm">{{ $verification->specialty }}</div>
                    <div class="text-xs text-brand-mid mt-0.5">Submitted {{ $verification->created_at->format('j M Y, g:i A') }}</div>
                </div>
            </div>
            
            <div class="flex items-center gap-3 w-full md:w-auto">
                <a href="{{ route('admin.doctors.pending') }}" class="w-full md:w-auto text-center border border-primary text-primary hover:bg-brand-bg3 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">
                    &larr; Back to List
                </a>
                
                @if($verification->status === \App\Enums\DoctorVerificationStatus::Pending)
                    <button wire:click="$toggle('showRejectModal')" class="w-full md:w-auto bg-red-500 hover:bg-red-600 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors shadow-sm">
                        ✗ Reject
                    </button>
                    <button wire:click="approve" onclick="return confirm('Are you sure you want to approve this doctor?')" class="w-full md:w-auto bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors shadow-sm">
                        ✓ Approve
                    </button>
                @else
                    <div class="px-4 py-1.5 rounded-lg text-xs font-bold {{ $verification->status === \App\Enums\DoctorVerificationStatus::Approved ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700' }}">
                        STATUS: {{ strtoupper($verification->status->label()) }}
                    </div>
                @endif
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
                                <div class="text-sm font-medium text-brand-dark">{{ $verification->legal_name }}</div>
                            </div>
                            <div>
                                <div class="text-xs text-brand-mid mb-1 font-semibold uppercase tracking-wider">MDCN Number</div>
                                <div class="text-sm font-medium text-brand-dark">{{ $verification->mdcn_number }}</div>
                            </div>
                            <div>
                                <div class="text-xs text-brand-mid mb-1 font-semibold uppercase tracking-wider">Medical Specialty</div>
                                <div class="text-sm font-medium text-brand-dark">{{ $verification->specialty }}</div>
                            </div>
                            <div>
                                <div class="text-xs text-brand-mid mb-1 font-semibold uppercase tracking-wider">Years Experience</div>
                                <div class="text-sm font-medium text-brand-dark">{{ $verification->experience_years }} years</div>
                            </div>
                            <div>
                                <div class="text-xs text-brand-mid mb-1 font-semibold uppercase tracking-wider">NMA Number</div>
                                <div class="text-sm font-medium text-brand-dark">{{ $verification->nma_number ?: 'Not Provided' }}</div>
                            </div>
                            <div>
                                <div class="text-xs text-brand-mid mb-1 font-semibold uppercase tracking-wider">Email Address</div>
                                <div class="text-sm font-medium text-brand-dark">{{ $verification->user->email }}</div>
                            </div>
                            <div>
                                <div class="text-xs text-brand-mid mb-1 font-semibold uppercase tracking-wider">Hospital / Clinic</div>
                                <div class="text-sm font-medium text-brand-dark">{{ $verification->hospital_name }}</div>
                            </div>
                            <div>
                                <div class="text-xs text-brand-mid mb-1 font-semibold uppercase tracking-wider">State of Practice</div>
                                <div class="text-sm font-medium text-brand-dark">{{ $verification->state }}</div>
                            </div>
                            <div>
                                <div class="text-xs text-brand-mid mb-1 font-semibold uppercase tracking-wider">City / LGA</div>
                                <div class="text-sm font-medium text-brand-dark">{{ $verification->lga }}</div>
                            </div>
                            <div class="sm:col-span-2">
                                <div class="text-xs text-brand-mid mb-1 font-semibold uppercase tracking-wider">Hospital Address</div>
                                <div class="text-sm font-medium text-brand-dark">{{ $verification->hospital_address }}</div>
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
                                <div class="text-xs text-brand-mid mb-5">Secure Upload</div>
                                
                                <div class="flex gap-3 w-full">
                                    <button wire:click="downloadDocument('license')" class="flex-1 border border-primary text-primary hover:bg-white px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors bg-white/50">Download</button>
                                </div>
                            </div>

                            <!-- Doc 2 -->
                            <div class="bg-brand-bg3 border border-brand-border rounded-xl p-5 text-center flex flex-col items-center">
                                <div class="text-5xl mb-3">🪪</div>
                                <div class="font-bold text-brand-dark mb-1">Government ID</div>
                                <div class="text-xs text-brand-mid mb-5">Secure Upload</div>
                                
                                <div class="flex gap-3 w-full">
                                    <button wire:click="downloadDocument('id')" class="flex-1 border border-primary text-primary hover:bg-white px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors bg-white/50">Download</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- RIGHT COLUMN (col-span-1) -->
            <div class="space-y-5">
                
                @if($verification->status === \App\Enums\DoctorVerificationStatus::Pending)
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
                                <div class="text-xs text-blue-500 font-medium">mdcn.gov.ng — search: {{ $verification->mdcn_number }}</div>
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
                            </div>
                        </div>
                    </div>
                @endif

                @if($showRejectModal || $verification->status === \App\Enums\DoctorVerificationStatus::Rejected)
                    <!-- Rejection Form Card -->
                    <div class="bg-white rounded-[14px] border border-brand-border overflow-hidden shadow-sm">
                        <div class="px-5 py-4 border-b border-brand-border bg-red-50">
                            <h3 class="font-bold text-red-700">Rejection Details</h3>
                        </div>
                        
                        <div class="p-5">
                            @if($verification->status === \App\Enums\DoctorVerificationStatus::Pending)
                                <label class="block text-xs font-semibold text-brand-mid mb-1.5">Rejection Reason</label>
                                <textarea wire:model="rejection_reason" rows="3" placeholder="Explain exactly what the doctor needs to fix..." class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans"></textarea>
                                @error('rejection_reason') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                                
                                <div class="flex gap-2 mt-4">
                                    <button wire:click="$set('showRejectModal', false)" class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2.5 rounded-lg text-sm font-semibold transition-colors shadow-sm">
                                        Cancel
                                    </button>
                                    <button wire:click="reject" class="flex-1 bg-red-500 hover:bg-red-600 text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition-colors shadow-sm">
                                        Confirm Reject
                                    </button>
                                </div>
                            @else
                                <div class="text-sm text-red-700 mb-2">
                                    <strong>Reason:</strong><br>
                                    {{ $verification->rejection_reason }}
                                </div>
                                <div class="text-xs text-brand-mid">
                                    Rejected on {{ $verification->reviewed_at ? $verification->reviewed_at->format('j M Y, g:i A') : 'Unknown' }}
                                </div>
                            @endif
                        </div>
                    </div>
                @endif

            </div>
        </div>
    </div>
</div>
