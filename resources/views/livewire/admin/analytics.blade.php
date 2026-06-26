<div>
    @section('title', 'Analytics & Reports – NaijaHealth')

    @section('topbar')
        <x-topbar title="Analytics & Reports" breadcrumb="Admin Panel / Analytics" />
    @endsection

    <!-- Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-card border border-brand-border p-5 shadow-sm">
            <p class="text-xs font-semibold text-brand-mid uppercase tracking-wide mb-1">Total Consultations</p>
            <div class="flex items-end gap-2">
                <span class="text-3xl font-bold text-brand-dark">{{ $totalConsultations }}</span>
            </div>
        </div>
        <div class="bg-white rounded-card border border-brand-border p-5 shadow-sm">
            <p class="text-xs font-semibold text-brand-mid uppercase tracking-wide mb-1">Clinic Appointments</p>
            <div class="flex items-end gap-2">
                <span class="text-3xl font-bold text-brand-dark">{{ $totalAppointments }}</span>
            </div>
        </div>
        <div class="bg-white rounded-card border border-brand-border p-5 shadow-sm">
            <p class="text-xs font-semibold text-brand-mid uppercase tracking-wide mb-1">Chatbot Queries</p>
            <div class="flex items-end gap-2">
                <span class="text-3xl font-bold text-brand-dark">{{ $totalChatbotQueries }}</span>
            </div>
        </div>
        <div class="bg-white rounded-card border border-brand-border p-5 shadow-sm">
            <p class="text-xs font-semibold text-brand-mid uppercase tracking-wide mb-1">Avg Resolved Ratio</p>
            <div class="flex items-end gap-2">
                <span class="text-3xl font-bold text-brand-dark">{{ $avgSusScore }}%</span>
                <span class="text-xs text-brand-mid font-semibold mb-1">Satisfactory</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        
        <!-- Consultations by Category -->
        <div class="bg-white rounded-card border border-brand-border overflow-hidden shadow-sm p-5 animate-[fadeIn_0.2s_ease]">
            <h3 class="font-heading text-lg font-bold text-brand-dark mb-4">Consultations by Category</h3>
            <div class="space-y-5">
                @foreach($categories as $cat)
                    <div>
                        <div class="flex justify-between text-xs font-semibold mb-1">
                            <span class="text-brand-dark">{{ $cat['name'] }}</span>
                            <span class="text-brand-dark font-bold">{{ $cat['percentage'] }}%</span>
                        </div>
                        <div class="h-2 bg-brand-bg3 rounded-full overflow-hidden">
                            <div class="h-full {{ $cat['color'] }} rounded-full" style="width: {{ $cat['percentage'] }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Language Usage -->
        <div class="bg-white rounded-card border border-brand-border overflow-hidden shadow-sm p-5 animate-[fadeIn_0.2s_ease]">
            <h3 class="font-heading text-lg font-bold text-brand-dark mb-4">Language Usage (Chatbot)</h3>
            <div class="space-y-4">
                @foreach($languages as $code => $lang)
                    <div>
                        <div class="flex justify-between text-xs font-semibold mb-1">
                            <span class="text-brand-dark">{{ $lang['name'] }}</span>
                            <span class="text-brand-dark font-bold">{{ $lang['percentage'] }}%</span>
                        </div>
                        <div class="h-2 {{ $lang['bar_bg'] }} rounded-full overflow-hidden">
                            <div class="h-full {{ $lang['color'] }} rounded-full" style="width: {{ $lang['percentage'] }}%"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>

    <!-- Security Compliance -->
    <div class="bg-white rounded-card border border-brand-border overflow-hidden shadow-sm p-5">
        <h3 class="font-heading text-lg font-bold text-brand-dark mb-4">Security & Compliance Checklist</h3>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
            <div class="bg-green-50 border border-green-200 rounded-xl p-4 text-center">
                <div class="text-green-600 text-xl mb-1">✓</div>
                <div class="text-xs font-bold text-brand-dark">CSRF Protection</div>
            </div>
            <div class="bg-green-50 border border-green-200 rounded-xl p-4 text-center">
                <div class="text-green-600 text-xl mb-1">✓</div>
                <div class="text-xs font-bold text-brand-dark">SQL Injection Prev</div>
            </div>
            <div class="bg-green-50 border border-green-200 rounded-xl p-4 text-center">
                <div class="text-green-600 text-xl mb-1">✓</div>
                <div class="text-xs font-bold text-brand-dark">XSS Protection</div>
            </div>
            <div class="bg-green-50 border border-green-200 rounded-xl p-4 text-center">
                <div class="text-green-600 text-xl mb-1">✓</div>
                <div class="text-xs font-bold text-brand-dark">HTTPS / TLS</div>
            </div>
            <div class="bg-green-50 border border-green-200 rounded-xl p-4 text-center">
                <div class="text-green-600 text-xl mb-1">✓</div>
                <div class="text-xs font-bold text-brand-dark">Role-Based Access</div>
            </div>
            <div class="bg-green-50 border border-green-200 rounded-xl p-4 text-center">
                <div class="text-green-600 text-xl mb-1">✓</div>
                <div class="text-xs font-bold text-brand-dark">bcrypt Hashing</div>
            </div>
            <div class="bg-green-50 border border-green-200 rounded-xl p-4 text-center">
                <div class="text-green-600 text-xl mb-1">✓</div>
                <div class="text-xs font-bold text-brand-dark">OWASP Top 10</div>
            </div>
            <div class="bg-green-50 border border-green-200 rounded-xl p-4 text-center">
                <div class="text-green-600 text-xl mb-1">✓</div>
                <div class="text-xs font-bold text-brand-dark">NDPR Compliant</div>
            </div>
        </div>
    </div>
</div>
