<div>
    @section('title', 'Profile & Settings – NaijaHealth')

    @section('topbar')
        <x-topbar title="Profile & Settings" breadcrumb="Dashboard / Settings" />
    @endsection

    @if (session()->has('warning'))
        <div class="mb-4 bg-orange-100 border border-orange-300 text-orange-800 px-4 py-3 rounded-xl relative flex items-start gap-3">
            <span class="text-lg">⚠️</span>
            <span class="block sm:inline text-sm font-semibold">{{ session('warning') }}</span>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
        
        <!-- Left: Personal Info -->
        <div class="bg-white rounded-card border border-brand-border shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-brand-border">
                <h3 class="font-heading text-lg font-bold text-brand-dark">Personal Information</h3>
            </div>
            <div class="p-5 space-y-6">
                
                <!-- Avatar Row -->
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-full bg-primary text-white flex items-center justify-center text-2xl font-bold shadow uppercase">
                        {{ substr(auth()->user()->name, 0, 2) }}
                    </div>
                    <div>
                        <p class="font-bold text-brand-dark text-lg">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-brand-mid">{{ auth()->user()->role?->label() ?? 'Community User' }}</p>
                    </div>
                </div>

                <hr class="border-brand-border">

                @if (session()->has('profile_success'))
                    <div class="text-green-600 text-sm font-semibold bg-green-50 border border-green-200 px-3 py-2 rounded-lg">✓ {{ session('profile_success') }}</div>
                @endif

                <form wire:submit.prevent="updateProfile">

                    <!-- Name -->
                    <div class="grid grid-cols-2 gap-4 mb-4">
                        <div>
                            <label class="block text-xs font-semibold text-brand-mid mb-1.5">First Name</label>
                            <input type="text" wire:model="first_name" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
                            @error('first_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-brand-mid mb-1.5">Last Name</label>
                            <input type="text" wire:model="last_name" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
                            @error('last_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="block text-xs font-semibold text-brand-mid mb-1.5">Email Address</label>
                        <input type="email" wire:model="email" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-gray-50 focus:outline-none text-brand-mid cursor-not-allowed" disabled>
                    </div>

                    <div class="mb-4">
                        <label class="block text-xs font-semibold text-brand-mid mb-1.5">Phone Number</label>
                        <input type="tel" wire:model="phone" placeholder="+234 800 000 0000" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
                        @error('phone') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-xs font-semibold text-brand-mid mb-1.5">State of Residence</label>
                        <select wire:model="state" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans text-brand-dark">
                            <option value="">Select State...</option>
                            @foreach($states as $st)
                                <option value="{{ $st }}">{{ $st }}</option>
                            @endforeach
                        </select>
                        @error('state') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    </div>

                    {{-- ===== DOCTOR FIELDS ===== --}}
                    @if(auth()->user()->isDoctor())
                        <hr class="border-brand-border my-6">

                        @if($has_verification)
                            {{-- Doctor WITH existing verification record --}}
                            <div class="mb-4 bg-orange-50 border border-orange-200 rounded-xl p-4 text-sm text-orange-800">
                                <p class="font-bold mb-0.5">⚠️ Sensitive Credential Update</p>
                                <p class="text-xs text-orange-700">Changing your MDCN number, NMA number, Legal Name, or uploaded documents will put your account <strong>under admin review</strong> immediately.</p>
                            </div>

                            <h4 class="font-heading font-bold text-brand-dark mb-4">Professional Identity</h4>

                            <div class="mb-4">
                                <label class="block text-xs font-semibold text-brand-mid mb-1.5">Legal Name (as on MDCN register)</label>
                                <input type="text" wire:model="legal_name" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
                                @error('legal_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">MDCN Folio Number</label>
                                    <input type="text" wire:model="mdcn_number" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
                                    @error('mdcn_number') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">NMA Number <span class="text-brand-mid font-normal">(optional)</span></label>
                                    <input type="text" wire:model="nma_number" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
                                    @error('nma_number') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="grid grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">Specialty / Area of Practice</label>
                                    <input type="text" wire:model="specialty" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
                                    @error('specialty') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">Years of Experience</label>
                                    <input type="text" wire:model="experience_years" placeholder="e.g. 5" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
                                    @error('experience_years') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <hr class="border-brand-border my-5">
                            <h4 class="font-heading font-bold text-brand-dark mb-4">Hospital / Clinic Details</h4>

                            <div class="mb-4">
                                <label class="block text-xs font-semibold text-brand-mid mb-1.5">Hospital / Clinic Name</label>
                                <input type="text" wire:model="hospital_name" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
                                @error('hospital_name') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div class="grid grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">Hospital State</label>
                                    <select wire:model="hospital_state" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans text-brand-dark">
                                        <option value="">Select State...</option>
                                        @foreach($states as $st)
                                            <option value="{{ $st }}">{{ $st }}</option>
                                        @endforeach
                                    </select>
                                    @error('hospital_state') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">LGA</label>
                                    <input type="text" wire:model="hospital_lga" placeholder="Local Govt Area" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
                                    @error('hospital_lga') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="block text-xs font-semibold text-brand-mid mb-1.5">Full Hospital Address</label>
                                <textarea wire:model="hospital_address" rows="2" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans resize-none"></textarea>
                                @error('hospital_address') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <hr class="border-brand-border my-5">
                            <h4 class="font-heading font-bold text-brand-dark mb-2">Documents <span class="text-xs font-normal text-brand-mid">(replace only if changed)</span></h4>
                            <p class="text-xs text-brand-mid mb-4">PDF, JPG or PNG up to 5MB. Uploading a new document will trigger an admin re-review.</p>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">MDCN Practice License</label>
                                    <input type="file" wire:model="license_file" accept=".pdf,.jpg,.jpeg,.png"
                                        class="w-full text-xs text-brand-mid file:mr-2 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary file:text-white hover:file:bg-primary-light cursor-pointer">
                                    @error('license_file') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                                <div>
                                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">Government Issued ID</label>
                                    <input type="file" wire:model="id_file" accept=".pdf,.jpg,.jpeg,.png"
                                        class="w-full text-xs text-brand-mid file:mr-2 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary file:text-white hover:file:bg-primary-light cursor-pointer">
                                    @error('id_file') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                                </div>
                            </div>

                        @else
                            {{-- Doctor WITHOUT verification record yet --}}
                            <h4 class="font-heading font-bold text-brand-dark mb-4">Professional Details</h4>

                            <div class="mb-4">
                                <label class="block text-xs font-semibold text-brand-mid mb-1.5">Specialization</label>
                                <input type="text" wire:model="specialization" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
                                @error('specialization') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>

                            <div class="mb-4">
                                <label class="block text-xs font-semibold text-brand-mid mb-1.5">MDCN Folio Number</label>
                                <input type="text" wire:model="mdcn_number" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
                                <p class="text-[10px] text-brand-mid mt-1">Warning: Changing this will set your verification status back to Pending.</p>
                                @error('mdcn_number') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                            </div>
                        @endif
                    @endif

                    <div class="pt-2">
                        <button type="submit" class="bg-primary hover:bg-primary-light text-white px-5 py-2.5 rounded-lg text-sm font-semibold transition-colors shadow-sm inline-flex items-center gap-2">
                            <span wire:loading.remove wire:target="updateProfile">💾 Save Changes</span>
                            <span wire:loading wire:target="updateProfile">Saving...</span>
                        </button>
                    </div>
                </form>

            </div>
        </div>

        <!-- Right: Language & Security -->
        <div class="space-y-6">
            
            <!-- Language Preference -->
            <div class="bg-white rounded-card border border-brand-border shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-brand-border">
                    <h3 class="font-heading text-lg font-bold text-brand-dark">Language Preferences</h3>
                </div>
                <div class="p-5">
                    @if (session()->has('lang_success'))
                        <div class="text-green-600 text-sm font-semibold bg-green-50 border border-green-200 px-3 py-2 rounded-lg mb-3">✓ {{ session('lang_success') }}</div>
                    @endif
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">Primary Language</label>
                    <div class="flex flex-col sm:flex-row gap-3">
                        <select wire:model="language_pref" class="flex-1 px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans text-brand-dark">
                            <option value="en">🇳🇬 English</option>
                            <option value="pcm">🗣️ Nigerian Pidgin</option>
                            <option value="yo">🌿 Yorùbá</option>
                            <option value="ha">🌙 Hausa</option>
                            <option value="ig">🦅 Igbo</option>
                        </select>
                        <button wire:click="updateLanguage" type="button" class="bg-accent hover:bg-accent-dark text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition-colors shadow-sm">Save</button>
                    </div>
                    @error('language_pref') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                    <p class="text-xs text-brand-mid mt-2">This updates your interface and chatbot default language.</p>
                </div>
            </div>

            <!-- Change Password -->
            <div class="bg-white rounded-card border border-brand-border shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-brand-border">
                    <h3 class="font-heading text-lg font-bold text-brand-dark">Change Password</h3>
                </div>
                <div class="p-5 space-y-4">
                    @if (session()->has('password_success'))
                        <div class="text-green-600 text-sm font-semibold bg-green-50 border border-green-200 px-3 py-2 rounded-lg">✓ {{ session('password_success') }}</div>
                    @endif
                    <form wire:submit.prevent="updatePassword">
                        <div class="mb-4">
                            <label class="block text-xs font-semibold text-brand-mid mb-1.5">Current Password</label>
                            <input type="password" wire:model="current_password" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
                            @error('current_password') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-xs font-semibold text-brand-mid mb-1.5">New Password</label>
                            <input type="password" wire:model="new_password" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
                            @error('new_password') <span class="text-red-500 text-xs">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-4">
                            <label class="block text-xs font-semibold text-brand-mid mb-1.5">Confirm New Password</label>
                            <input type="password" wire:model="new_password_confirmation" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
                        </div>
                        <div class="pt-2">
                            <button type="submit" class="border border-primary text-primary hover:bg-brand-bg3 px-4 py-2.5 rounded-lg text-sm font-semibold transition-colors">
                                <span wire:loading.remove wire:target="updatePassword">🔑 Update Password</span>
                                <span wire:loading wire:target="updatePassword">Updating...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Doctor verification status card --}}
            @if(auth()->user()->isDoctor() && auth()->user()->doctorVerification)
                @php $v = auth()->user()->doctorVerification; @endphp
                <div class="bg-white rounded-card border border-brand-border shadow-sm overflow-hidden">
                    <div class="px-5 py-4 border-b border-brand-border">
                        <h3 class="font-heading text-lg font-bold text-brand-dark">Verification Status</h3>
                    </div>
                    <div class="p-5">
                        @if($v->status === \App\Enums\DoctorVerificationStatus::Approved)
                            <div class="flex items-center gap-3 text-green-700 bg-green-50 border border-green-200 rounded-xl px-4 py-3">
                                <span class="text-xl">✅</span>
                                <div>
                                    <p class="font-bold text-sm">Verified Doctor</p>
                                    <p class="text-xs text-green-600">Your credentials are approved and active.</p>
                                </div>
                            </div>
                        @elseif($v->status === \App\Enums\DoctorVerificationStatus::Pending)
                            <div class="flex items-center gap-3 text-orange-700 bg-orange-50 border border-orange-200 rounded-xl px-4 py-3">
                                <span class="text-xl">⌛</span>
                                <div>
                                    <p class="font-bold text-sm">Under Review</p>
                                    <p class="text-xs text-orange-600">Admin is reviewing your credentials. You'll be notified once done.</p>
                                </div>
                            </div>
                        @elseif($v->status === \App\Enums\DoctorVerificationStatus::Rejected)
                            <div class="flex items-center gap-3 text-red-700 bg-red-50 border border-red-200 rounded-xl px-4 py-3">
                                <span class="text-xl">❌</span>
                                <div>
                                    <p class="font-bold text-sm">Verification Rejected</p>
                                    @if($v->rejection_reason)
                                        <p class="text-xs text-red-600">Reason: {{ $v->rejection_reason }}</p>
                                    @endif
                                    <p class="text-xs text-red-600 mt-1">Update your credentials above and save to re-submit for review.</p>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

        </div>

    </div>
</div>
