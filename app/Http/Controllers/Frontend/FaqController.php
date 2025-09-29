<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\FaqCategory;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index()
    {
        $categories = FaqCategory::with(['faqs' => function ($query) {
            $query->where('is_active', true)->orderBy('sort_order');
        }])->whereHas('faqs', function ($query) {
            $query->where('is_active', true);
        })->orderBy('name')->get();

        return view('frontend.faq.index', compact('categories'));
    }
}
