<div>
    @section('topbar')
        <x-topbar title="Patient Dashboard" breadcrumb="Home / Dashboard" />
    @endsection

    <!-- Greeting Banner -->
    <div class="bg-gradient-to-r from-primary to-primary-light rounded-card p-6 text-white mb-5 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-6 sm:gap-0 shadow-sm">
        <div>
            @php
                $hour = now()->hour;
                $greeting = 'Good evening';
                if ($hour < 12) {
                    $greeting = 'Good morning';
                } elseif ($hour < 17) {
                    $greeting = 'Good afternoon';
                }
            @endphp
            <h2 class="font-heading text-2xl font-bold mb-1">{{ $greeting }} 👋, {{ explode(' ', auth()->user()->name)[0] }}</h2>
            <p class="text-sm text-white/80">Community User • NaijaHealth</p>
        </div>
        <div class="flex gap-4 w-full sm:w-auto overflow-x-auto pb-2 sm:pb-0">
            <div class="bg-white/10 px-4 py-2 rounded-lg backdrop-blur-sm">
                <p class="text-xs text-white/70 uppercase tracking-widest font-bold">Appointments</p>
                <p class="text-xl font-bold">{{ $stats['upcoming_appointments'] }} Upcoming</p>
            </div>
            <div class="bg-white/10 px-4 py-2 rounded-lg backdrop-blur-sm">
                <p class="text-xs text-white/70 uppercase tracking-widest font-bold">Consultations</p>
                <p class="text-xl font-bold">{{ $stats['active_consultations'] }} Active</p>
            </div>
        </div>
    </div>

    <!-- Quick Action Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <a href="{{ route('dashboard.articles.index') }}" class="bg-white rounded-card border-l-4 border-l-primary border-t border-r border-b border-brand-border p-5 hover:shadow-md transition-shadow group flex items-center gap-4">
            <div class="w-10 h-10 rounded-full bg-brand-bg3 flex items-center justify-center text-primary group-hover:bg-primary group-hover:text-white transition-colors">
                📚
            </div>
            <div>
                <h3 class="font-bold text-brand-dark text-sm">Health Library</h3>
                <p class="text-xs text-brand-mid">Read localized articles</p>
            </div>
        </a>
        <a href="{{ route('dashboard.consultations.create') }}" class="bg-white rounded-card border-l-4 border-l-accent border-t border-r border-b border-brand-border p-5 hover:shadow-md transition-shadow group flex items-center gap-4">
            <div class="w-10 h-10 rounded-full bg-brand-bg3 flex items-center justify-center text-accent group-hover:bg-accent group-hover:text-white transition-colors">
                🩺
            </div>
            <div>
                <h3 class="font-bold text-brand-dark text-sm">Consult Doctor</h3>
                <p class="text-xs text-brand-mid">Request a virtual session</p>
            </div>
        </a>
        <a href="{{ route('dashboard.appointments.create') }}" class="bg-white rounded-card border-l-4 border-l-primary-light border-t border-r border-b border-brand-border p-5 hover:shadow-md transition-shadow group flex items-center gap-4">
            <div class="w-10 h-10 rounded-full bg-brand-bg3 flex items-center justify-center text-primary-light group-hover:bg-primary-light group-hover:text-white transition-colors">
                🗓️
            </div>
            <div>
                <h3 class="font-bold text-brand-dark text-sm">Book Appointment</h3>
                <p class="text-xs text-brand-mid">Schedule clinic visit</p>
            </div>
        </a>
        <a href="{{ route('dashboard.chatbot') }}" class="bg-white rounded-card border-l-4 border-l-accent-dark border-t border-r border-b border-brand-border p-5 hover:shadow-md transition-shadow group flex items-center gap-4">
            <div class="w-10 h-10 rounded-full bg-brand-bg3 flex items-center justify-center text-accent-dark group-hover:bg-accent-dark group-hover:text-white transition-colors">
                🤖
            </div>
            <div>
                <h3 class="font-bold text-brand-dark text-sm">AI Chatbot</h3>
                <p class="text-xs text-brand-mid">Get instant triage</p>
            </div>
        </a>
    </div>

    <!-- 2 Col Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        
        <!-- Upcoming Appointments -->
        <div class="bg-white rounded-card border border-brand-border overflow-hidden">
            <div class="px-5 py-4 border-b border-brand-border flex items-center justify-between">
                <h3 class="font-heading text-lg font-bold text-brand-dark">Upcoming Appointments</h3>
                <a href="{{ route('dashboard.appointments.index') }}" class="text-xs font-semibold text-primary hover:text-primary-light">View All</a>
            </div>
            <div class="p-0">
                @forelse($upcomingAppointments as $appointment)
                    <div class="border-b border-brand-bg2 p-4 flex justify-between items-center hover:bg-brand-bg/50 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full bg-brand-bg3 flex items-center justify-center text-primary font-bold">
                                {{ substr($appointment->doctor->name, 0, 2) }}
                            </div>
                            <div>
                                <h4 class="font-bold text-sm text-brand-dark">{{ $appointment->doctor->name }}</h4>
                                <p class="text-xs text-brand-mid">{{ $appointment->doctor->specialization ?? 'General Practice' }} • {{ $appointment->appointment_date->format('M d') }}, {{ \Carbon\Carbon::parse($appointment->appointment_time)->format('h:i A') }}</p>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold
                            {{ $appointment->status === \App\Enums\AppointmentStatus::Confirmed ? 'bg-blue-100 text-blue-700' : 'bg-orange-100 text-orange-700' }}">
                            {{ $appointment->status->label() }}
                        </span>
                    </div>
                @empty
                    <div class="p-8 text-center text-brand-mid">
                        <div class="text-3xl mb-2 opacity-30">🗓️</div>
                        <p class="text-sm font-semibold">No upcoming appointments</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Recent Consultations -->
        <div class="bg-white rounded-card border border-brand-border overflow-hidden">
            <div class="px-5 py-4 border-b border-brand-border flex items-center justify-between">
                <h3 class="font-heading text-lg font-bold text-brand-dark">Recent Consultations</h3>
                <a href="{{ route('dashboard.consultations.index') }}" class="text-xs font-semibold text-primary hover:text-primary-light">View All</a>
            </div>
            <div class="p-0">
                @forelse($recentConsultations as $consultation)
                    <div class="border-b border-brand-bg2 p-4 flex justify-between items-center hover:bg-brand-bg/50 transition-colors">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-full {{ $consultation->status === \App\Enums\ConsultationStatus::Active ? 'bg-blue-100 text-blue-700' : 'bg-green-100 text-green-700' }} flex items-center justify-center">🩺</div>
                            <div>
                                <h4 class="font-bold text-sm text-brand-dark max-w-[200px] truncate">{{ $consultation->symptoms_summary }}</h4>
                                <p class="text-xs text-brand-mid">{{ $consultation->doctor?->name ?? 'Unassigned' }} • {{ $consultation->created_at->diffForHumans() }}</p>
                            </div>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-xs font-bold
                            @if($consultation->status === \App\Enums\ConsultationStatus::Pending) bg-orange-100 text-orange-700
                            @elseif($consultation->status === \App\Enums\ConsultationStatus::Active) bg-blue-100 text-blue-700
                            @else bg-green-100 text-green-700 @endif">
                            {{ $consultation->status->label() }}
                        </span>
                    </div>
                @empty
                    <div class="p-8 text-center text-brand-mid">
                        <div class="text-3xl mb-2 opacity-30">🩺</div>
                        <p class="text-sm font-semibold">No recent consultations</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
