<?php

use App\Enums\ArticleStatus;
use App\Filament\Resources\Articles\Pages\CreateArticle;
use App\Filament\Resources\Articles\Pages\EditArticle;
use App\Filament\Resources\Articles\Pages\ListArticles;
use App\Models\Article;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

beforeEach(function () {
    $this->actingAs(User::factory()->admin()->create());
});

function validArticleData(array $overrides = []): array
{
    return array_merge([
        'title' => 'Berita Baru',
        'slug' => 'berita-baru',
        'excerpt' => 'Ringkasan berita.',
        'content_markdown' => 'Isi berita.',
        'status' => ArticleStatus::Draft->value,
    ], $overrides);
}

it('lists articles and filters them by status', function () {
    $published = Article::factory()->create();
    $draft = Article::factory()->draft()->create();

    Livewire::test(ListArticles::class)
        ->assertCanSeeTableRecords([$published, $draft])
        ->filterTable('status', ArticleStatus::Draft->value)
        ->assertCanSeeTableRecords([$draft])
        ->assertCanNotSeeTableRecords([$published]);
});

it('shows an Indonesian empty state when there are no articles', function () {
    Livewire::test(ListArticles::class)->assertSee('Belum ada berita');
});

it('creates a draft article without a publish date', function () {
    Livewire::test(CreateArticle::class)
        ->fillForm(validArticleData())
        ->call('create')
        ->assertHasNoFormErrors();

    $article = Article::where('slug', 'berita-baru')->firstOrFail();
    expect($article->status)->toBe(ArticleStatus::Draft)
        ->and($article->published_at)->toBeNull();
});

it('fills the publish date automatically when an article is published without one', function () {
    $this->freezeTime();

    Livewire::test(CreateArticle::class)
        ->fillForm(validArticleData(['status' => ArticleStatus::Published->value]))
        ->call('create')
        ->assertHasNoFormErrors();

    expect(Article::where('slug', 'berita-baru')->firstOrFail()->published_at->toDateTimeString())->toBe(now()->toDateTimeString());
});

it('rejects a slug that another article already uses', function () {
    Article::factory()->create(['slug' => 'berita-baru']);

    Livewire::test(CreateArticle::class)
        ->fillForm(validArticleData())
        ->call('create')
        ->assertHasFormErrors(['slug' => 'unique']);
});

it('rejects an empty form with required errors on every required field', function () {
    Livewire::test(CreateArticle::class)
        ->fillForm(['title' => null, 'slug' => null, 'excerpt' => null, 'content_markdown' => null])
        ->call('create')
        ->assertHasFormErrors(['title' => 'required', 'slug' => 'required', 'excerpt' => 'required', 'content_markdown' => 'required']);
});

it('rejects a cover image that is not jpg, png or webp', function () {
    Storage::fake('public');

    Livewire::test(CreateArticle::class)
        ->fillForm(validArticleData(['cover_image_path' => UploadedFile::fake()->create('sampul.pdf', 10, 'application/pdf')]))
        ->call('create')
        ->assertHasFormErrors(['cover_image_path']);
});

it('rejects a cover image larger than 2 MB', function () {
    Storage::fake('public');

    Livewire::test(CreateArticle::class)
        ->fillForm(validArticleData(['cover_image_path' => UploadedFile::fake()->create('sampul.jpg', 2049, 'image/jpeg')]))
        ->call('create')
        ->assertHasFormErrors(['cover_image_path']);
});

it('updates an article and keeps its own slug valid', function () {
    $article = Article::factory()->draft()->create(['slug' => 'lama']);

    Livewire::test(EditArticle::class, ['record' => $article->getKey()])
        ->fillForm(['title' => 'Judul Diubah', 'status' => ArticleStatus::Published->value])
        ->call('save')
        ->assertHasNoFormErrors();

    expect($article->refresh())
        ->title->toBe('Judul Diubah')
        ->slug->toBe('lama')
        ->status->toBe(ArticleStatus::Published)
        ->published_at->not->toBeNull();
});

it('deletes an article after confirmation', function () {
    $article = Article::factory()->create();

    Livewire::test(EditArticle::class, ['record' => $article->getKey()])
        ->callAction(DeleteAction::class);

    $this->assertModelMissing($article);
});
