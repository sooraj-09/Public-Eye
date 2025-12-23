<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\contact;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function create(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'message' => 'nullable|string',
            'email' => ['required', 'string', 'email', 'max:255', 'unique:contact'],
        ]);
    
        contact::create([
            'name' => $request->name,
            'message' => $request->message,
            'email' => $request->email,
        ]);
        return redirect()->route('contact');
    }
    
}
