<?php

namespace App\Livewire\Doctor\Articles;

use App\Enums\ArticleStatus;
use App\Models\Article;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class Index extends Component
{
    use WithPagination;

    public function delete($id)
    {
        $article = Article::where('user_id', Auth::id())->findOrFail($id);
        $article->delete();
        
        session()->flash('success', 'Article deleted successfully.');
    }

    public function toggleStatus($id)
    {
        $article = Article::where('user_id', Auth::id())->findOrFail($id);
        $newStatus = $article->status === ArticleStatus::Published ? ArticleStatus::Draft : ArticleStatus::Published;

        $article->update([
            'status' => $newStatus,
            'published_at' => $newStatus === ArticleStatus::Published ? now() : $article->published_at
        ]);

        session()->flash('success', 'Article status updated.');
    }

    public function render()
    {
        $articles = Article::where('user_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('livewire.doctor.articles.index', [
            'articles' => $articles
        ]);
    }
}
