<?php

namespace Modules\Contact\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Modules\Contact\Models\ContactMessage;
use Illuminate\Http\Request;

class ContactMessageController extends Controller
{
    public function __construct()
    {
    }

    
    public function index(Request $request)
    {
        $query = ContactMessage::with('reader');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where(function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('subject', 'like', '%' . $request->search . '%')
                  ->orWhere('message', 'like', '%' . $request->search . '%');
            });
        }

        $messages = $query->orderBy('created_at', 'desc')->paginate(15);

        return view('contact::admin.index', compact('messages'));
    }

    
    public function show(ContactMessage $message)
    {
        if ($message->status === 'new') {
            $message->markAsRead();
        }

        return view('contact::admin.show', compact('message'));
    }

    
    public function markAsRead(ContactMessage $message)
    {
        $message->markAsRead();

        return redirect()->route('admin.contact.messages.show', $message)
            ->with('success', 'Message marked as read.');
    }

    
    public function updateStatus(Request $request, ContactMessage $message)
    {
        $request->validate([
            'status' => 'required|in:new,read,replied,archived',
        ]);

        $message->update(['status' => $request->status]);

        return redirect()->route('admin.contact.messages.show', $message)
            ->with('success', 'Message status updated.');
    }

    
    public function destroy(ContactMessage $message)
    {
        $message->delete();

        return redirect()->route('admin.contact.messages.index')
            ->with('success', 'Message deleted successfully.');
    }
}

