<?php

namespace Modules\Contact\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use Modules\Contact\Models\ContactMessage;
use Modules\Contact\Http\Requests\ContactRequest;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    
    public function index()
    {
        return view('contact::frontend.index');
    }

    
    public function store(ContactRequest $request)
    {
        ContactMessage::create([
            'name' => $request->name,
            'email' => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
            'status' => 'new',
        ]);

        return redirect()->route('contact.index')
            ->with('success', 'Thank you for contacting us! We will get back to you soon.');
    }
}

