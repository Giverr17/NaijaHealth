<div>
    @section('title', 'Global Article Management — NaijaHealth')

    @section('topbar')
        <x-topbar title="System Administration" breadcrumb="Admin / Article Management" />
    @endsection

    <div class="px-6 py-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4 mb-8">
            <div>
                <h2 class="font-heading text-2xl font-bold text-brand-dark">Global Health Library</h2>
                <p class="text-sm text-brand-mid mt-1">Review, edit, or remove articles from all contributors.</p>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white p-4 rounded-[14px] border border-brand-border mb-6 flex flex-col md:flex-row gap-4 items-center shadow-sm">
            <div class="flex-1 w-full relative">
                <span class="absolute left-3 top-1/2 -translate-y-1/2 opacity-40">🔍</span>
                <input wire:model.live.debounce.300ms="search" type="text" placeholder="Search by title or author..." class="w-full pl-10 pr-4 py-2 border border-brand-border rounded-lg text-sm bg-brand-bg/50 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
            </div>
            <select wire:model.live="filterStatus" class="w-full md:w-48 px-4 py-2 border border-brand-border rounded-lg text-sm bg-brand-bg/50 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all">
                <option value="">All Statuses</option>
                @foreach(\App\Enums\ArticleStatus::options() as $opt)
                    <option value="{{ $opt['value'] }}">{{ $opt['label'] }}</option>
                @endforeach
            </select>
        </div>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg relative mb-6" role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif

        <div class="bg-white rounded-[14px] border border-brand-border overflow-hidden shadow-sm">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr>
                            <th class="px-6 py-4 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border">Article Title</th>
                            <th class="px-6 py-4 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border">Author</th>
                            <th class="px-6 py-4 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border">Category</th>
                            <th class="px-6 py-4 text-[11px] font-bold uppercase tracking-wide text-brand-mid bg-brand-bg3/50 border-b border-brand-border">Status</th>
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
                                    <div class="flex items-center gap-2">
                                        <div class="w-7 h-7 rounded-full bg-brand-bg3 text-[10px] font-bold flex items-center justify-center text-primary">
                                            {{ substr($article->user->name, 0, 1) }}
                                        </div>
                                        <div class="text-brand-dark font-medium">{{ $article->user->name }}</div>
                                    </div>
                                </td>
                                <td class="px-6 py-5 border-b border-brand-bg2 align-middle">
                                    <span class="bg-brand-bg3 text-brand-dark text-[10px] font-bold px-2 py-0.5 rounded uppercase tracking-wider">
                                        {{ $article->category }}
                                    </span>
                                </td>
                                <td class="px-6 py-5 border-b border-brand-bg2 align-middle">
                                    <span class="px-2.5 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $article->status === \App\Enums\ArticleStatus::Published ? 'bg-green-100 text-green-700' : 'bg-orange-100 text-orange-700' }}">
                                        {{ $article->status->label() }}
                                    </span>
                                </td>
                                <td class="px-6 py-5 border-b border-brand-bg2 align-middle text-right">
                                    <div class="flex justify-end gap-2">
                                        <!-- Admins can use the doctor editor but we might want a special admin editor later -->
                                        <a href="{{ route('doctor.articles.edit', $article->id) }}" class="p-2 text-brand-mid hover:text-primary transition-colors" title="Edit Article">
                                            ✏️
                                        </a>
                                        <button wire:click="delete({{ $article->id }})" 
                                            onclick="confirm('Are you sure you want to PERMANENTLY delete this article?') || event.stopImmediatePropagation()"
                                            class="p-2 text-brand-mid hover:text-red-500 transition-colors" title="Delete Article">
                                            🗑️
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-brand-mid">
                                    No articles found matching your criteria.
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
