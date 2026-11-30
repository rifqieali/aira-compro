<?php

namespace App\Models;

use App\Enums\ArticleStatus;
use Database\Factories\ArticleFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

#[Fillable(['slug', 'title', 'excerpt', 'content_markdown', 'cover_image_path', 'status', 'published_at'])]
class Article extends Model
{
    /** @use HasFactory<ArticleFactory> */
    use HasFactory;

    protected static function booted(): void
    {
        static::saving(function (Article $article) {
            if ($article->status === ArticleStatus::Published && $article->published_at === null) {
                $article->published_at = now();
            }
        });
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => ArticleStatus::class,
            'published_at' => 'datetime',
        ];
    }

    /**
     * Seeded covers live in public/images; admin uploads live on the public disk.
     */
    public function coverUrl(): ?string
    {
        return match (true) {
            $this->cover_image_path === null => null,
            str_starts_with($this->cover_image_path, 'images/') => asset($this->cover_image_path),
            default => Storage::disk('public')->url($this->cover_image_path),
        };
    }

    public function publishedDateLabel(): string
    {
        return $this->published_at->translatedFormat('j F Y');
    }

    public function contentHtml(): string
    {
        return Str::markdown($this->content_markdown, ['html_input' => 'strip', 'allow_unsafe_links' => false]);
    }

    /**
     * @param  Builder<Article>  $query
     */
    #[Scope]
    protected function published(Builder $query): void
    {
        $query->where('status', ArticleStatus::Published)
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at');
    }
}
