@extends('layouts.public')
@section('title', 'Health Library – NaijaHealth')

@section('content')
    <div class="mb-8">
        <h1 class="font-heading text-3xl font-bold text-brand-dark mb-2">Health Library</h1>
        <p class="text-brand-mid">Read localized articles and tips from our community of verified Nigerian doctors.</p>
    </div>

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        <div class="flex gap-2 overflow-x-auto pb-2 w-full md:w-auto no-scrollbar">
            <button class="bg-primary text-white rounded-full px-4 py-1.5 text-sm font-semibold whitespace-nowrap">All</button>
            <button class="bg-brand-bg3 text-brand-mid hover:bg-brand-border rounded-full px-4 py-1.5 text-sm font-semibold whitespace-nowrap transition-colors">Malaria</button>
            <button class="bg-brand-bg3 text-brand-mid hover:bg-brand-border rounded-full px-4 py-1.5 text-sm font-semibold whitespace-nowrap transition-colors">Maternal</button>
            <button class="bg-brand-bg3 text-brand-mid hover:bg-brand-border rounded-full px-4 py-1.5 text-sm font-semibold whitespace-nowrap transition-colors">Nutrition</button>
            <button class="bg-brand-bg3 text-brand-mid hover:bg-brand-border rounded-full px-4 py-1.5 text-sm font-semibold whitespace-nowrap transition-colors">Diabetes</button>
            <button class="bg-brand-bg3 text-brand-mid hover:bg-brand-border rounded-full px-4 py-1.5 text-sm font-semibold whitespace-nowrap transition-colors">Mental Health</button>
        </div>
        <div class="w-full md:w-64 relative">
            <input type="text" placeholder="Search articles..." class="w-full pl-10 pr-4 py-2 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20">
            <div class="absolute left-3 top-2.5 text-brand-mid">🔍</div>
        </div>
    </div>

    <!-- Article Cards Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        
        <!-- Card 1 -->
        <a href="{{ route('dashboard.articles.show') }}" class="bg-white rounded-card border border-brand-border overflow-hidden hover:shadow-lg transition-shadow group flex flex-col h-full">
            <div class="h-28 bg-gradient-to-r from-green-100 to-green-200 flex items-center justify-center text-5xl relative">
                🦟
            </div>
            <div class="p-5 flex flex-col flex-1">
                <div class="mb-2"><span class="bg-green-100 text-green-700 text-xs font-bold px-2.5 py-1 rounded-full">Malaria</span></div>
                <h3 class="font-heading text-lg font-bold text-brand-dark mb-2 group-hover:text-primary transition-colors">Preventing Malaria in the Rainy Season</h3>
                <p class="text-sm text-brand-mid mb-4 flex-1">Discover essential tips to keep your family safe from mosquito bites and malaria as the heavy rains begin across Nigeria.</p>
                <div class="flex items-center justify-between mt-auto pt-4 border-t border-brand-border">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 rounded-full bg-brand-bg3 flex items-center justify-center text-xs font-bold text-primary">DR</div>
                        <span class="text-xs font-semibold text-brand-dark">Dr. Sule Musa</span>
                    </div>
                    <span class="text-xs text-brand-mid">Oct 12, 2026</span>
                </div>
            </div>
        </a>

        <!-- Card 2 -->
        <a href="{{ route('dashboard.articles.show') }}" class="bg-white rounded-card border border-brand-border overflow-hidden hover:shadow-lg transition-shadow group flex flex-col h-full">
            <div class="h-28 bg-gradient-to-r from-blue-100 to-blue-200 flex items-center justify-center text-5xl relative">
                🤰
            </div>
            <div class="p-5 flex flex-col flex-1">
                <div class="mb-2"><span class="bg-blue-100 text-blue-700 text-xs font-bold px-2.5 py-1 rounded-full">Maternal</span></div>
                <h3 class="font-heading text-lg font-bold text-brand-dark mb-2 group-hover:text-primary transition-colors">Eating Right During Your Third Trimester</h3>
                <p class="text-sm text-brand-mid mb-4 flex-1">A guide to local Nigerian foods that provide the necessary nutrients for you and your baby in the final weeks.</p>
                <div class="flex items-center justify-between mt-auto pt-4 border-t border-brand-border">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 rounded-full bg-brand-bg3 flex items-center justify-center text-xs font-bold text-primary">FB</div>
                        <span class="text-xs font-semibold text-brand-dark">Dr. Fatima Bello</span>
                    </div>
                    <span class="text-xs text-brand-mid">Oct 05, 2026</span>
                </div>
            </div>
        </a>

        <!-- Card 3 -->
        <a href="{{ route('dashboard.articles.show') }}" class="bg-white rounded-card border border-brand-border overflow-hidden hover:shadow-lg transition-shadow group flex flex-col h-full">
            <div class="h-28 bg-gradient-to-r from-orange-100 to-orange-200 flex items-center justify-center text-5xl relative">
                🍲
            </div>
            <div class="p-5 flex flex-col flex-1">
                <div class="mb-2"><span class="bg-orange-100 text-orange-700 text-xs font-bold px-2.5 py-1 rounded-full">Nutrition</span></div>
                <h3 class="font-heading text-lg font-bold text-brand-dark mb-2 group-hover:text-primary transition-colors">The Hidden Benefits of Bitter Leaf</h3>
                <p class="text-sm text-brand-mid mb-4 flex-1">Learn how traditional bitter leaf soup can aid digestion and lower blood sugar naturally.</p>
                <div class="flex items-center justify-between mt-auto pt-4 border-t border-brand-border">
                    <div class="flex items-center gap-2">
                        <div class="w-6 h-6 rounded-full bg-brand-bg3 flex items-center justify-center text-xs font-bold text-primary">EN</div>
                        <span class="text-xs font-semibold text-brand-dark">Dr. Emeka Nwosu</span>
                    </div>
                    <span class="text-xs text-brand-mid">Sep 28, 2026</span>
                </div>
            </div>
        </a>

    </div>
@endsection
