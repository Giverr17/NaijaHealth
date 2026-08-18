<?php

namespace App\Models;

use App\Enums\ArticleStatus;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['user_id', 'title', 'slug', 'category', 'excerpt', 'content', 'featured_image', 'status', 'published_at'])]
class Article extends Model
{
    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'status' => ArticleStatus::class,
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
