<?php

namespace App\Livewire\Doctor\Articles;

use App\Enums\ArticleStatus;
use App\Models\Article;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class Editor extends Component
{
    use WithFileUploads;

    public ?Article $article = null;
    public $isEdit = false;

    // Form fields
    public $title = '';
    public $category = '';
    public $excerpt = '';
    public $content = '';
    public $featured_image; // existing image path
    public $newImage; // new uploaded file
    public $status = 'draft';

    public function mount(Article $article = null)
    {
        if ($article && $article->exists) {
            if ($article->user_id !== Auth::id()) {
                abort(403);
            }
            $this->article = $article;
            $this->isEdit = true;
            $this->title = $article->title;
            $this->category = $article->category;
            $this->excerpt = $article->excerpt;
            $this->content = $article->content;
            $this->featured_image = $article->featured_image;
            $this->status = $article->status->value;
        }
    }

    public function save()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string',
            'excerpt' => 'required|string|max:500',
            'content' => 'required|string',
            'newImage' => 'nullable|image|max:2048', // 2MB max
            'status' => 'required|in:draft,published',
        ]);

        $imagePath = $this->featured_image;
        if ($this->newImage) {
            $imagePath = $this->newImage->store('articles', 'public');
        }

        $data = [
            'user_id' => Auth::id(),
            'title' => $this->title,
            'slug' => $this->isEdit ? $this->article->slug : $this->generateUniqueSlug($this->title),
            'category' => $this->category,
            'excerpt' => $this->excerpt,
            'content' => $this->content,
            'featured_image' => $imagePath,
            'status' => $this->status,
            'published_at' => $this->status === ArticleStatus::Published->value ? ($this->article?->published_at ?? now()) : null,
        ];

        if ($this->isEdit) {
            $this->article->update($data);
            session()->flash('success', 'Article updated successfully.');
        } else {
            Article::create($data);
            session()->flash('success', 'Article created successfully.');
        }

        return redirect()->route('doctor.articles.index');
    }

    protected function generateUniqueSlug($title)
    {
        $slug = Str::slug($title);
        $count = Article::where('slug', 'like', "$slug%")->count();
        return $count ? "{$slug}-{$count}" : $slug;
    }

    public function render()
    {
        return view('livewire.doctor.articles.editor');
    }
}
