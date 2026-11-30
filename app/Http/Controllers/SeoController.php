<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function robots(): Response
    {
        return response("User-agent: *\nDisallow: /admin\n\nSitemap: ".url('/sitemap.xml')."\n", 200, ['Content-Type' => 'text/plain']);
    }

    public function sitemap(): Response
    {
        $pages = array_map(url(...), ['/', '/tentang', '/layanan', '/kerja-sama-isp', '/pengajuan', '/berita']);

        return response()
            ->view('sitemap', ['pages' => $pages, 'articles' => Article::published()->get(['slug', 'updated_at'])])
            ->header('Content-Type', 'application/xml');
    }
}
