@extends('layouts.admin')

@section('title', 'Message Details')
@section('page-title', 'Message Details')

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="card mb-4">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Message Details</h5>
                <div>
                    @if($message->status === 'new')
                    <form action="{{ route('admin.contact.messages.read', $message) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-sm btn-primary">
                            <i class="fas fa-check me-1"></i>Mark as Read
                        </button>
                    </form>
                    @endif
                </div>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <strong>From:</strong> {{ $message->name }} &lt;{{ $message->email }}&gt;
                </div>
                @if($message->subject)
                <div class="mb-3">
                    <strong>Subject:</strong> {{ $message->subject }}
                </div>
                @endif
                <div class="mb-3">
                    <strong>Message:</strong>
                    <div class="border rounded p-3 mt-2 bg-light">
                        {!! nl2br(e($message->message)) !!}
                    </div>
                </div>
                <div class="text-muted">
                    <small>
                        <i class="fas fa-clock me-1"></i>Received: {{ $message->created_at->format('M d, Y H:i') }}
                        @if($message->read_at)
                        <br><i class="fas fa-eye me-1"></i>Read: {{ $message->read_at->format('M d, Y H:i') }}
                        @if($message->reader)
                        by {{ $message->reader->name }}
                        @endif
                        @endif
                    </small>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card mb-4">
            <div class="card-body">
                <h5>Message Information</h5>
                <hr>
                <p><strong>Status:</strong> 
                    @if($message->status === 'new')
                    <span class="badge bg-warning">New</span>
                    @elseif($message->status === 'read')
                    <span class="badge bg-info">Read</span>
                    @elseif($message->status === 'replied')
                    <span class="badge bg-success">Replied</span>
                    @else
                    <span class="badge bg-secondary">Archived</span>
                    @endif
                </p>
                <p><strong>Name:</strong> {{ $message->name }}</p>
                <p><strong>Email:</strong> 
                    <a href="mailto:{{ $message->email }}">{{ $message->email }}</a>
                </p>
                @if($message->subject)
                <p><strong>Subject:</strong> {{ $message->subject }}</p>
                @endif
                <p><strong>Received:</strong> {{ $message->created_at->format('M d, Y H:i') }}</p>
                @if($message->read_at)
                <p><strong>Read:</strong> {{ $message->read_at->format('M d, Y H:i') }}</p>
                @if($message->reader)
                <p><strong>Read by:</strong> {{ $message->reader->name }}</p>
                @endif
                @endif
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-body">
                <h5>Update Status</h5>
                <form action="{{ route('admin.contact.messages.status', $message) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <select name="status" class="form-select">
                            <option value="new" {{ $message->status === 'new' ? 'selected' : '' }}>New</option>
                            <option value="read" {{ $message->status === 'read' ? 'selected' : '' }}>Read</option>
                            <option value="replied" {{ $message->status === 'replied' ? 'selected' : '' }}>Replied</option>
                            <option value="archived" {{ $message->status === 'archived' ? 'selected' : '' }}>Archived</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Update Status</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="mailto:{{ $message->email }}?subject=Re: {{ $message->subject ?? 'Your Message' }}" class="btn btn-outline-primary">
                        <i class="fas fa-reply me-2"></i>Reply via Email
                    </a>
                    <a href="{{ route('admin.contact.messages.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Back to List
                    </a>
                    <form action="{{ route('admin.contact.messages.destroy', $message) }}" method="POST" 
                          onsubmit="return confirm('Are you sure you want to delete this message?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger w-100">
                            <i class="fas fa-trash me-2"></i>Delete Message
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

