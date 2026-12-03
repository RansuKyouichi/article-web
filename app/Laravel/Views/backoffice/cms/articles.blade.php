
@extends('backoffice._layouts.main')

@section('contents')

<div class="container-fluid p-4">

    <div class="mb-4">
        <h1 class="h3 mb-1">Article Management</h1>
        <p class="text-muted mb-0">
            Manage and moderate articles submitted by Portal users.
        </p>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('backoffice.cms.articles') }}" class="row g-3">

                <div class="col-md-6">
                    <label for="search" class="form-label">
                        Search Article
                    </label>

                    <input type="text"
                           name="search"
                           id="search"
                           class="form-control"
                           placeholder="Search article title..."
                           value="{{ request('search') }}">
                </div>

                <div class="col-md-3">
                    <label for="status" class="form-label">
                        Publication Status
                    </label>

                    <select name="status" id="status" class="form-select">
                        <option value="">All Articles</option>

                        <option value="active"
                            {{ request('status') === 'active' ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="inactive"
                            {{ request('status') === 'inactive' ? 'selected' : '' }}>
                            Inactive
                        </option>
                    </select>
                </div>

                <div class="col-md-3 d-flex align-items-end gap-2">

                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-search me-1"></i>
                        Filter
                    </button>

                    <a href="{{ route('backoffice.cms.articles') }}"
                       class="btn btn-outline-secondary">
                        Reset
                    </a>

                </div>
            </form>

        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Articles</h5>

            <span class="badge bg-secondary">
                {{ $articles->total() }} Total
            </span>
        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover align-middle mb-0">

                    <thead class="table-light">
                        <tr>
                            <th style="width: 70px;">Image</th>
                            <th>Article</th>
                            <th>Author</th>
                            <th class="text-center">Status</th>
                            <th class="text-center">Featured</th>
                            <th class="text-center">Editor's Choice</th>
                            <th class="text-center">Actions</th>
                        </tr>
                    </thead>

                    <tbody>

                        @forelse($articles as $article)

                            <tr>

                                <td>
                                    @if($article->directory && $article->filename)

                                        <img
                                            src="{{ rtrim($article->directory, '/') }}/resized/{{ $article->filename }}"
                                            alt="{{ $article->name }}"
                                            class="rounded"
                                            style="width: 60px; height: 60px; object-fit: cover;">

                                    @else
                                        <div class="bg-light rounded d-flex align-items-center justify-content-center"
                                             style="width: 60px; height: 60px;">
                                            <i class="bi bi-image text-muted"></i>
                                        </div>

                                    @endif
                                </td>

                                <td style="min-width: 220px;">
                                    <div class="fw-semibold">
                                        {{ $article->name }}
                                    </div>

                                    <small class="text-muted">
                                        Created:
                                        {{ $article->created_at?->format('M d, Y') }}
                                    </small>
                                </td>

                                <td>
                                    @if($article->user)

                                        {{ $article->user->first_name }}
                                        {{ $article->user->last_name }}

                                    @else

                                        <span class="text-muted">
                                            Unknown Author
                                        </span>

                                    @endif
                                </td>

                                <td class="text-center">

                                    @if($article->is_active)

                                        <span class="badge bg-success">
                                            Active
                                        </span>

                                    @else

                                        <span class="badge bg-secondary">
                                            Inactive
                                        </span>

                                    @endif

                                </td>

                                <td class="text-center">

                                    <form method="POST" action="{{ route('backoffice.cms.articles.toggle-featured', $article->id) }}">
                                        @csrf

                                        <div class="form-check form-switch d-inline-flex align-items-center gap-2">

                                            <input
                                                class="form-check-input"
                                                type="checkbox"
                                                role="switch"
                                                id="featured-{{ $article->id }}"
                                                {{ $article->is_featured ? 'checked' : '' }}
                                                onchange="this.form.submit()">

                                            <label class="form-check-label small" for="featured-{{ $article->id }}">
                                                {{ $article->is_featured ? 'Selected' : 'Not selected' }}
                                            </label>
                                        </div>
                                    </form>
                                </td>

                                <td class="text-center">
                                    <form method="POST" action="{{ route('backoffice.cms.articles.toggle-editor-pick', $article->id) }}">
                                        @csrf

                                        <div class="form-check form-switch d-inline-flex align-items-center gap-2">

                                            <input
                                                class="form-check-input"
                                                type="checkbox"
                                                role="switch"
                                                id="editor-pick-{{ $article->id }}"
                                                {{ $article->is_editor_pick ? 'checked' : '' }}
                                                onchange="this.form.submit()">

                                            <label class="form-check-label small" for="editor-pick-{{ $article->id }}">
                                                {{ $article->is_editor_pick ? 'Selected' : 'Not selected' }}
                                            </label>
                                        </div>
                                    </form>
                                </td>

                                <td class="text-center">
                                    <form method="POST" action="{{ route('backoffice.cms.articles.toggle-active', $article->id) }}">
                                        @csrf

                                        @if($article->is_active)
                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-danger"
                                                    onclick="return confirm('Are you sure you want to deactivate this article?')">

                                                <i class="bi bi-eye-slash me-1"></i>
                                                Deactivate
                                            </button>

                                        @else

                                            <button type="submit"
                                                    class="btn btn-sm btn-outline-success"
                                                    onclick="return confirm('Are you sure you want to activate this article?')">
                                                <i class="bi bi-eye me-1"></i>
                                                Activate
                                            </button>
                                        @endif
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <i class="bi bi-newspaper fs-1 text-muted"></i>
                                    <p class="text-muted mt-2 mb-0">
                                        No articles found.
                                    </p>
                                </td>
                            </tr>
                        @endforelse

                    </tbody>
                </table>
            </div>
        </div>

        @if($articles->hasPages())
            <div class="card-footer bg-white">
                {{ $articles->links() }}
            </div>

        @endif
    </div>
</div>

@endsection
