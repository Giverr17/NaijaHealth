<div>
    <h2 class="font-heading text-2xl font-bold text-brand-dark mb-6 text-center">Create an Account</h2>
    
    <form wire:submit="register" class="space-y-4">
        
        <!-- Role Selection -->
        <div class="mb-4">
            <label class="block text-xs font-semibold text-brand-mid mb-2">I am registering as a:</label>
            <div class="grid grid-cols-3 gap-2">
                <label class="cursor-pointer">
                    <input type="radio" wire:model.live="role" value="patient" class="peer sr-only">
                    <div class="p-2.5 text-center border rounded-lg text-xs font-bold transition-colors
                                peer-checked:bg-primary peer-checked:border-primary peer-checked:text-white
                                border-brand-border text-brand-dark hover:bg-brand-bg3">
                        👥 Patient
                    </div>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" wire:model.live="role" value="doctor" class="peer sr-only">
                    <div class="p-2.5 text-center border rounded-lg text-xs font-bold transition-colors
                                peer-checked:bg-primary peer-checked:border-primary peer-checked:text-white
                                border-brand-border text-brand-dark hover:bg-brand-bg3">
                        👨‍⚕️ Doctor
                    </div>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" wire:model.live="role" value="lab_technician" class="peer sr-only">
                    <div class="p-2.5 text-center border rounded-lg text-xs font-bold transition-colors
                                peer-checked:bg-primary peer-checked:border-primary peer-checked:text-white
                                border-brand-border text-brand-dark hover:bg-brand-bg3">
                        🧪 Technician
                    </div>
                </label>
            </div>
            @error('role') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-xs font-semibold text-brand-mid mb-1.5">Full Name</label>
            <input type="text" wire:model="name" placeholder="e.g. Amaka Okonkwo" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
            @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-xs font-semibold text-brand-mid mb-1.5">Email Address</label>
            <input type="email" wire:model="email" placeholder="e.g. amaka@example.com" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
            @error('email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        @if($role === 'doctor')
            <!-- Doctor Fields -->
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">Specialization</label>
                    <input type="text" wire:model="specialization" placeholder="e.g. Pediatrics" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
                    @error('specialization') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">MDCN Folio Number</label>
                    <input type="text" wire:model="mdcn_number" placeholder="MDCN/..." class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
                    @error('mdcn_number') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
                </div>
            </div>
        @endif

        @if($role === 'lab_technician')
            <!-- Lab Technician Fields -->
            <div>
                <label class="block text-xs font-semibold text-brand-mid mb-1.5">State of Practice</label>
                <select wire:model="state" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
                    <option value="">— Select your state —</option>
                    @foreach($states as $stateName)
                        <option value="{{ $stateName }}">{{ $stateName }}</option>
                    @endforeach
                </select>
                @error('state') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
            </div>
        @endif


        <div>
            <label class="block text-xs font-semibold text-brand-mid mb-1.5">Password</label>
            <input type="password" wire:model="password" placeholder="••••••••" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
            @error('password') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-xs font-semibold text-brand-mid mb-1.5">Confirm Password</label>
            <input type="password" wire:model="password_confirmation" placeholder="••••••••" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
        </div>

        <button type="submit" class="w-full bg-primary hover:bg-primary-light text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition-colors mt-2">
            <span wire:loading.remove wire:target="register">Create Account</span>
            <span wire:loading wire:target="register">Creating Account...</span>
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-brand-mid">
        Already have an account? <a href="{{ route('login') }}" class="text-primary hover:text-primary-light font-semibold transition-colors" wire:navigate>Sign In</a>
    </p>
</div>
