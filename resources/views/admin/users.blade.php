@extends('layouts.app')
@section('title', 'Manage Users – NaijaHealth')

@section('topbar')
    <x-topbar title="Manage Users" breadcrumb="Admin Panel / Users" />
@endsection

@section('content')
    <!-- Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
        <div class="bg-white rounded-card border border-brand-border border-l-4 border-l-primary p-4 shadow-sm flex items-center gap-4">
            <div class="text-3xl font-bold text-brand-dark">1,158</div>
            <div>
                <p class="text-xs font-semibold text-brand-mid uppercase tracking-wide">Community Users</p>
                <p class="text-[10px] text-green-600 font-semibold mt-0.5">+35 this week</p>
            </div>
        </div>
        <div class="bg-white rounded-card border border-brand-border border-l-4 border-l-blue-500 p-4 shadow-sm flex items-center gap-4">
            <div class="text-3xl font-bold text-brand-dark">87</div>
            <div>
                <p class="text-xs font-semibold text-brand-mid uppercase tracking-wide">Verified Doctors</p>
                <p class="text-[10px] text-green-600 font-semibold mt-0.5">+2 this month</p>
            </div>
        </div>
        <div class="bg-white rounded-card border border-brand-border border-l-4 border-l-red-500 p-4 shadow-sm flex items-center gap-4">
            <div class="text-3xl font-bold text-brand-dark">3</div>
            <div>
                <p class="text-xs font-semibold text-brand-mid uppercase tracking-wide">Administrators</p>
            </div>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white rounded-card border border-brand-border p-4 mb-6 shadow-sm flex flex-col sm:flex-row gap-4 items-end">
        <div class="w-full sm:w-1/3">
            <label class="block text-xs font-semibold text-brand-mid mb-1.5">Role</label>
            <select class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans text-brand-dark">
                <option value="all">All Roles</option>
                <option>User</option>
                <option>Doctor</option>
                <option>Admin</option>
            </select>
        </div>
        <div class="w-full sm:w-1/2 relative">
            <input type="text" placeholder="Search by name, email or state..." class="w-full pl-10 pr-4 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans text-brand-dark">
            <div class="absolute left-3 top-3 text-brand-mid">🔍</div>
        </div>
    </div>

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
                    <tr class="hover:bg-brand-bg/50 transition-colors">
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-brand-bg3 flex items-center justify-center text-xs font-bold text-primary">AO</div>
                                <span class="font-bold text-brand-dark">Amaka Okonkwo</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle text-brand-mid">amaka@example.com</td>
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle text-brand-mid">Enugu</td>
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle">
                            <span class="bg-gray-100 text-gray-700 text-xs font-bold px-2.5 py-1 rounded-full">User</span>
                        </td>
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle">
                            <span class="bg-green-100 text-green-700 text-xs font-bold px-2.5 py-1 rounded-full">Active</span>
                        </td>
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle text-right space-x-2">
                            <button class="border border-brand-border text-brand-mid hover:bg-brand-bg3 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">Edit Role</button>
                            <button class="text-red-500 hover:text-red-600 px-2 py-1 transition-colors" title="Suspend User">🛑</button>
                        </td>
                    </tr>
                    
                    <tr class="hover:bg-brand-bg/50 transition-colors">
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center text-xs font-bold text-blue-700">EN</div>
                                <span class="font-bold text-brand-dark">Dr. Emeka Nwosu</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle text-brand-mid">dr.emeka@example.com</td>
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle text-brand-mid">Lagos</td>
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle">
                            <span class="bg-blue-100 text-blue-700 text-xs font-bold px-2.5 py-1 rounded-full">Doctor</span>
                        </td>
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle">
                            <span class="bg-green-100 text-green-700 text-xs font-bold px-2.5 py-1 rounded-full">Active</span>
                        </td>
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle text-right space-x-2">
                            <button class="border border-brand-border text-brand-mid hover:bg-brand-bg3 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">Edit Role</button>
                            <button class="text-red-500 hover:text-red-600 px-2 py-1 transition-colors" title="Suspend User">🛑</button>
                        </td>
                    </tr>

                    <tr class="hover:bg-brand-bg/50 transition-colors bg-orange-50/30">
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-brand-bg3 flex items-center justify-center text-xs font-bold text-primary">SM</div>
                                <span class="font-bold text-brand-dark">Dr. Sule Musa</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle text-brand-mid">dr.sule@example.com</td>
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle text-brand-mid">Abuja (FCT)</td>
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle">
                            <span class="bg-blue-100 text-blue-700 text-xs font-bold px-2.5 py-1 rounded-full">Doctor</span>
                        </td>
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle">
                            <span class="bg-orange-100 text-orange-700 text-xs font-bold px-2.5 py-1 rounded-full">Pending Approval</span>
                        </td>
                        <td class="px-4 py-3 border-b border-brand-bg2 align-middle text-right space-x-2">
                            <button class="bg-green-500 hover:bg-green-600 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">Approve</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
