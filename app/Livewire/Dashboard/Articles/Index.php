<?php

namespace App\Livewire\Dashboard\Articles;

use App\Enums\ArticleStatus;
use App\Models\Article;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;

#[Layout('layouts.public')]
#[Title('Health Library – NaijaHealth')]
class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $category = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingCategory()
    {
        $this->resetPage();
    }

    public function setCategory($cat)
    {
        $this->category = $this->category === $cat ? '' : $cat;
        $this->resetPage();
    }

    public function render()
    {
        $articles = Article::where('status', ArticleStatus::Published)
            ->with('user')
            ->when($this->search, function ($query) {
                $query->where('title', 'like', '%' . $this->search . '%')
                      ->orWhere('excerpt', 'like', '%' . $this->search . '%');
            })
            ->when($this->category, function ($query) {
                $query->where('category', $this->category);
            })
            ->latest('published_at')
            ->paginate(9);

        $categories = Article::where('status', ArticleStatus::Published)
            ->select('category')
            ->distinct()
            ->pluck('category')
            ->filter()
            ->values();

        return view('livewire.dashboard.articles.index', [
            'articles' => $articles,
            'categories' => $categories,
        ]);
    }
}
