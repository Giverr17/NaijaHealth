<div>
    {{-- Back link --}}
    <div class="mb-6">
        <a href="{{ route('dashboard.articles.index') }}" class="text-sm font-semibold text-primary hover:text-primary-light transition-colors flex items-center gap-1">
            ← Back to Health Library
        </a>
    </div>

    <article class="bg-white rounded-card border border-brand-border shadow-sm overflow-hidden">
        {{-- Category Header --}}
        @php
            $colors = [
                'Malaria' => 'from-green-100 to-green-200',
                'Maternal' => 'from-blue-100 to-blue-200',
                'Nutrition' => 'from-orange-100 to-orange-200',
                'Diabetes' => 'from-purple-100 to-purple-200',
                'Mental Health' => 'from-pink-100 to-pink-200',
            ];
            $gradient = $colors[$article->category] ?? 'from-gray-100 to-gray-200';
        @endphp
        <div class="h-32 bg-gradient-to-r {{ $gradient }} flex items-center justify-center">
            <span class="bg-white/80 backdrop-blur-sm text-primary text-xs font-bold px-4 py-1.5 rounded-full uppercase tracking-wider">{{ $article->category }}</span>
        </div>

        <div class="p-6 md:p-10 max-w-3xl mx-auto">
            {{-- Title --}}
            <h1 class="font-heading text-3xl md:text-4xl font-bold text-brand-dark mb-4 leading-tight">{{ $article->title }}</h1>

            {{-- Author & Date --}}
            <div class="flex items-center gap-4 mb-8 pb-6 border-b border-brand-border">
                <div class="w-10 h-10 rounded-full bg-brand-bg3 flex items-center justify-center text-sm font-bold text-primary">
                    {{ substr($article->user->name, 0, 2) }}
                </div>
                <div>
                    <div class="font-bold text-brand-dark">{{ $article->user->name }}</div>
                    <div class="text-xs text-brand-mid">Published {{ $article->published_at?->format('F j, Y') }}</div>
                </div>
            </div>

            {{-- Featured Image --}}
            @if($article->featured_image)
                <div class="mb-8">
                    <img src="{{ Storage::url($article->featured_image) }}" alt="{{ $article->title }}" class="w-full h-auto max-h-[400px] object-cover rounded-xl shadow-sm">
                </div>
            @endif

            {{-- Excerpt --}}
            @if($article->excerpt)
                <div class="bg-brand-bg2 border-l-4 border-primary rounded-r-lg p-4 mb-8 text-brand-mid italic text-sm">
                    {{ $article->excerpt }}
                </div>
            @endif

            {{-- Content --}}
            <div class="prose prose-sm md:prose max-w-none text-brand-dark leading-relaxed space-y-4">
                {!! nl2br(e($article->content)) !!}
            </div>
        </div>
    </article>
</div>
