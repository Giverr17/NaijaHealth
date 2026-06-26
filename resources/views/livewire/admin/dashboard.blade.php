<div>
    @section('title', 'Admin Dashboard – NaijaHealth')

    @section('topbar')
        <x-topbar title="Admin Panel" breadcrumb="Home / System Overview" />
    @endsection

    <!-- Banner -->
    <div class="bg-gradient-to-r from-red-900 to-red-700 rounded-card p-6 text-white mb-5 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-6 sm:gap-0 shadow-sm animate-[fadeIn_0.3s_ease]">
        <div>
            <h2 class="font-heading text-2xl font-bold mb-1">System Overview</h2>
            <p class="text-sm text-red-200">{{ date('F d, Y') }} • All systems operational</p>
        </div>
        <div class="w-full sm:w-auto">
            <button wire:click="generateReport" class="w-full sm:w-auto bg-white/10 hover:bg-white/20 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors backdrop-blur-sm border border-white/20 shadow-sm flex items-center justify-center gap-2">
                <span>📥</span> Generate Report
            </button>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-card border border-brand-border p-5 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-2">
                <span class="text-3xl font-bold text-brand-dark">{{ $totalUsers }}</span>
                <div class="w-8 h-8 rounded-full bg-brand-bg3 flex items-center justify-center text-primary">👥</div>
            </div>
            <p class="text-xs font-semibold text-brand-mid uppercase tracking-wide">Total Users</p>
        </div>
        <div class="bg-white rounded-card border border-brand-border p-5 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-2">
                <span class="text-3xl font-bold text-brand-dark">{{ $verifiedDoctors }}</span>
                <div class="w-8 h-8 rounded-full bg-blue-50 flex items-center justify-center text-blue-600">👨‍⚕️</div>
            </div>
            <p class="text-xs font-semibold text-brand-mid uppercase tracking-wide">Verified Doctors</p>
        </div>
        <div class="bg-white rounded-card border border-brand-border p-5 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-2">
                <span class="text-3xl font-bold text-brand-dark">{{ $pendingReviews }}</span>
                <div class="w-8 h-8 rounded-full bg-orange-50 flex items-center justify-center text-orange-600">⌛</div>
            </div>
            <p class="text-xs font-semibold text-brand-mid uppercase tracking-wide">Pending Reviews</p>
        </div>
        <div class="bg-white rounded-card border border-brand-border p-5 shadow-sm hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between mb-2">
                <span class="text-3xl font-bold text-brand-dark">{{ $totalArticles }}</span>
                <div class="w-8 h-8 rounded-full bg-green-50 flex items-center justify-center text-green-600">📚</div>
            </div>
            <p class="text-xs font-semibold text-brand-mid uppercase tracking-wide">Total Articles</p>
        </div>
    </div>

    <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
        
        <!-- Recent Registrations -->
        <div class="bg-white rounded-card border border-brand-border overflow-hidden shadow-sm">
            <div class="px-5 py-4 border-b border-brand-border flex items-center justify-between">
                <h3 class="font-heading text-lg font-bold text-brand-dark">Recent Registrations</h3>
                <a href="{{ route('admin.users') }}" class="text-xs font-semibold text-primary hover:text-primary-light">View All Users</a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr>
                            <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3 border-b border-brand-border">Name</th>
                            <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3 border-b border-brand-border">State</th>
                            <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3 border-b border-brand-border">Role</th>
                            <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3 border-b border-brand-border">Joined</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        @forelse($recentUsers as $u)
                            <tr class="hover:bg-brand-bg/50 transition-colors">
                                <td class="px-4 py-3 border-b border-brand-bg2 align-middle font-bold text-brand-dark">
                                    {{ $u->name }}
                                </td>
                                <td class="px-4 py-3 border-b border-brand-bg2 align-middle text-brand-mid">
                                    {{ $u->state ?? 'Not set' }}
                                </td>
                                <td class="px-4 py-3 border-b border-brand-bg2 align-middle">
                                    @if($u->isAdmin())
                                        <span class="bg-red-100 text-red-700 text-xs font-bold px-2.5 py-1 rounded-full">Admin</span>
                                    @elseif($u->isDoctor())
                                        <span class="bg-blue-100 text-blue-700 text-xs font-bold px-2.5 py-1 rounded-full">Doctor</span>
                                    @else
                                        <span class="bg-gray-100 text-gray-700 text-xs font-bold px-2.5 py-1 rounded-full">Patient</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 border-b border-brand-bg2 align-middle text-brand-mid text-xs">
                                    {{ $u->created_at->diffForHumans() }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-6 text-center text-brand-mid text-sm">
                                    No registrations found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- System Health -->
        <div class="bg-white rounded-card border border-brand-border overflow-hidden shadow-sm">
            <div class="px-5 py-4 border-b border-brand-border">
                <h3 class="font-heading text-lg font-bold text-brand-dark">System Health</h3>
            </div>
            <div class="p-5 space-y-6">
                
                <!-- Progress 1 -->
                <div>
                    <div class="flex justify-between text-xs font-semibold mb-1">
                        <span class="text-brand-dark">Database Server</span>
                        <span class="{{ $dbOnline ? 'text-green-600' : 'text-red-600' }}">
                            {{ $dbOnline ? 'Connected (100% Online)' : 'Disconnected' }}
                        </span>
                    </div>
                    <div class="h-2 bg-brand-bg3 rounded-full overflow-hidden">
                        <div class="h-full {{ $dbOnline ? 'bg-green-500' : 'bg-red-500' }} rounded-full" style="width: {{ $dbOnline ? '100%' : '0%' }}"></div>
                    </div>
                </div>

                <!-- Progress 2 -->
                <div>
                    <div class="flex justify-between text-xs font-semibold mb-1">
                        <span class="text-brand-dark">Gemini AI Integration</span>
                        <span class="{{ $geminiConfigured ? 'text-green-600' : 'text-orange-600' }}">
                            {{ $geminiConfigured ? 'Fully Configured' : 'Missing API Key' }}
                        </span>
                    </div>
                    <div class="h-2 bg-brand-bg3 rounded-full overflow-hidden">
                        <div class="h-full {{ $geminiConfigured ? 'bg-green-500' : 'bg-orange-500' }} rounded-full" style="width: {{ $geminiConfigured ? '100%' : '20%' }}"></div>
                    </div>
                </div>

                <hr class="border-brand-border">

                <!-- Service Statuses -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-green-50 border border-green-200 rounded-lg p-3">
                        <p class="text-xs font-semibold text-brand-mid mb-1">Gemini Model (3.5 Flash)</p>
                        <div class="flex items-center gap-2 text-green-700 text-sm font-bold">
                            <div class="w-2 h-2 rounded-full bg-green-500"></div>
                            Operational
                        </div>
                    </div>
                    <div class="bg-green-50 border border-green-200 rounded-lg p-3">
                        <p class="text-xs font-semibold text-brand-mid mb-1">Google Translate Widget</p>
                        <div class="flex items-center gap-2 text-green-700 text-sm font-bold">
                            <div class="w-2 h-2 rounded-full bg-green-500"></div>
                            Operational
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
</div>
