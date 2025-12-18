<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $orders = auth()->check() 
            ? auth()->user()->orders()->with('service')->latest()->get()
            : collect();
            
        return view('user.contact', compact('orders'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'nullable|string|max:255',
            'message' => 'required|string'
        ]);

        $validated['user_id'] = auth()->id(); // Will be null if not logged in
        $validated['is_read'] = false;
        
        Message::create($validated);

        return redirect()->back()->with('success', 'Thank you! Your message has been sent successfully. We will get back to you soon.');
    }
}
