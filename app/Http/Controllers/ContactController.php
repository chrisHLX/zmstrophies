<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        return view('contact');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'message' => 'nullable|string|max:5000',
        ]);

        // TODO: configure mail driver and send email
        // Mail::to('info@zmstrophies.com.au')->send(new ContactMail($validated));

        return back()->with('success', 'Thanks for your message! We\'ll be in touch soon.');
    }
}
