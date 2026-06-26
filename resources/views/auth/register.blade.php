@extends('layouts.guest')
@section('title', 'Register – NaijaHealth')

@section('content')
    <h2 class="font-heading text-2xl font-bold text-brand-dark mb-6 text-center">Create an Account</h2>
    
    <div class="space-y-4">
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-brand-mid mb-1.5">First Name</label>
                <input type="text" placeholder="Amaka" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
            </div>
            <div>
                <label class="block text-xs font-semibold text-brand-mid mb-1.5">Last Name</label>
                <input type="text" placeholder="Okonkwo" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold text-brand-mid mb-1.5">Email Address</label>
            <input type="email" placeholder="amaka@example.com" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
        </div>
        
        <div>
            <label class="block text-xs font-semibold text-brand-mid mb-1.5">Phone Number</label>
            <input type="tel" placeholder="0801 234 5678" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-brand-mid mb-1.5">State</label>
                <select class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans text-brand-dark">
                    <option value="">Select State</option>
                    <option>Lagos</option>
                    <option>Abuja (FCT)</option>
                    <option>Rivers</option>
                    <option>Kano</option>
                    <option>Enugu</option>
                    <option>Anambra</option>
                    <!-- other states ... -->
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold text-brand-mid mb-1.5">Language Pref</label>
                <select class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans text-brand-dark">
                    <option value="en">English</option>
                    <option value="pcm">Pidgin</option>
                    <option value="yo">Yorùbá</option>
                    <option value="ha">Hausa</option>
                    <option value="ig">Igbo</option>
                </select>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold text-brand-mid mb-1.5">Password</label>
                <input type="password" placeholder="••••••••" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
            </div>
            <div>
                <label class="block text-xs font-semibold text-brand-mid mb-1.5">Confirm</label>
                <input type="password" placeholder="••••••••" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
            </div>
        </div>

        <!-- NDPR Notice -->
        <div class="bg-brand-bg3 rounded-lg p-3 text-xs text-brand-mid mt-2">
            By registering, you agree to our Terms of Service and acknowledge our NDPR-compliant Privacy Policy regarding your health data.
        </div>

        <button type="button" class="w-full bg-primary hover:bg-primary-light text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition-colors mt-2">Create Account</button>
    </div>

    <p class="mt-6 text-center text-sm text-brand-mid">
        Already have an account? <a href="{{ route('login') }}" class="text-primary hover:text-primary-light font-semibold transition-colors">Sign In</a>
    </p>
@endsection
