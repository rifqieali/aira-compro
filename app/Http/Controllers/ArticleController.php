<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Database\QueryException;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(): View
    {
        try {
            $articles = Article::published()->paginate(9)->withQueryString();
        } catch (QueryException $exception) {
            report($exception);
            $articles = null;
        }

        return view('berita.index', ['articles' => $articles]);
    }

    public function show(string $slug): View
    {
        $article = Article::published()->where('slug', $slug)->firstOrFail();

        return view('berita.show', ['article' => $article]);
    }
}
