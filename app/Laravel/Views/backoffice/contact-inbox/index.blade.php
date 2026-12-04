@extends('backoffice._layouts.main')

@section('contents')

<div class="container-fluid p-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <div>
            <h1 class="h3 mb-1">Contact Inbox</h1>
            <p class="text-muted mb-0">Manage messages submitted through your website.</p>
        </div>

        <span class="badge bg-primary fs-6">
            {{ $unread_count }} Unread
        </span>
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-body">

            <form method="GET" action="{{ route('backoffice.contact-inbox.index') }}" class="row g-2 mb-4">

                <div class="col-md-6">
                    <input
                        type="text"
                        name="search"
                        class="form-control"
                        placeholder="Search name, email, or subject..."
                        value="{{ request('search') }}"
                    >
                </div>

                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All Messages</option>
                        <option value="unread" {{ request('status') === 'unread' ? 'selected' : '' }}>Unread</option>
                        <option value="read" {{ request('status') === 'read' ? 'selected' : '' }}>Read</option>
                    </select>
                </div>

                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-primary flex-fill">Filter</button>
                    <a href="{{ route('backoffice.contact-inbox.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>

            </form>

            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Status</th>
                            <th>Sender</th>
                            <th>Email</th>
                            <th>Subject</th>
                            <th>Date Received</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse($messages as $message)
                            <tr>
                                <td>
                                    @if($message->is_read)
                                        <span class="badge bg-secondary">Read</span>
                                    @else
                                        <span class="badge bg-primary">Unread</span>
                                    @endif
                                </td>

                                <td>
                                    <strong>{{ $message->name }}</strong>
                                </td>

                                <td><strong>{{ $message->email }}</strong></td>

                                <td>{{ $message->subject }}</td>

                                <td>{{ $message->created_at->format('M d, Y h:i A') }}</td>

                                <td class="text-end">
                                    <a href="{{ route('backoffice.contact-inbox.show', $message->id) }}" class="btn btn-sm btn-outline-primary">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <i class="bi bi-envelope-open fs-1 text-muted"></i>
                                    <h5 class="mt-3">No Messages Found</h5>
                                    <p class="text-muted mb-0">Website contact submissions will appear here.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-3">
                {{ $messages->links() }}
            </div>

        </div>
    </div>

</div>

@endsection