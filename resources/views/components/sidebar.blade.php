<!-- Mobile overlay -->
<div x-show="sidebarOpen" class="fixed inset-0 z-40 bg-black/50 lg:hidden transition-opacity" @click="sidebarOpen = false" x-transition.opacity style="display: none;"></div>

<aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'" class="fixed lg:static inset-y-0 left-0 z-50 w-60 min-w-[240px] bg-brand-dark flex flex-col overflow-y-auto transition-transform duration-300 lg:translate-x-0 h-full">
    <!-- Logo -->
    <div class="flex items-center justify-between gap-3 px-4 py-5 border-b border-white/10 shrink-0">
        <div class="flex items-center gap-3">
            <div class="w-8 h-8 bg-primary rounded shadow flex items-center justify-center text-white">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
            </div>
            <span class="font-heading text-white text-xl font-bold">NaijaHealth</span>
        </div>
        <button @click="sidebarOpen = false" class="lg:hidden text-white/50 hover:text-white p-1 rounded-md focus:outline-none focus:ring-2 focus:ring-white/20">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </button>
    </div>

    <nav class="flex-1 py-4">
        @if(auth()->user()->isAdmin() && ! (request()->is('doctor*') || request()->is('records*') || request()->routeIs('lab.order')))
            <!-- Admin -->
            <div class="mb-4">
                <div class="text-[10px] font-bold uppercase tracking-widest text-white/30 px-4 pt-5 pb-1">Admin Panel</div>
                <x-nav-item href="{{ route('admin.dashboard') }}" label="System Overview" icon="🛠️" :active="request()->routeIs('admin.dashboard')" />
                <x-nav-item href="{{ route('admin.doctors.pending') }}" label="Doctor Verifications" icon="👨‍⚕️" :active="request()->routeIs('admin.doctors.*')" />
                <x-nav-item href="{{ route('admin.articles') }}" label="Manage Articles" icon="📑" :active="request()->routeIs('admin.articles')" />
                <x-nav-item href="{{ route('admin.users') }}" label="Manage Users" icon="👥" :active="request()->routeIs('admin.users')" />
                <x-nav-item href="{{ route('admin.analytics') }}" label="Analytics & Reports" icon="📈" :active="request()->routeIs('admin.analytics')" />
                <x-nav-item href="{{ route('lab.verify') }}" label="Pending Lab Technicians" icon="🧪" :active="request()->routeIs('lab.verify')" />
            </div>
            <div class="mt-8 px-4 border-t border-white/10 pt-4">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-xs text-white/50 hover:text-white transition-colors block w-full text-left">Logout</button>
                </form>
            </div>

        @elseif(auth()->user()->isDoctor() || (auth()->user()->isAdmin() && (request()->is('doctor*') || request()->is('records*') || request()->routeIs('lab.order'))))
            <!-- Doctor -->
            @if(auth()->user()->isVerifiedDoctor() || auth()->user()->isAdmin())
                <div class="mb-4">
                    <div class="text-[10px] font-bold uppercase tracking-widest text-white/30 px-4 pt-5 pb-1">Doctor Portal</div>
                    <x-nav-item href="{{ route('doctor.dashboard') }}" label="Overview" icon="👨‍⚕️" :active="request()->routeIs('doctor.dashboard')" />
                    <x-nav-item href="{{ route('doctor.consultations') }}" label="Patient Consultations" icon="📱" :active="request()->routeIs('doctor.consultations')" />
                    <x-nav-item href="{{ route('doctor.appointments') }}" label="Manage Appointments" icon="📅" :active="request()->routeIs('doctor.appointments')" />
                    <x-nav-item href="{{ route('lab.order') }}" label="Order Lab Test" icon="🧪" :active="request()->routeIs('lab.order')" />
                    <x-nav-item href="{{ route('records.find') }}" label="Find Patient Records" icon="📋" :active="request()->routeIs('records.find') || request()->routeIs('records.request') || request()->routeIs('records.view')" />
                    <x-nav-item href="{{ route('lab.verify') }}" label="Pending Lab Technicians" icon="🔬" :active="request()->routeIs('lab.verify')" />
                    <x-nav-item href="{{ route('doctor.articles.index') }}" label="Health Library (My Articles)" icon="📑" :active="request()->routeIs('doctor.articles.*')" />
                    <x-nav-item href="{{ route('doctor.profile') }}" label="Profile & Settings" icon="⚙️" :active="request()->routeIs('doctor.profile')" />
                </div>
            @endif
            
            @if(!auth()->user()->isVerifiedDoctor() || auth()->user()->isAdmin())
                <div class="mb-4">
                    <div class="text-[10px] font-bold uppercase tracking-widest text-orange-400/80 px-4 pt-5 pb-1">Verification Status</div>
                    <x-nav-item href="{{ route('doctor.verify') }}" label="Verification Form" icon="📝" :active="request()->routeIs('doctor.verify')" />
                    <x-nav-item href="{{ route('doctor.verification.pending') }}" label="Check Status" icon="⏳" :active="request()->routeIs('doctor.verification.pending')" />
                </div>
            @endif
            <div class="mt-8 px-4 border-t border-white/10 pt-4">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-xs text-white/50 hover:text-white transition-colors block w-full text-left">Logout</button>
                </form>
            </div>

        @elseif(auth()->user()->isLabTechnician())
            <!-- Lab Technician -->
            <div class="mb-4">
                <div class="text-[10px] font-bold uppercase tracking-widest text-white/30 px-4 pt-5 pb-1">Laboratory</div>
                <x-nav-item href="{{ route('lab.queue') }}" label="Test Queue" icon="🧪" :active="request()->routeIs('lab.queue') || request()->routeIs('lab.upload')" />
            </div>
            <div class="mt-8 px-4 border-t border-white/10 pt-4">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-xs text-white/50 hover:text-white transition-colors block w-full text-left">Logout</button>
                </form>
            </div>

        @else
            <!-- Community User -->
            <div class="mb-4">
                <div class="text-[10px] font-bold uppercase tracking-widest text-white/30 px-4 pt-5 pb-1">My Health</div>
                <x-nav-item href="{{ route('dashboard.index') }}" label="Dashboard" icon="📊" :active="request()->routeIs('dashboard.index')" />
                <x-nav-item href="{{ route('dashboard.articles.index') }}" label="Browse Articles" icon="📚" :active="request()->routeIs('dashboard.articles.*')" />
                <x-nav-item href="{{ route('dashboard.consultations.create') }}" label="Request Consultation" icon="🩺" :active="request()->routeIs('dashboard.consultations.create')" />
                <x-nav-item href="{{ route('dashboard.consultations.index') }}" label="My Consultations" icon="💬" :active="request()->routeIs('dashboard.consultations.index')" />
                <x-nav-item href="{{ route('dashboard.appointments.create') }}" label="Book Appointment" icon="🗓️" :active="request()->routeIs('dashboard.appointments.create')" />
                <x-nav-item href="{{ route('dashboard.appointments.index') }}" label="My Appointments" icon="📅" :active="request()->routeIs('dashboard.appointments.index')" />
                <x-nav-item href="{{ route('lab.results') }}" label="My Lab Results" icon="🧪" :active="request()->routeIs('lab.results') || request()->routeIs('lab.results.show')" />
                @php
                    $pendingAccessCount = auth()->user()?->accessRequests()
                        ->where('status', \App\Enums\AccessRequestStatus::Pending->value)
                        ->count();
                @endphp
                <x-nav-item href="{{ route('records.pending') }}"
                             label="Access Requests{{ $pendingAccessCount ? ' ('.$pendingAccessCount.')' : '' }}"
                             icon="🔒"
                             :active="request()->routeIs('records.pending')" />
                <x-nav-item href="{{ route('dashboard.chatbot') }}" label="AI Chatbot" icon="🤖" :active="request()->routeIs('dashboard.chatbot')" />
                <x-nav-item href="{{ route('dashboard.profile') }}" label="Profile & Settings" icon="⚙️" :active="request()->routeIs('dashboard.profile')" />
            </div>
            
            <div class="mt-8 px-4 border-t border-white/10 pt-4">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-xs text-white/50 hover:text-white transition-colors block w-full text-left">Logout</button>
                </form>
            </div>
        @endif
    </nav>
</aside>
