<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\HomepageSetting;
use App\Models\News;

class HomeController extends Controller
{
    public function index()
    {
        $settings = HomepageSetting::first();
        $latestNews = News::hasPublishDate()
            ->latest('published_at')
            ->take(3)
            ->get();

        return view('frontend.index', compact('settings', 'latestNews'));
    }
}
