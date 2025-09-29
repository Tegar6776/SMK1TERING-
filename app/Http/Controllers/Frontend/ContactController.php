<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\SchoolProfile;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $profile = SchoolProfile::first();
        return view('frontend.contact.index', compact('profile'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:20',
            'message' => 'required|string',
        ]);

        try {
            ContactMessage::create($validatedData);
            toastr()->success('Pesan Anda telah berhasil terkirim. Terima kasih!');
            return redirect()->back();
        } catch (\Throwable $th) {
            toastr()->error('Terjadi kesalahan saat mengirim pesan. Silakan coba lagi.');
            return redirect()->back();
        }
    }
}
