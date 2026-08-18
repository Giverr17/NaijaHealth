@extends('layouts.app')
@section('title', 'Admin Dashboard – NaijaHealth')

@section('topbar')
    <x-topbar title="Admin Panel" breadcrumb="Home / System Overview" />
@endsection

@section('content')
    <!-- Banner -->
    <div class="bg-gradient-to-r from-red-900 to-red-700 rounded-card p-6 text-white mb-5 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-6 sm:gap-0 shadow-sm">
        <div>
            <h2 class="font-heading text-2xl font-bold mb-1">System Overview</h2>
            <p class="text-sm text-red-200">{{ date('F d, Y') }} • All systems operational</p>
        </div>
        <div class="w-full sm:w-auto">
            <button class="w-full sm:w-auto bg-white/10 hover:bg-white/20 text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors backdrop-blur-sm border border-white/20 shadow-sm flex items-center justify-center gap-2">
                <span>📥</span> Generate Report
            </button>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-card border border-brand-border p-5 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="text-3xl font-bold text-brand-dark">{{ \App\Models\User::count() }}</span>
                <div class="w-8 h-8 rounded-full bg-brand-bg3 flex items-center justify-center text-primary">👥</div>
            </div>
            <p class="text-xs font-semibold text-brand-mid uppercase tracking-wide">Total Users</p>
        </div>
        <div class="bg-white rounded-card border border-brand-border p-5 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="text-3xl font-bold text-brand-dark">{{ \App\Models\DoctorVerification::where('status', \App\Enums\DoctorVerificationStatus::Approved)->count() }}</span>
                <div class="w-8 h-8 rounded-full bg-blue-50 flex items-center justify-center text-blue-600">👨‍⚕️</div>
            </div>
            <p class="text-xs font-semibold text-brand-mid uppercase tracking-wide">Verified Doctors</p>
        </div>
        <div class="bg-white rounded-card border border-brand-border p-5 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="text-3xl font-bold text-brand-dark">{{ \App\Models\DoctorVerification::where('status', \App\Enums\DoctorVerificationStatus::Pending)->count() }}</span>
                <div class="w-8 h-8 rounded-full bg-orange-50 flex items-center justify-center text-orange-600">⌛</div>
            </div>
            <p class="text-xs font-semibold text-brand-mid uppercase tracking-wide">Pending Reviews</p>
        </div>
        <div class="bg-white rounded-card border border-brand-border p-5 shadow-sm">
            <div class="flex items-center justify-between mb-2">
                <span class="text-3xl font-bold text-brand-dark">{{ \App\Models\Article::count() }}</span>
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
                        <tr class="hover:bg-brand-bg/50 transition-colors">
                            <td class="px-4 py-3 border-b border-brand-bg2 align-middle font-bold text-brand-dark">Chidinma Nwosu</td>
                            <td class="px-4 py-3 border-b border-brand-bg2 align-middle text-brand-mid">Lagos</td>
                            <td class="px-4 py-3 border-b border-brand-bg2 align-middle">
                                <span class="bg-gray-100 text-gray-700 text-xs font-bold px-2.5 py-1 rounded-full">User</span>
                            </td>
                            <td class="px-4 py-3 border-b border-brand-bg2 align-middle text-brand-mid text-xs">10 min ago</td>
                        </tr>
                        <tr class="hover:bg-brand-bg/50 transition-colors">
                            <td class="px-4 py-3 border-b border-brand-bg2 align-middle font-bold text-brand-dark">Dr. Sule Musa</td>
                            <td class="px-4 py-3 border-b border-brand-bg2 align-middle text-brand-mid">Abuja (FCT)</td>
                            <td class="px-4 py-3 border-b border-brand-bg2 align-middle">
                                <span class="bg-blue-100 text-blue-700 text-xs font-bold px-2.5 py-1 rounded-full">Doctor</span>
                            </td>
                            <td class="px-4 py-3 border-b border-brand-bg2 align-middle text-brand-mid text-xs">2 hrs ago</td>
                        </tr>
                        <tr class="hover:bg-brand-bg/50 transition-colors">
                            <td class="px-4 py-3 border-b border-brand-bg2 align-middle font-bold text-brand-dark">Kelechi Eze</td>
                            <td class="px-4 py-3 border-b border-brand-bg2 align-middle text-brand-mid">Anambra</td>
                            <td class="px-4 py-3 border-b border-brand-bg2 align-middle">
                                <span class="bg-gray-100 text-gray-700 text-xs font-bold px-2.5 py-1 rounded-full">User</span>
                            </td>
                            <td class="px-4 py-3 border-b border-brand-bg2 align-middle text-brand-mid text-xs">5 hrs ago</td>
                        </tr>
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
                        <span class="text-brand-dark">API Uptime</span>
                        <span class="text-green-600">99.8%</span>
                    </div>
                    <div class="h-2 bg-brand-bg3 rounded-full overflow-hidden">
                        <div class="h-full bg-green-500 rounded-full" style="width: 99.8%"></div>
                    </div>
                </div>

                <!-- Progress 2 -->
                <div>
                    <div class="flex justify-between text-xs font-semibold mb-1">
                        <span class="text-brand-dark">Database Load</span>
                        <span class="text-accent-dark">42%</span>
                    </div>
                    <div class="h-2 bg-brand-bg3 rounded-full overflow-hidden">
                        <div class="h-full bg-accent rounded-full" style="width: 42%"></div>
                    </div>
                </div>

                <hr class="border-brand-border">

                <!-- Service Statuses -->
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-green-50 border border-green-200 rounded-lg p-3">
                        <p class="text-xs font-semibold text-brand-mid mb-1">OpenAI API</p>
                        <div class="flex items-center gap-2 text-green-700 text-sm font-bold">
                            <div class="w-2 h-2 rounded-full bg-green-500"></div>
                            Operational
                        </div>
                    </div>
                    <div class="bg-green-50 border border-green-200 rounded-lg p-3">
                        <p class="text-xs font-semibold text-brand-mid mb-1">Google Translate API</p>
                        <div class="flex items-center gap-2 text-green-700 text-sm font-bold">
                            <div class="w-2 h-2 rounded-full bg-green-500"></div>
                            Operational
                        </div>
                    </div>
                </div>

            </div>
        </div>

    </div>
@endsection
