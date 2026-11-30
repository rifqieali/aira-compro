<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\IspPackageSetting;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('pages.home', [
            'articles' => Article::published()->take(3)->get(),
            'settings' => IspPackageSetting::current(),
        ]);
    }
}
