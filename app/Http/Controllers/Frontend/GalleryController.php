<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Gallery;
use App\Models\SchoolProfile;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    /**
     * Display the gallery page with all active gallery items
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $profile = SchoolProfile::first();
        
        $galleryItems = Gallery::where('is_active', true)
            ->orderBy('is_featured', 'desc')
            ->orderBy('sort_order')
            ->orderBy('created_at', 'desc')
            ->get();
            
        return view('frontend.gallery.index', compact('profile', 'galleryItems'));
    }
}
