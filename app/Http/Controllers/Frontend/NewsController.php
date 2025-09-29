<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::hasPublishDate()
            ->latest('published_at')
            ->paginate(9);

        return view('frontend.news.index', compact('news'));
    }

    public function show($slug)
    {
        $news = News::where('slug', $slug)
            ->hasPublishDate()
            ->firstOrFail();

        return view('frontend.news.show', compact('news'));
    }
}
