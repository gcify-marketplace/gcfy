<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SupportController extends Controller
{
    public function helpCenter()
    {
        return view('support.help-center');
    }

    public function customerSupport()
    {
        return view('support.customer-support');
    }

    public function contact()
    {
        return view('support.contact');
    }

    public function send(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'subject' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
            'role' => ['nullable', 'string', 'max:100'],
        ]);

        return redirect()->back()->with('success', 'Your message has been sent. We will get back to you soon.');
    }
}
