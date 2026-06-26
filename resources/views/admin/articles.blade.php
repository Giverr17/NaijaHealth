@extends('layouts.app')
@section('title', 'Manage Articles – NaijaHealth')

@section('topbar')
    <x-topbar title="Manage Articles" breadcrumb="Admin Panel / Articles" />
@endsection

@section('content')
    <div class="mb-6 flex items-center justify-between">
        <h2 class="font-heading text-xl text-brand-dark">Health Library Content</h2>
        <button class="bg-primary hover:bg-primary-light text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors flex items-center gap-2">
            <span>+</span> New Article
        </button>
    </div>

    <!-- Filter Bar -->
    <div class="bg-white rounded-card border border-brand-border p-4 mb-6 shadow-sm flex flex-col sm:flex-row gap-4 items-end">
        <div class="w-full sm:w-1/3">
            <label class="block text-xs font-semibold text-brand-mid mb-1.5">Category</label>
            <select class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans text-brand-dark">
                <option value="all">All Categories</option>
                <option>Malaria</option>
                <option>Maternal</option>
                <option>Nutrition</option>
                <option>Diabetes</option>
            </select>
        </div>
        <div class="w-full sm:w-1/2 relative">
            <input type="text" placeholder="Search by title..." class="w-full pl-10 pr-4 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans text-brand-dark">
            <div class="absolute left-3 top-3 text-brand-mid">🔍</div>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-card border border-brand-border overflow-hidden shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3 border-b border-brand-border">Title</th>
                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3 border-b border-brand-border">Category</th>
                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3 border-b border-brand-border">Author</th>
                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3 border-b border-brand-border">Date</th>
                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3 border-b border-brand-border">Status</th>
                        <th class="px-4 py-3 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3 border-b border-brand-border text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-sm">
                    <tr class="hover:bg-brand-bg/50 transition-colors">
                        <td class="px-4 py-4 border-b border-brand-bg2 align-middle font-bold text-brand-dark max-w-[200px] truncate" title="Preventing Malaria in the Rainy Season">Preventing Malaria in the Rainy Season</td>
                        <td class="px-4 py-4 border-b border-brand-bg2 align-middle">
                            <span class="bg-green-100 text-green-700 text-xs font-bold px-2.5 py-1 rounded-full">Malaria</span>
                        </td>
                        <td class="px-4 py-4 border-b border-brand-bg2 align-middle text-brand-mid">Dr. Sule Musa</td>
                        <td class="px-4 py-4 border-b border-brand-bg2 align-middle text-brand-mid">Oct 12, 2026</td>
                        <td class="px-4 py-4 border-b border-brand-bg2 align-middle">
                            <span class="bg-blue-100 text-blue-700 text-xs font-bold px-2.5 py-1 rounded-full">Published</span>
                        </td>
                        <td class="px-4 py-4 border-b border-brand-bg2 align-middle text-right space-x-2">
                            <button class="border border-brand-border text-brand-mid hover:bg-brand-bg3 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">Edit</button>
                            <button class="text-red-500 hover:text-red-600 px-2 py-1 transition-colors">🗑️</button>
                        </td>
                    </tr>

                    <tr class="hover:bg-brand-bg/50 transition-colors">
                        <td class="px-4 py-4 border-b border-brand-bg2 align-middle font-bold text-brand-dark max-w-[200px] truncate" title="Eating Right During Your Third Trimester">Eating Right During Your Third Trimester</td>
                        <td class="px-4 py-4 border-b border-brand-bg2 align-middle">
                            <span class="bg-blue-100 text-blue-700 text-xs font-bold px-2.5 py-1 rounded-full">Maternal</span>
                        </td>
                        <td class="px-4 py-4 border-b border-brand-bg2 align-middle text-brand-mid">Dr. Fatima Bello</td>
                        <td class="px-4 py-4 border-b border-brand-bg2 align-middle text-brand-mid">Oct 05, 2026</td>
                        <td class="px-4 py-4 border-b border-brand-bg2 align-middle">
                            <span class="bg-blue-100 text-blue-700 text-xs font-bold px-2.5 py-1 rounded-full">Published</span>
                        </td>
                        <td class="px-4 py-4 border-b border-brand-bg2 align-middle text-right space-x-2">
                            <button class="border border-brand-border text-brand-mid hover:bg-brand-bg3 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">Edit</button>
                            <button class="text-red-500 hover:text-red-600 px-2 py-1 transition-colors">🗑️</button>
                        </td>
                    </tr>

                    <tr class="hover:bg-brand-bg/50 transition-colors bg-orange-50/30">
                        <td class="px-4 py-4 border-b border-brand-bg2 align-middle font-bold text-brand-dark max-w-[200px] truncate" title="The Hidden Benefits of Bitter Leaf">The Hidden Benefits of Bitter Leaf</td>
                        <td class="px-4 py-4 border-b border-brand-bg2 align-middle">
                            <span class="bg-orange-100 text-orange-700 text-xs font-bold px-2.5 py-1 rounded-full">Nutrition</span>
                        </td>
                        <td class="px-4 py-4 border-b border-brand-bg2 align-middle text-brand-mid">Dr. Emeka Nwosu</td>
                        <td class="px-4 py-4 border-b border-brand-bg2 align-middle text-brand-mid">-</td>
                        <td class="px-4 py-4 border-b border-brand-bg2 align-middle">
                            <span class="bg-gray-100 text-gray-700 text-xs font-bold px-2.5 py-1 rounded-full">Draft</span>
                        </td>
                        <td class="px-4 py-4 border-b border-brand-bg2 align-middle text-right space-x-2">
                            <button class="bg-green-500 hover:bg-green-600 text-white px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">Publish</button>
                            <button class="border border-brand-border text-brand-mid hover:bg-brand-bg3 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors">Edit</button>
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
