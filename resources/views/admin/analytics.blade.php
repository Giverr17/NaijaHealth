@extends('layouts.app')
@section('title', 'Analytics & Reports – NaijaHealth')

@section('topbar')
    <x-topbar title="Analytics & Reports" breadcrumb="Admin Panel / Analytics" />
@endsection

@section('content')
    <!-- Metric Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="bg-white rounded-card border border-brand-border p-5 shadow-sm">
            <p class="text-xs font-semibold text-brand-mid uppercase tracking-wide mb-1">Total Consultations</p>
            <div class="flex items-end gap-2">
                <span class="text-3xl font-bold text-brand-dark">342</span>
                <span class="text-xs text-green-600 font-semibold mb-1">↑ 12%</span>
            </div>
        </div>
        <div class="bg-white rounded-card border border-brand-border p-5 shadow-sm">
            <p class="text-xs font-semibold text-brand-mid uppercase tracking-wide mb-1">Clinic Appointments</p>
            <div class="flex items-end gap-2">
                <span class="text-3xl font-bold text-brand-dark">486</span>
                <span class="text-xs text-green-600 font-semibold mb-1">↑ 8%</span>
            </div>
        </div>
        <div class="bg-white rounded-card border border-brand-border p-5 shadow-sm">
            <p class="text-xs font-semibold text-brand-mid uppercase tracking-wide mb-1">Chatbot Queries</p>
            <div class="flex items-end gap-2">
                <span class="text-3xl font-bold text-brand-dark">1,920</span>
                <span class="text-xs text-green-600 font-semibold mb-1">↑ 24%</span>
            </div>
        </div>
        <div class="bg-white rounded-card border border-brand-border p-5 shadow-sm">
            <p class="text-xs font-semibold text-brand-mid uppercase tracking-wide mb-1">Avg SUS Score</p>
            <div class="flex items-end gap-2">
                <span class="text-3xl font-bold text-brand-dark">74%</span>
                <span class="text-xs text-brand-mid font-semibold mb-1">Good</span>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
        
        <!-- Consultations by Category -->
        <div class="bg-white rounded-card border border-brand-border overflow-hidden shadow-sm p-5">
            <h3 class="font-heading text-lg font-bold text-brand-dark mb-4">Consultations by Category</h3>
            <div class="space-y-5">
                <div>
                    <div class="flex justify-between text-xs font-semibold mb-1">
                        <span class="text-brand-dark">Malaria / Fever</span>
                        <span class="text-primary">37%</span>
                    </div>
                    <div class="h-2 bg-brand-bg3 rounded-full overflow-hidden">
                        <div class="h-full bg-primary rounded-full" style="width: 37%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-xs font-semibold mb-1">
                        <span class="text-brand-dark">Maternal & Child Health</span>
                        <span class="text-accent-dark">26%</span>
                    </div>
                    <div class="h-2 bg-brand-bg3 rounded-full overflow-hidden">
                        <div class="h-full bg-accent-dark rounded-full" style="width: 26%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-xs font-semibold mb-1">
                        <span class="text-brand-dark">Nutrition & Digestion</span>
                        <span class="text-brand-mid">18%</span>
                    </div>
                    <div class="h-2 bg-brand-bg3 rounded-full overflow-hidden">
                        <div class="h-full bg-brand-mid rounded-full" style="width: 18%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-xs font-semibold mb-1">
                        <span class="text-brand-dark">Other / General</span>
                        <span class="text-gray-400">19%</span>
                    </div>
                    <div class="h-2 bg-brand-bg3 rounded-full overflow-hidden">
                        <div class="h-full bg-gray-400 rounded-full" style="width: 19%"></div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Language Usage -->
        <div class="bg-white rounded-card border border-brand-border overflow-hidden shadow-sm p-5">
            <h3 class="font-heading text-lg font-bold text-brand-dark mb-4">Language Usage (Chatbot)</h3>
            <div class="space-y-4">
                <div>
                    <div class="flex justify-between text-xs font-semibold mb-1">
                        <span class="text-brand-dark">English</span>
                        <span class="text-blue-500">44%</span>
                    </div>
                    <div class="h-2 bg-blue-50 rounded-full overflow-hidden">
                        <div class="h-full bg-blue-500 rounded-full" style="width: 44%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-xs font-semibold mb-1">
                        <span class="text-brand-dark">Pidgin</span>
                        <span class="text-green-500">26%</span>
                    </div>
                    <div class="h-2 bg-green-50 rounded-full overflow-hidden">
                        <div class="h-full bg-green-500 rounded-full" style="width: 26%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-xs font-semibold mb-1">
                        <span class="text-brand-dark">Hausa</span>
                        <span class="text-purple-500">16%</span>
                    </div>
                    <div class="h-2 bg-purple-50 rounded-full overflow-hidden">
                        <div class="h-full bg-purple-500 rounded-full" style="width: 16%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-xs font-semibold mb-1">
                        <span class="text-brand-dark">Yorùbá</span>
                        <span class="text-orange-500">9%</span>
                    </div>
                    <div class="h-2 bg-orange-50 rounded-full overflow-hidden">
                        <div class="h-full bg-orange-500 rounded-full" style="width: 9%"></div>
                    </div>
                </div>
                <div>
                    <div class="flex justify-between text-xs font-semibold mb-1">
                        <span class="text-brand-dark">Igbo</span>
                        <span class="text-red-500">5%</span>
                    </div>
                    <div class="h-2 bg-red-50 rounded-full overflow-hidden">
                        <div class="h-full bg-red-500 rounded-full" style="width: 5%"></div>
                    </div>
                </div>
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
@endsection
