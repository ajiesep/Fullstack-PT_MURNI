@extends('layouts.admin')

@section('title', 'Contact Messages')
@section('page-title', 'Contact Messages')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Contact Messages</h2>
</div>

<!-- Filters -->
<div class="card mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3">
            <div class="col-md-3">
                <label class="form-label">Status</label>
                <select name="status" class="form-select">
                    <option value="">All Status</option>
                    <option value="new" {{ request('status') === 'new' ? 'selected' : '' }}>New</option>
                    <option value="read" {{ request('status') === 'read' ? 'selected' : '' }}>Read</option>
                    <option value="replied" {{ request('status') === 'replied' ? 'selected' : '' }}>Replied</option>
                    <option value="archived" {{ request('status') === 'archived' ? 'selected' : '' }}>Archived</option>
                </select>
            </div>
            <div class="col-md-7">
                <label class="form-label">Search</label>
                <input type="text" name="search" class="form-control" placeholder="Search by name, email, subject, or message..." value="{{ request('search') }}">
            </div>
            <div class="col-md-2">
                <label class="form-label">&nbsp;</label>
                <div class="d-grid">
                    <button type="submit" class="btn btn-outline-primary">Filter</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Messages Table -->
<div class="card">
    <div class="card-body">
        @if($messages->count() > 0)
        <div class="table-responsive">
            <table class="table table-hover">
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Subject</th>
                        <th>Status</th>
                        <th>Received</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($messages as $message)
                    <tr class="{{ $message->status === 'new' ? 'table-warning' : '' }}">
                        <td>
                            <strong>{{ $message->name }}</strong>
                        </td>
                        <td>{{ $message->email }}</td>
                        <td>
                            @if($message->subject)
                            {{ Str::limit($message->subject, 50) }}
                            @else
                            <span class="text-muted">No subject</span>
                            @endif
                        </td>
                        <td>
                            @if($message->status === 'new')
                            <span class="badge bg-warning">New</span>
                            @elseif($message->status === 'read')
                            <span class="badge bg-info">Read</span>
                            @elseif($message->status === 'replied')
                            <span class="badge bg-success">Replied</span>
                            @else
                            <span class="badge bg-secondary">Archived</span>
                            @endif
                        </td>
                        <td>
                            {{ $message->created_at->format('M d, Y H:i') }}
                        </td>
                        <td>
                            <div class="btn-group" role="group">
                                <a href="{{ route('admin.contact.messages.show', $message) }}" class="btn btn-sm btn-outline-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <form action="{{ route('admin.contact.messages.destroy', $message) }}" method="POST" class="d-inline" 
                                      onsubmit="return confirm('Are you sure you want to delete this message?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        
        {{ $messages->links() }}
        @else
        <div class="text-center py-4">
            <i class="fas fa-envelope fa-3x text-muted mb-3"></i>
            <h5>No messages found</h5>
            <p class="text-muted">No contact messages have been received yet.</p>
        </div>
        @endif
    </div>
</div>
@endsection

