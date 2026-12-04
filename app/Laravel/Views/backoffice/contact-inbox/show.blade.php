```blade
@extends('backoffice._layouts.main')

@section('contents')

<div class="container-fluid p-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Contact Message</h1>
            <p class="text-muted mb-0">View the details of this submission.</p>
        </div>

        <a href="{{ route('backoffice.contact-inbox.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-1"></i> Back to Inbox
        </a>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">{{ $message->subject }}</h5>

            @if($message->is_read)
                <span class="badge bg-secondary">Read</span>
            @else
                <span class="badge bg-primary">Unread</span>
            @endif
        </div>

        <div class="card-body">
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <small class="text-muted d-block">Sender</small>
                    <strong>{{ $message->name }}</strong>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block">Email Address</small>
                    <a href="mailto:{{ $message->email }}">{{ $message->email }}</a>
                </div>

                <div class="col-md-6">
                    <small class="text-muted d-block">Date Received</small>
                    <strong>{{ $message->created_at->format('F d, Y h:i A') }}</strong>
                </div>
            </div>

            <hr>

            <h6 class="mb-3">Message</h6>

            <div class="bg-light rounded p-4" style="white-space: pre-wrap;">{{ $message->message }}</div>

            <div class="d-flex flex-wrap gap-2 mt-4">
                <form method="POST" action="{{ route('backoffice.contact-inbox.toggle-read', $message->id) }}">
                    @csrf

                    <button type="submit" class="btn btn-outline-primary">
                        {{ $message->is_read ? 'Mark as Unread' : 'Mark as Read' }}
                    </button>
                </form>

                <form method="POST" action="{{ route('backoffice.contact-inbox.destroy', $message->id) }}" onsubmit="return confirm('Are you sure you want to delete this message?')">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger">
                        <i class="bi bi-trash me-1"></i> Delete Message
                    </button>
                </form>
            </div>
        </div>
    </div>

</div>

@endsection
```