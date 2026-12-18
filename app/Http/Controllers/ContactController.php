<?php

namespace App\Http\Controllers;
use App\Models\Contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function create()
    {
        return view('contact');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|max:100',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|max:20',
            'message' => 'required|max:2000',
        ]);

        Contact::create($data);

        return redirect()->route('contact')->with('success', 'Thank you! We will contact you soon.');
    }
}
