<?php

namespace App\Livewire\Dashboard\Articles;

use App\Enums\ArticleStatus;
use App\Models\Article;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.public')]
class Show extends Component
{
    public Article $article;

    public function mount(Article $article)
    {
        // Only allow viewing published articles
        if ($article->status !== ArticleStatus::Published) {
            abort(404);
        }

        $this->article = $article;
    }

    public function render()
    {
        return view('livewire.dashboard.articles.show')
            ->title($this->article->title . ' – NaijaHealth');
    }
}
