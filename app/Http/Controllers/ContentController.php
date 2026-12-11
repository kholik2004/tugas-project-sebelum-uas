<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use Illuminate\View\View;

class ContentController extends Controller
{
    public function profile(): View
    {
        return view('page.profile', ['companyProfile' => CompanyProfile::first()]);
    }

    public function articles(): View
    {
        $articles = Article::where('status', 'terbit')->latest('published_at')->paginate(9);
        return view('page.articles', compact('articles'));
    }

    public function article(Article $article): View
    {
        abort_unless($article->status === 'terbit', 404);
        return view('page.article', compact('article'));
    }

    public function gallery(): View
    {
        $items = Gallery::latest()->paginate(12);
        return view('page.gallery', compact('items'));
    }
}
