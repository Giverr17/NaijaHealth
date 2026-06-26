@extends('layouts.public')
@section('title', 'Article – NaijaHealth')

@section('content')
    <div class="mb-6">
        <a href="{{ route('dashboard.articles.index') }}" class="text-brand-mid hover:text-primary text-sm font-semibold transition-colors flex items-center gap-2">
            <span>←</span> Back to Health Library
        </a>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Main Article Content (Left Col-span-2) -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-card border border-brand-border overflow-hidden shadow-sm">
                <!-- Cover Image -->
                <div class="h-48 md:h-64 bg-gradient-to-r from-green-100 to-green-200 flex items-center justify-center text-6xl">
                    🦟
                </div>
                
                <div class="p-6 md:p-8">
                    <div class="mb-4">
                        <span class="bg-green-100 text-green-700 text-xs font-bold px-3 py-1.5 rounded-full">Malaria</span>
                    </div>
                    
                    <h2 class="font-heading text-3xl font-bold text-brand-dark mb-6 leading-tight">Preventing Malaria in the Rainy Season</h2>
                    
                    <!-- Author Row -->
                    <div class="flex items-center gap-3 mb-8">
                        <div class="w-10 h-10 rounded-full bg-brand-bg3 flex items-center justify-center text-sm font-bold text-primary">DR</div>
                        <div>
                            <p class="text-sm font-bold text-brand-dark">Dr. Sule Musa</p>
                            <p class="text-xs text-brand-mid">Published on Oct 12, 2026</p>
                        </div>
                    </div>
                    
                    <hr class="border-brand-border mb-8">
                    
                    <!-- Article Body -->
                    <div class="prose prose-sm md:prose-base prose-brand max-w-none text-brand-dark">
                        <p class="mb-4">As the rainy season sets in across Nigeria, the stagnant water left behind becomes a perfect breeding ground for mosquitoes. This naturally leads to a spike in malaria cases, affecting families and communities.</p>
                        
                        <p class="mb-4">However, malaria is entirely preventable. The most effective method remains the consistent use of Insecticide-Treated Nets (ITNs) while sleeping. Make sure every member of your household, especially pregnant women and children under five, sleeps under a net every night.</p>
                        
                        <p class="mb-4">Additionally, keep your surroundings clean. Clear out any containers, old tires, or broken pots that can hold rainwater around your home. If you or your child develop a fever, do not assume it is just stress or the weather; seek medical advice and get tested for malaria immediately.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar (Right Col-span-1) -->
        <div class="lg:col-span-1 space-y-6">
            
            <!-- Language Card -->
            <div class="bg-white rounded-card border border-brand-border p-5 shadow-sm">
                <h3 class="font-heading text-lg font-bold text-brand-dark mb-4">Read in Your Language</h3>
                <div class="space-y-3">
                    <select class="w-full px-3.5 py-2.5 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors font-sans text-brand-dark">
                        <option value="en">English (Current)</option>
                        <option value="pcm">Pidgin</option>
                        <option value="yo">Yorùbá</option>
                        <option value="ha">Hausa</option>
                        <option value="ig">Igbo</option>
                    </select>
                    <button type="button" class="w-full bg-primary hover:bg-primary-light text-white px-4 py-2 rounded-lg text-sm font-semibold transition-colors">Translate Article</button>
                </div>
            </div>

            <!-- Related Articles Card -->
            <div class="bg-white rounded-card border border-brand-border p-5 shadow-sm">
                <h3 class="font-heading text-lg font-bold text-brand-dark mb-4">Related Articles</h3>
                <div class="space-y-4">
                    <a href="{{ route('dashboard.articles.show') }}" class="block group">
                        <h4 class="text-sm font-bold text-brand-dark group-hover:text-primary transition-colors">What to Do When Your Child Has a High Fever</h4>
                        <p class="text-xs text-brand-mid mt-1 flex items-center gap-1 group-hover:text-primary transition-colors">Read More <span class="text-[10px]">▶</span></p>
                    </a>
                    <hr class="border-brand-border">
                    <a href="{{ route('dashboard.articles.show') }}" class="block group">
                        <h4 class="text-sm font-bold text-brand-dark group-hover:text-primary transition-colors">Understanding Typhoid vs. Malaria Symptoms</h4>
                        <p class="text-xs text-brand-mid mt-1 flex items-center gap-1 group-hover:text-primary transition-colors">Read More <span class="text-[10px]">▶</span></p>
                    </a>
                    <hr class="border-brand-border">
                    <a href="{{ route('dashboard.articles.show') }}" class="block group">
                        <h4 class="text-sm font-bold text-brand-dark group-hover:text-primary transition-colors">Natural Mosquito Repellents You Can Find at Home</h4>
                        <p class="text-xs text-brand-mid mt-1 flex items-center gap-1 group-hover:text-primary transition-colors">Read More <span class="text-[10px]">▶</span></p>
                    </a>
                </div>
            </div>

        </div>
    </div>
@endsection
