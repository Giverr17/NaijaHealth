<div>
    @section('title', 'Verify Your Medical Credentials — NaijaHealth')
    @section('container_width', 'max-w-2xl')

    <div class="max-w-2xl mx-auto w-full">
        <!-- Intro Banner -->
        <div class="bg-gradient-to-r from-primary to-primary-light rounded-[14px] p-6 text-white mb-6 text-center shadow-sm -mx-8 -mt-8 rounded-b-none">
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
                <div class="w-8 h-8 rounded-full {{ $step >= 1 ? 'bg-primary text-white' : 'bg-gray-200 text-gray-500' }} flex items-center justify-center text-xs font-bold shadow-sm z-10 relative">1</div>
                <span class="text-xs font-bold {{ $step >= 1 ? 'text-primary' : 'text-gray-400' }} mt-2 text-center">Personal & MDCN Details</span>
            </div>
            <div class="h-1 {{ $step >= 2 ? 'bg-primary' : 'bg-gray-200' }} flex-1 -ml-10 -mr-10 z-0 relative top-[-10px] transition-colors"></div>
            <div class="flex flex-col items-center flex-1">
                <div class="w-8 h-8 rounded-full {{ $step >= 2 ? 'bg-primary text-white' : 'bg-gray-200 text-gray-500' }} flex items-center justify-center text-xs font-bold z-10 relative transition-colors">2</div>
                <span class="text-xs font-semibold {{ $step >= 2 ? 'text-primary' : 'text-gray-400' }} mt-2 text-center transition-colors">Upload Documents</span>
            </div>
            <div class="h-1 {{ $step >= 3 ? 'bg-primary' : 'bg-gray-200' }} flex-1 -ml-10 -mr-10 z-0 relative top-[-10px] transition-colors"></div>
            <div class="flex flex-col items-center flex-1">
                <div class="w-8 h-8 rounded-full {{ $step >= 3 ? 'bg-primary text-white' : 'bg-gray-200 text-gray-500' }} flex items-center justify-center text-xs font-bold z-10 relative transition-colors">3</div>
                <span class="text-xs font-semibold {{ $step >= 3 ? 'text-primary' : 'text-gray-400' }} mt-2 text-center transition-colors">Review & Submit</span>
            </div>
        </div>

        <!-- Main Form Card -->
        <div class="bg-white rounded-[14px] border border-brand-border overflow-hidden shadow-sm text-left">
            
            @if($step === 1)
            <!-- STEP 1 -->
            <div class="px-5 py-4 border-b border-brand-border flex items-center justify-between bg-brand-bg/50">
                <h3 class="font-bold text-brand-dark">Step 1 of 3 — Personal & MDCN Details</h3>
                <span class="text-xs text-brand-mid font-semibold">Step 1 of 3</span>
            </div>
            
            <div class="p-6">
                <div class="text-xs uppercase tracking-widest text-brand-mid font-bold mb-4">Personal Information</div>
                
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-xs font-semibold text-brand-mid mb-1.5">First Name</label>
                        <input type="text" value="{{ explode(' ', auth()->user()->name)[0] }}" readonly class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-gray-50 text-brand-dark font-sans focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-brand-mid mb-1.5">Last Name</label>
                        <input type="text" value="{{ explode(' ', auth()->user()->name)[1] ?? '' }}" readonly class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-gray-50 text-brand-dark font-sans focus:outline-none">
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">Full Legal Name as on MDCN Register</label>
                    <input type="text" wire:model="legal_name" placeholder="e.g. Emeka Ola Nwosu" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
                    @error('legal_name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    <p class="text-xs text-brand-mid mt-1">This must match your name exactly as it appears on the MDCN register</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-brand-mid mb-1.5">Email Address</label>
                        <input type="email" value="{{ auth()->user()->email }}" readonly class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-gray-50 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans text-brand-dark">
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
                    <input type="text" wire:model="mdcn_number" placeholder="MD/YYYY/NNNNN" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans mb-2">
                    @error('mdcn_number') <span class="text-red-500 text-xs block mb-2">{{ $message }}</span> @enderror
                    <p class="text-xs text-brand-mid mb-2">Your unique Medical and Dental Council of Nigeria number</p>
                    <div class="bg-blue-50 border border-blue-200 rounded-lg p-3 text-xs text-blue-700 leading-relaxed">
                        ℹ️ Your MDCN number can be found on your medical license certificate or by contacting the MDCN at mdcn.gov.ng
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-xs font-semibold text-brand-mid mb-1.5">Medical Specialty</label>
                        <select wire:model="specialty" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
                            <option value="">Select Specialty...</option>
                            <option value="General Practice">General Practice</option>
                            <option value="Paediatrics">Paediatrics</option>
                            <option value="Obstetrics & Gynaecology">Obstetrics & Gynaecology</option>
                            <option value="Cardiology">Cardiology</option>
                            <option value="Surgery">Surgery</option>
                            <option value="Psychiatry">Psychiatry</option>
                            <option value="Ophthalmology">Ophthalmology</option>
                            <option value="Dermatology">Dermatology</option>
                            <option value="Internal Medicine">Internal Medicine</option>
                            <option value="Emergency Medicine">Emergency Medicine</option>
                            <option value="Radiology">Radiology</option>
                            <option value="Other">Other</option>
                        </select>
                        @error('specialty') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-brand-mid mb-1.5">Years of Experience</label>
                        <select wire:model="experience_years" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
                            <option value="">Select...</option>
                            <option value="1-5">1–5 years</option>
                            <option value="6-10">6–10 years</option>
                            <option value="11-15">11–15 years</option>
                            <option value="16-20">16–20 years</option>
                            <option value="20+">20+ years</option>
                        </select>
                        @error('experience_years') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">NMA Membership Number <span class="text-gray-400 font-normal">(Optional)</span></label>
                    <input type="text" wire:model="nma_number" placeholder="NMA/..." class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans mb-1">
                    <p class="text-xs text-brand-mid">Nigerian Medical Association membership number</p>
                </div>

                <div class="border-t border-brand-border my-6"></div>

                <div class="text-xs uppercase tracking-widest text-brand-mid font-bold mb-4">Current Practice</div>

                <div class="mb-4">
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">Hospital / Clinic Name</label>
                    <input type="text" wire:model="hospital_name" placeholder="e.g. Lagos University Teaching Hospital" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
                    @error('hospital_name') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-xs font-semibold text-brand-mid mb-1.5">State of Practice</label>
                        <select wire:model="state" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
                            <option value="">Select State</option>
                            <option value="Lagos">Lagos</option>
                            <option value="Abuja (FCT)">Abuja (FCT)</option>
                            <option value="Rivers">Rivers</option>
                            <option value="Kano">Kano</option>
                            <option value="Oyo">Oyo</option>
                            <option value="Enugu">Enugu</option>
                        </select>
                        @error('state') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-brand-mid mb-1.5">City / LGA</label>
                        <input type="text" wire:model="lga" placeholder="e.g. Surulere" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
                        @error('lga') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="mb-4">
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">Hospital / Clinic Address</label>
                    <textarea rows="2" wire:model="hospital_address" placeholder="Full street address..." class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans"></textarea>
                    @error('hospital_address') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="border-t border-brand-border my-6"></div>

                <div class="bg-brand-bg3 border border-brand-border rounded-lg p-4 flex items-start gap-3">
                    <div class="text-xl">🔒</div>
                    <p class="text-sm text-brand-dark leading-relaxed">
                        Your submitted information and documents are protected under Nigeria's Data Protection Regulation (NDPR). They will only be accessed by NaijaHealth administrators for verification purposes and will never be shared with third parties.
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mt-8">
                    <form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto">
                        @csrf
                        <button type="submit" class="w-full border border-brand-border text-brand-mid hover:bg-brand-bg3 px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
                            &larr; Logout
                        </button>
                    </form>
                    <button type="button" wire:click="nextStep" class="w-full sm:w-auto bg-primary hover:bg-primary-light text-white px-6 py-2.5 rounded-lg text-sm font-semibold transition-colors shadow-sm">
                        Continue to Documents &rarr;
                    </button>
                </div>
            </div>

            @elseif($step === 2)
            <!-- STEP 2 -->
            <div class="px-5 py-4 border-b border-brand-border flex items-center justify-between bg-brand-bg/50">
                <h3 class="font-bold text-brand-dark">Step 2 of 3 — Upload Documents</h3>
                <span class="text-xs text-brand-mid font-semibold">Step 2 of 3</span>
            </div>
            <div class="p-6">
                <p class="text-sm text-brand-mid mb-6">Please upload clear, legible copies of your professional credentials. These are required for verification with the MDCN.</p>

                <div class="mb-6">
                    <label class="block text-sm font-bold text-brand-dark mb-1.5">Medical License Certificate <span class="text-red-500">*</span></label>
                    <p class="text-xs text-brand-mid mb-3">Upload a scanned copy or clear photo of your current MDCN practicing license.</p>
                    
                    <div class="border-2 border-dashed border-brand-border rounded-xl p-6 text-center hover:bg-brand-bg3 transition-colors {{ $license_file ? 'bg-green-50 border-green-200' : '' }}">
                        @if($license_file)
                            <div class="text-3xl mb-2">✅</div>
                            <div class="font-bold text-green-700 text-sm mb-1">File Selected</div>
                            <div class="text-xs text-green-600 mb-3">{{ $license_file->getClientOriginalName() }}</div>
                            <button type="button" wire:click="$set('license_file', null)" class="text-xs text-red-500 hover:underline">Remove</button>
                        @else
                            <div class="text-3xl mb-2">📄</div>
                            <div class="text-sm font-semibold text-brand-dark mb-1">Click to upload or drag and drop</div>
                            <div class="text-xs text-brand-mid">PDF, JPG, PNG (Max 5MB)</div>
                            <input type="file" wire:model="license_file" class="hidden" id="license_upload">
                            <label for="license_upload" class="inline-block mt-4 cursor-pointer border border-primary text-primary hover:bg-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors">Select File</label>
                        @endif
                    </div>
                    @error('license_file') <span class="text-red-500 text-xs mt-2 block">{{ $message }}</span> @enderror
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-bold text-brand-dark mb-1.5">Government Issued ID <span class="text-red-500">*</span></label>
                    <p class="text-xs text-brand-mid mb-3">Upload your NIN Slip, International Passport, or Driver's License.</p>
                    
                    <div class="border-2 border-dashed border-brand-border rounded-xl p-6 text-center hover:bg-brand-bg3 transition-colors {{ $id_file ? 'bg-green-50 border-green-200' : '' }}">
                        @if($id_file)
                            <div class="text-3xl mb-2">✅</div>
                            <div class="font-bold text-green-700 text-sm mb-1">File Selected</div>
                            <div class="text-xs text-green-600 mb-3">{{ $id_file->getClientOriginalName() }}</div>
                            <button type="button" wire:click="$set('id_file', null)" class="text-xs text-red-500 hover:underline">Remove</button>
                        @else
                            <div class="text-3xl mb-2">🪪</div>
                            <div class="text-sm font-semibold text-brand-dark mb-1">Click to upload or drag and drop</div>
                            <div class="text-xs text-brand-mid">PDF, JPG, PNG (Max 5MB)</div>
                            <input type="file" wire:model="id_file" class="hidden" id="id_upload">
                            <label for="id_upload" class="inline-block mt-4 cursor-pointer border border-primary text-primary hover:bg-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors">Select File</label>
                        @endif
                    </div>
                    @error('id_file') <span class="text-red-500 text-xs mt-2 block">{{ $message }}</span> @enderror
                </div>

                <div class="flex flex-col sm:flex-row items-center justify-between gap-4 mt-8 pt-6 border-t border-brand-border">
                    <button type="button" wire:click="previousStep" class="w-full sm:w-auto border border-brand-border text-brand-mid hover:bg-brand-bg3 px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
                        &larr; Back
                    </button>
                    <button type="button" wire:click="nextStep" class="w-full sm:w-auto bg-primary hover:bg-primary-light text-white px-6 py-2.5 rounded-lg text-sm font-semibold transition-colors shadow-sm" {{ (!$license_file || !$id_file) ? 'disabled class=opacity-50' : '' }}>
                        Review & Submit &rarr;
                    </button>
                </div>
            </div>

            @elseif($step === 3)
            <!-- STEP 3 -->
            <div class="px-5 py-4 border-b border-brand-border flex items-center justify-between bg-brand-bg/50">
                <h3 class="font-bold text-brand-dark">Step 3 of 3 — Review & Submit</h3>
                <span class="text-xs text-brand-mid font-semibold">Step 3 of 3</span>
            </div>
            <div class="p-6">
                <div class="bg-brand-bg3 rounded-xl p-5 mb-6">
                    <h4 class="font-bold text-brand-dark mb-4 text-sm border-b border-brand-border pb-2">Personal Details</h4>
                    <div class="grid grid-cols-2 gap-4 text-sm mb-2">
                        <div class="text-brand-mid">Legal Name:</div>
                        <div class="font-semibold text-brand-dark">{{ $legal_name }}</div>
                    </div>
                    <div class="grid grid-cols-2 gap-4 text-sm mb-2">
                        <div class="text-brand-mid">MDCN Number:</div>
                        <div class="font-semibold text-brand-dark">{{ $mdcn_number }}</div>
                    </div>
                    <div class="grid grid-cols-2 gap-4 text-sm mb-2">
                        <div class="text-brand-mid">Specialty:</div>
                        <div class="font-semibold text-brand-dark">{{ $specialty }}</div>
                    </div>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div class="text-brand-mid">Practice Location:</div>
                        <div class="font-semibold text-brand-dark">{{ $hospital_name }}, {{ $state }}</div>
                    </div>
                </div>

                <div class="bg-brand-bg3 rounded-xl p-5 mb-6">
                    <h4 class="font-bold text-brand-dark mb-4 text-sm border-b border-brand-border pb-2">Documents Uploaded</h4>
                    <div class="flex items-center gap-2 text-sm text-green-700 font-bold mb-2">
                        <span>✅</span> License: {{ $license_file ? $license_file->getClientOriginalName() : '' }}
                    </div>
                    <div class="flex items-center gap-2 text-sm text-green-700 font-bold">
                        <span>✅</span> ID: {{ $id_file ? $id_file->getClientOriginalName() : '' }}
                    </div>
                </div>

                <p class="text-sm text-brand-mid italic mb-6">
                    By clicking Submit, I declare that all information provided is true and accurate to the best of my knowledge, and I consent to NaijaHealth verifying my credentials with the Medical and Dental Council of Nigeria (MDCN).
                </p>

                <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-6 border-t border-brand-border">
                    <button type="button" wire:click="previousStep" class="w-full sm:w-auto border border-brand-border text-brand-mid hover:bg-brand-bg3 px-4 py-2 rounded-lg text-sm font-semibold transition-colors">
                        &larr; Make Changes
                    </button>
                    <button type="button" wire:click="submit" wire:loading.attr="disabled" class="w-full sm:w-auto bg-green-600 hover:bg-green-700 text-white px-8 py-3 rounded-lg text-sm font-bold transition-colors shadow-sm flex justify-center items-center gap-2">
                        <span wire:loading.remove wire:target="submit">Submit Verification</span>
                        <span wire:loading wire:target="submit">Submitting...</span>
                    </button>
                </div>
            </div>
            @endif

        </div>
    </div>
</div>
