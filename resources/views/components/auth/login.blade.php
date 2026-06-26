<div>
    <h2 class="font-heading text-2xl font-bold text-brand-dark mb-6 text-center">Welcome Back</h2>
    
    @error('email') 
        <div class="mb-4 bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-lg text-sm font-semibold">
            {{ $message }}
        </div>
    @enderror

    <form wire:submit="login" class="space-y-4">
        <div>
            <label class="block text-xs font-semibold text-brand-mid mb-1.5">Email Address</label>
            <input type="email" wire:model="email" placeholder="e.g. amaka@example.com" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
        </div>
        
        <div>
            <div class="flex justify-between items-center mb-1.5">
                <label class="block text-xs font-semibold text-brand-mid mb-0">Password</label>
                <a href="#" class="text-xs text-primary hover:text-primary-light transition-colors">Forgot password?</a>
            </div>
            <input type="password" wire:model="password" placeholder="••••••••" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
            @error('password') <span class="text-red-500 text-xs mt-1">{{ $message }}</span> @enderror
        </div>

        <div class="flex items-center">
            <input id="remember" type="checkbox" wire:model="remember" class="w-4 h-4 text-primary bg-white border-brand-border rounded focus:ring-primary/20">
            <label for="remember" class="ml-2 text-sm text-brand-mid">Remember me</label>
        </div>

        <button type="submit" class="w-full bg-primary hover:bg-primary-light text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition-colors mt-2">
            <span wire:loading.remove wire:target="login">Sign In</span>
            <span wire:loading wire:target="login">Signing in...</span>
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-brand-mid">
        Don't have an account? <a href="{{ route('register') }}" class="text-primary hover:text-primary-light font-semibold transition-colors" wire:navigate>Register</a>
    </p>
</div>
