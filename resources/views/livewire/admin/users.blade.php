<div>
    @section('title', 'Manage Users – NaijaHealth')

    @section('topbar')
        <x-topbar title="Manage Users" breadcrumb="Admin Panel / Users" />
    @endsection

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-card border border-brand-border border-l-4 border-l-primary p-4 shadow-sm flex items-center gap-4">
            <div class="text-3xl font-bold text-brand-dark">{{ $patientCount }}</div>
            <div>
                <p class="text-xs font-semibold text-brand-mid uppercase tracking-wide">Community Patients</p>
            </div>
        </div>
        <div class="bg-white rounded-card border border-brand-border border-l-4 border-l-blue-500 p-4 shadow-sm flex items-center gap-4">
            <div class="text-3xl font-bold text-brand-dark">{{ $doctorCount }}</div>
            <div>
                <p class="text-xs font-semibold text-brand-mid uppercase tracking-wide">Verified Doctors</p>
            </div>
        </div>
        <div class="bg-white rounded-card border border-brand-border border-l-4 border-l-red-500 p-4 shadow-sm flex items-center gap-4">
            <div class="text-3xl font-bold text-brand-dark">{{ $adminCount }}</div>
            <div>
                <p class="text-xs font-semibold text-brand-mid uppercase tracking-wide">Administrators</p>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white rounded-card border border-brand-border p-4 mb-6 shadow-sm flex flex-col sm:flex-row gap-4 items-end animate-[fadeIn_0.2s_ease]">
        <div class="w-full sm:w-1/3">
            <label class="block text-xs font-semibold text-brand-mid mb-1.5">Role Filter</label>
            <select wire:model.live="roleFilter" class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans text-brand-dark">
                <option value="all">All Roles</option>
                <option value="patient">Patient</option>
                <option value="doctor">Doctor</option>
                <option value="admin">Admin</option>
            </select>
        </div>
        <div class="w-full sm:w-1/2 relative">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Search by name, email or state..." class="w-full pl-10 pr-4 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans text-brand-dark">
            <div class="absolute left-3 top-3 text-brand-mid">🔍</div>
        </div>
    </div>

    @if (session()->has('success'))
        <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
            <span class="block sm:inline font-semibold">{{ session('success') }}</span>
        </div>
    @endif
    @if (session()->has('error'))
        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative">
            <span class="block sm:inline font-semibold">{{ session('error') }}</span>
        </div>
    @endif

    <!-- Table -->
    <div class="bg-white rounded-card border border-brand-border overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3 border-b border-brand-border">User</th>
                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3 border-b border-brand-border">Email</th>
                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3 border-b border-brand-border">State</th>
                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3 border-b border-brand-border">Role</th>
                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3 border-b border-brand-border">Status</th>
                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3 border-b border-brand-border text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    @forelse($users as $u)
                        @php
                            $isDoctorPending = $u->isDoctor() && $u->doctorVerification && $u->doctorVerification->status === \App\Enums\DoctorVerificationStatus::Pending;
                        @endphp
                        <tr class="hover:bg-brand-bg/50 transition-colors {{ $isDoctorPending ? 'bg-orange-50/20' : '' }}">
                            <td class="px-4 py-3 border-b border-brand-bg2 align-middle">
                                <div class="flex items-center gap-3">
                                    <div class="w-8 h-8 rounded-full bg-brand-bg3 flex items-center justify-center text-xs font-bold text-primary uppercase">
                                        {{ substr($u->name, 0, 2) }}
                                    </div>
                                    <span class="font-bold text-brand-dark">{{ $u->name }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-3 border-b border-brand-bg2 align-middle text-brand-mid">{{ $u->email }}</td>
                            <td class="px-4 py-3 border-b border-brand-bg2 align-middle text-brand-mid">{{ $u->state ?? 'Not set' }}</td>
                            <td class="px-4 py-3 border-b border-brand-bg2 align-middle">
                                @if($u->id !== auth()->id())
                                    <select onchange="confirm('Change role for this user?') && @this.changeRole({{ $u->id }}, this.value)" class="px-2 py-1 text-xs border border-brand-border rounded bg-white font-semibold text-brand-dark focus:outline-none cursor-pointer">
                                        <option value="patient" {{ $u->role === \App\Enums\UserRole::Patient ? 'selected' : '' }}>Patient</option>
                                        <option value="doctor" {{ $u->role === \App\Enums\UserRole::Doctor ? 'selected' : '' }}>Doctor</option>
                                        <option value="admin" {{ $u->role === \App\Enums\UserRole::Admin ? 'selected' : '' }}>Admin</option>
                                    </select>
                                @else
                                    <span class="bg-red-100 text-red-700 text-xs font-bold px-2.5 py-1 rounded-full uppercase">Admin (You)</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 border-b border-brand-bg2 align-middle">
                                @if($u->is_suspended)
                                    <span class="bg-red-100 text-red-700 text-xs font-bold px-2.5 py-1 rounded-full">Suspended</span>
                                @elseif($u->isDoctor() && $u->doctorVerification)
                                    @if($u->doctorVerification->status === \App\Enums\DoctorVerificationStatus::Approved)
                                        <span class="bg-green-100 text-green-700 text-xs font-bold px-2.5 py-1 rounded-full">Verified Doctor</span>
                                    @elseif($u->doctorVerification->status === \App\Enums\DoctorVerificationStatus::Pending)
                                        <span class="bg-orange-100 text-orange-700 text-xs font-bold px-2.5 py-1 rounded-full">Pending Verification</span>
                                    @else
                                        <span class="bg-gray-100 text-gray-700 text-xs font-bold px-2.5 py-1 rounded-full">Verification Rejected</span>
                                    @endif
                                @else
                                    <span class="bg-green-100 text-green-700 text-xs font-bold px-2.5 py-1 rounded-full">Active</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 border-b border-brand-bg2 align-middle text-right space-x-2">
                                @if($u->id !== auth()->id())
                                    @if($isDoctorPending)
                                        <button wire:click="approveDoctor({{ $u->id }})" class="bg-green-500 hover:bg-green-600 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">
                                            Approve
                                        </button>
                                        <a href="{{ route('admin.doctors.review', $u->doctorVerification->id) }}" class="border border-brand-border text-brand-dark hover:bg-brand-bg3 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors inline-block">
                                            Review
                                        </a>
                                    @endif
                                    
                                    <button wire:click="toggleSuspension({{ $u->id }})" class="border border-brand-border {{ $u->is_suspended ? 'text-green-600 border-green-200 bg-green-50/55 hover:bg-green-50' : 'text-red-500 border-red-200 hover:bg-red-50/50' }} px-3 py-1.5 rounded-lg text-xs font-semibold transition-all">
                                        {{ $u->is_suspended ? 'Activate User' : 'Suspend User' }}
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-brand-mid text-sm">
                                No users found matching the filter or search criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($users->hasPages())
            <div class="px-5 py-4 border-t border-brand-border">
                {{ $users->links() }}
            </div>
        @endif
    </div>
</div>
