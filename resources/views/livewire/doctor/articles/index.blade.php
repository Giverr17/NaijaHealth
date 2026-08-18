<div>
    @section('title', 'Manage Articles — NaijaHealth')

    @section('topbar')
        <x-topbar title="Health Library" breadcrumb="Doctor / My Articles" />
    @endsection

    <div class="px-6 py-8">
        <!-- Header & Stats -->
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
            <div>
                <h2 class="font-heading text-2xl font-bold text-brand-dark">My Articles</h2>
                <p class="text-sm text-brand-mid mt-1">Share your medical expertise with the NaijaHealth community.</p>
            </div>
            <a href="{{ route('doctor.articles.create') }}" class="bg-primary hover:bg-primary-light text-white px-5 py-2.5 rounded-lg text-sm font-semibold transition-colors shadow-sm flex items-center gap-2">
                <span>➕</span> Write New Article
            </a>
        </div>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-6" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        <!-- Articles Grid/List -->
        <div class="bg-white rounded-[14px] border border-brand-border overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr>
                            <th class="px-6 py-4 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border">Article Title</th>
                            <th class="px-6 py-4 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border">Category</th>
                            <th class="px-6 py-4 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border">Status</th>
                            <th class="px-6 py-4 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border">Published Date</th>
                            <th class="px-6 py-4 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        @forelse ($articles as $article)
                            <tr class="hover:bg-brand-bg/30 transition-colors">
                                <td class="px-6 py-5 border-b border-brand-bg2 align-middle">
                                    <div class="font-bold text-brand-dark leading-snug">{{ $article->title }}</div>
                                    <div class="text-xs text-brand-mid mt-1 truncate max-w-xs">{{ $article->excerpt }}</div>
                                </td>
                                <td class="px-6 py-5 border-b border-brand-bg2 align-middle">
                                    <span class="bg-brand-bg3 text-brand-dark text-[10px] font-bold px-2 py-0.5 rounded uppercase tracking-wider">
                                        {{ $article->category }}
                                    </span>
                                </td>
                                <td class="px-6 py-5 border-b border-brand-bg2 align-middle">
                                    <button wire:click="toggleStatus({{ $article->id }})" 
                                        class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider transition-colors {{ $article->status === \App\Enums\ArticleStatus::Published ? 'bg-green-100 text-green-700' : 'bg-orange-100 text-orange-700' }}">
                                        {{ $article->status->label() }}
                                    </button>
                                </td>
                                <td class="px-6 py-5 border-b border-brand-bg2 align-middle text-brand-mid">
                                    {{ $article->published_at ? $article->published_at->format('M d, Y') : '—' }}
                                </td>
                                <td class="px-6 py-5 border-b border-brand-bg2 align-middle text-right">
                                    <div class="flex justify-end gap-2">
                                        <a href="{{ route('doctor.articles.edit', $article->id) }}" class="p-2 text-brand-mid hover:text-primary transition-colors" title="Edit Article">
                                            ✏️
                                        </a>
                                        <button wire:click="delete({{ $article->id }})" 
                                            onclick="confirm('Are you sure you want to delete this article?') || event.stopImmediatePropagation()"
                                            class="p-2 text-brand-mid hover:text-red-500 transition-colors" title="Delete Article">
                                            🗑️
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-brand-mid">
                                    <div class="text-4xl mb-3 opacity-30">📑</div>
                                    <p class="font-semibold">No articles found.</p>
                                    <p class="text-xs mt-1">Start by writing your first article to share your knowledge.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($articles->hasPages())
                <div class="px-6 py-4 border-t border-brand-border bg-brand-bg/20">
                    {{ $articles->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
