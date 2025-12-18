<?php

namespace Modules\Contact\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Modules\Contact\Models\ContactMessage;
use Modules\Contact\Http\Requests\ContactRequest;
use Illuminate\Http\Request;

class ContactMessageApiController extends Controller
{
    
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

        $messages = $query->orderBy('created_at', 'desc')
            ->paginate($request->get('per_page', 15));

        return response()->json([
            'success' => true,
            'data' => $messages->items(),
            'pagination' => [
                'current_page' => $messages->currentPage(),
                'last_page' => $messages->lastPage(),
                'per_page' => $messages->perPage(),
                'total' => $messages->total(),
            ],
        ]);
    }

    
    public function store(ContactRequest $request)
    {
        $message = ContactMessage::create([
            'name' => $request->name,
            'email' => $request->email,
            'subject' => $request->subject,
            'message' => $request->message,
            'status' => 'new',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Thank you for contacting us! We will get back to you soon.',
            'data' => $message,
        ], 201);
    }

    
    public function show(ContactMessage $message)
    {
        if ($message->status === 'new') {
            $message->markAsRead();
        }

        $message->load('reader');

        return response()->json([
            'success' => true,
            'data' => $message,
        ]);
    }

    
    public function updateStatus(Request $request, ContactMessage $message)
    {
        $request->validate([
            'status' => 'required|in:new,read,replied,archived',
        ]);

        $message->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => 'Message status updated.',
            'data' => $message,
        ]);
    }

    
    public function markAsRead(ContactMessage $message)
    {
        $message->markAsRead();

        return response()->json([
            'success' => true,
            'message' => 'Message marked as read.',
            'data' => $message,
        ]);
    }

    
    public function destroy(ContactMessage $message)
    {
        $message->delete();

        return response()->json([
            'success' => true,
            'message' => 'Message deleted successfully.',
        ]);
    }
}

