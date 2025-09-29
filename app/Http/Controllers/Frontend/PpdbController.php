<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\PpdbSetting;
use Illuminate\Http\Request;

class PpdbController extends Controller
{
    public function index()
    {
        $settings = PpdbSetting::first();

        return view('frontend.ppdb.index', compact('settings'));
    }
}
