@extends('layouts.app')
@section('title', 'Profile & Settings – NaijaHealth')

@section('topbar')
    <x-topbar title="Profile & Settings" breadcrumb="Dashboard / Settings" />
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 items-start">
        
        <!-- Left: Personal Info -->
        <div class="bg-white rounded-card border border-brand-border shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-brand-border">
                <h3 class="font-heading text-lg font-bold text-brand-dark">Personal Information</h3>
            </div>
            <div class="p-5 space-y-6">
                
                <!-- Avatar Row -->
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-full bg-primary text-white flex items-center justify-center text-2xl font-bold shadow">
                        AO
                    </div>
                    <div>
                        <p class="font-bold text-brand-dark text-lg">Amaka Okonkwo</p>
                        <button type="button" class="text-xs font-semibold text-primary hover:text-primary-light transition-colors border border-primary px-3 py-1 rounded mt-1">Change Avatar</button>
                    </div>
                </div>

                <hr class="border-brand-border">

                <!-- Details Form -->
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold text-brand-mid mb-1.5">First Name</label>
                        <input type="text" value="Amaka" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-brand-mid mb-1.5">Last Name</label>
                        <input type="text" value="Okonkwo" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">Email Address</label>
                    <input type="email" value="amaka@example.com" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-gray-50 focus:outline-none text-brand-mid cursor-not-allowed" disabled>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">Phone Number</label>
                    <input type="tel" value="0801 234 5678" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">State of Residence</label>
                    <select class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans text-brand-dark">
                        <option>Enugu</option>
                        <option>Lagos</option>
                        <option>Abuja (FCT)</option>
                        <option>Rivers</option>
                    </select>
                </div>

                <div class="pt-2">
                    <button type="button" class="bg-primary hover:bg-primary-light text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition-colors shadow-sm">Save Changes</button>
                </div>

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
                    <label class="block text-xs font-semibold text-brand-mid mb-1.5">Primary Language</label>
                    <div class="flex gap-3">
                        <select class="flex-1 px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans text-brand-dark">
                            <option value="en">English</option>
                            <option value="pcm">Pidgin</option>
                            <option value="yo">Yorùbá</option>
                            <option value="ha">Hausa</option>
                            <option value="ig">Igbo</option>
                        </select>
                        <button type="button" class="bg-accent hover:bg-accent-dark text-white px-4 py-2.5 rounded-lg text-sm font-semibold transition-colors shadow-sm">Save</button>
                    </div>
                    <p class="text-xs text-brand-mid mt-2">This will update your interface and default chatbot language.</p>
                </div>
            </div>

            <!-- Security -->
            <div class="bg-white rounded-card border border-brand-border shadow-sm overflow-hidden">
                <div class="px-5 py-4 border-b border-brand-border">
                    <h3 class="font-heading text-lg font-bold text-brand-dark">Change Password</h3>
                </div>
                <div class="p-5 space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-brand-mid mb-1.5">Current Password</label>
                        <input type="password" placeholder="••••••••" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-brand-mid mb-1.5">New Password</label>
                        <input type="password" placeholder="••••••••" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold text-brand-mid mb-1.5">Confirm New Password</label>
                        <input type="password" placeholder="••••••••" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans">
                    </div>
                    <div class="pt-2">
                        <button type="button" class="border border-primary text-primary hover:bg-brand-bg3 px-4 py-2.5 rounded-lg text-sm font-semibold transition-colors">Update Password</button>
                    </div>
                </div>
            </div>

        </div>

    </div>
@endsection
