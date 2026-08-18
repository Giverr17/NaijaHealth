<div>
    <h2 class="font-heading text-2xl font-bold text-brand-dark mb-2 text-center">Lab Technician Registration</h2>
    <p class="text-center text-sm text-brand-mid mb-6">Register as a verified lab technician on NaijaHealth</p>

    <form wire:submit="register" class="space-y-4">

        <div>
            <label for="lt-name" class="block text-xs font-semibold text-brand-mid mb-1.5">Full Name</label>
            <input id="lt-name" type="text" wire:model="name" placeholder="e.g. Emeka Nwosu"
                   class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
            @error('name') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="lt-email" class="block text-xs font-semibold text-brand-mid mb-1.5">Email Address</label>
            <input id="lt-email" type="email" wire:model="email" placeholder="e.g. emeka@labclinic.ng"
                   class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
            @error('email') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="lt-state" class="block text-xs font-semibold text-brand-mid mb-1.5">State of Practice</label>
            <select id="lt-state" wire:model="state"
                    class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
                <option value="">— Select your state —</option>
                @foreach($states as $stateName)
                    <option value="{{ $stateName }}">{{ $stateName }}</option>
                @endforeach
            </select>
            @error('state') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="lt-password" class="block text-xs font-semibold text-brand-mid mb-1.5">Password</label>
            <input id="lt-password" type="password" wire:model="password" placeholder="••••••••"
                   class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
            @error('password') <span class="text-red-500 text-xs mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="lt-password-confirm" class="block text-xs font-semibold text-brand-mid mb-1.5">Confirm Password</label>
            <input id="lt-password-confirm" type="password" wire:model="password_confirmation" placeholder="••••••••"
                   class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
        </div>

        {{-- Info banner --}}
        <div class="bg-amber-50 border border-amber-200 rounded-lg px-4 py-3 text-xs text-amber-800 flex gap-2">
            <span class="text-base shrink-0">⚠️</span>
            <span>Your account will be reviewed and verified by an admin or doctor before you can process lab orders.</span>
        </div>

        <button type="submit"
                class="w-full bg-primary hover:bg-primary-light text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition-colors mt-2">
            <span wire:loading.remove wire:target="register">Create Account</span>
            <span wire:loading wire:target="register">Creating Account...</span>
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-brand-mid">
        Already have an account?
        <a href="{{ route('login') }}" class="text-primary hover:text-primary-light font-semibold transition-colors" wire:navigate>Sign In</a>
    </p>
    <p class="mt-2 text-center text-sm text-brand-mid">
        Registering as a patient or doctor?
        <a href="{{ route('register') }}" class="text-primary hover:text-primary-light font-semibold transition-colors" wire:navigate>Standard Registration</a>
    </p>
</div>
