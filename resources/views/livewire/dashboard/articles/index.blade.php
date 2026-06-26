<div>
    <div class="mb-8">
        <h1 class="font-heading text-3xl font-bold text-brand-dark mb-2">Health Library</h1>
        <p class="text-brand-mid">Read localized articles and tips from our community of verified Nigerian doctors.</p>
    </div>

    <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-6 gap-4">
        {{-- Category Filter Pills --}}
        <div class="flex gap-2 overflow-x-auto pb-2 w-full md:w-auto no-scrollbar">
            <button wire:click="setCategory('')"
                class="{{ $category === '' ? 'bg-primary text-white' : 'bg-brand-bg3 text-brand-mid hover:bg-brand-border' }} rounded-full px-4 py-1.5 text-sm font-semibold whitespace-nowrap transition-colors">
                All
            </button>
            @foreach($categories as $cat)
                <button wire:click="setCategory('{{ $cat }}')"
                    class="{{ $category === $cat ? 'bg-primary text-white' : 'bg-brand-bg3 text-brand-mid hover:bg-brand-border' }} rounded-full px-4 py-1.5 text-sm font-semibold whitespace-nowrap transition-colors">
                    {{ $cat }}
                </button>
            @endforeach
        </div>

        {{-- Search --}}
        <div class="w-full md:w-64 relative">
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search articles..."
                class="w-full pl-10 pr-4 py-2 border border-brand-border rounded-lg text-sm bg-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors">
            <div class="absolute left-3 top-2.5 text-brand-mid">🔍</div>
        </div>
    </div>

    {{-- Article Cards Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @forelse($articles as $article)
            <a href="{{ route('dashboard.articles.show', $article->slug) }}"
               class="bg-white rounded-card border border-brand-border overflow-hidden hover:shadow-lg transition-shadow group flex flex-col h-full">
                {{-- Category-colored header --}}
                @php
                    $colors = [
                        'Malaria' => 'from-green-100 to-green-200',
                        'Maternal' => 'from-blue-100 to-blue-200',
                        'Nutrition' => 'from-orange-100 to-orange-200',
                        'Diabetes' => 'from-purple-100 to-purple-200',
                        'Mental Health' => 'from-pink-100 to-pink-200',
                    ];
                    $gradient = $colors[$article->category] ?? 'from-gray-100 to-gray-200';
                    $emojis = [
                        'Malaria' => '🦟', 'Maternal' => '🤰', 'Nutrition' => '🍲',
                        'Diabetes' => '💉', 'Mental Health' => '🧠',
                    ];
                    $emoji = $emojis[$article->category] ?? '📄';
                @endphp
                @if($article->featured_image)
                    <div class="h-40 bg-gray-100 flex items-center justify-center overflow-hidden">
                        <img src="{{ Storage::url($article->featured_image) }}" class="w-full h-full object-cover">
                    </div>
                @else
                    <div class="h-40 bg-gradient-to-r {{ $gradient }} flex items-center justify-center text-5xl">
                        {{ $emoji }}
                    </div>
                @endif
                <div class="p-5 flex flex-col flex-1">
                    <div class="mb-2">
                        <span class="bg-primary/10 text-primary text-xs font-bold px-2.5 py-1 rounded-full">{{ $article->category }}</span>
                    </div>
                    <h3 class="font-heading text-lg font-bold text-brand-dark mb-2 group-hover:text-primary transition-colors">{{ $article->title }}</h3>
                    <p class="text-sm text-brand-mid mb-4 flex-1">{{ Str::limit($article->excerpt, 120) }}</p>
                    <div class="flex items-center justify-between mt-auto pt-4 border-t border-brand-border">
                        <div class="flex items-center gap-2">
                            <div class="w-6 h-6 rounded-full bg-brand-bg3 flex items-center justify-center text-xs font-bold text-primary">
                                {{ substr($article->user->name, 0, 2) }}
                            </div>
                            <span class="text-xs font-semibold text-brand-dark">{{ $article->user->name }}</span>
                        </div>
                        <span class="text-xs text-brand-mid">{{ $article->published_at?->format('M d, Y') }}</span>
                    </div>
                </div>
            </a>
        @empty
            <div class="col-span-full text-center py-16">
                <div class="text-5xl mb-4 opacity-30">📚</div>
                <p class="text-brand-mid font-semibold">No articles found.</p>
                <p class="text-sm text-brand-mid mt-1">Check back soon — our doctors are working on new content!</p>
            </div>
        @endforelse
    </div>

    {{-- Pagination --}}
    @if($articles->hasPages())
        <div class="mt-8">
            {{ $articles->links() }}
        </div>
    @endif
</div>
