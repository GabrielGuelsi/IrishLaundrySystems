@extends('admin.layouts.app')

@section('title', 'Resources & Blog')
@section('page-title', 'Resources & Blog')

@section('page-actions')
<div class="d-flex gap-2">
    <a href="{{ route('admin.posts.create', ['type' => 'article']) }}" class="btn btn-warning btn-sm fw-semibold">
        <i class="bi bi-plus-lg me-1"></i> New Article
    </a>
    <a href="{{ route('admin.posts.create', ['type' => 'guide']) }}" class="btn btn-outline-dark btn-sm fw-semibold">
        <i class="bi bi-file-earmark-pdf me-1"></i> New Guide
    </a>
</div>
@endsection

@section('content')

<p class="text-muted small mb-3">
    <strong>Guides</strong> appear in the "Irish Laundry Systems Guides" block at the top of the
    <a href="{{ route('resources') }}" target="_blank">Resources page</a> (the first one is the large featured card) and can carry a PDF.
    <strong>Articles</strong> appear under "Latest articles" on the same page. Each one also has its own page at /resources/<em>url</em>.
    Only <span class="badge text-bg-success">Published</span> items are visible on the site.
</p>

<ul class="nav nav-tabs mb-0">
    <li class="nav-item"><a class="nav-link {{ $type === null ? 'active' : '' }}" href="{{ route('admin.posts.index') }}">All</a></li>
    @foreach (\App\Models\Post::TYPES as $val => $label)
    <li class="nav-item"><a class="nav-link {{ $type === $val ? 'active' : '' }}" href="{{ route('admin.posts.index', ['type' => $val]) }}">{{ Str::plural($label) }}</a></li>
    @endforeach
</ul>

<div class="card shadow-sm border-top-0 rounded-top-0">
    @if ($posts->isEmpty())
    <div class="card-body text-center py-5">
        <i class="bi bi-journal-text fs-1 text-muted mb-3 d-block"></i>
        <h5 class="text-muted">Nothing here yet</h5>
        <p class="text-muted small mb-3">Create an article or a guide to show it on the Resources page.</p>
        <a href="{{ route('admin.posts.create', ['type' => $type ?? 'article']) }}" class="btn btn-warning">
            <i class="bi bi-plus-lg me-1"></i> Create {{ $type === 'guide' ? 'a guide' : 'an article' }}
        </a>
    </div>
    @else
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th style="width:60px">Order</th>
                        <th style="width:70px">Cover</th>
                        <th>Title</th>
                        <th>Type</th>
                        <th>PDF</th>
                        <th>Status</th>
                        <th>Updated</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($posts as $post)
                    <tr>
                        <td class="align-middle small text-muted">{{ $post->sort_order }}</td>
                        <td class="align-middle">
                            @if ($post->cover_url)
                            <img src="{{ $post->cover_url }}" alt="" class="rounded border" style="width:56px;height:40px;object-fit:cover;">
                            @else
                            <span class="d-inline-flex align-items-center justify-content-center rounded border bg-light text-muted" style="width:56px;height:40px;"><i class="bi bi-image"></i></span>
                            @endif
                        </td>
                        <td class="align-middle">
                            <a href="{{ route('admin.posts.edit', $post) }}" class="fw-semibold text-decoration-none">{{ $post->title }}</a>
                            <div class="text-muted small">/resources/{{ $post->slug }}</div>
                        </td>
                        <td class="align-middle">
                            <span class="badge {{ $post->type === 'guide' ? 'text-bg-primary' : 'text-bg-secondary' }}">{{ \App\Models\Post::TYPES[$post->type] ?? $post->type }}</span>
                            @if ($post->category)<div class="text-muted small">{{ $post->category->name }}</div>@endif
                        </td>
                        <td class="align-middle">
                            @if ($post->file_url)
                            <a href="{{ $post->file_url }}" target="_blank" class="small"><i class="bi bi-file-earmark-pdf text-danger"></i> View</a>
                            @if ($post->asks_details)<div class="text-muted small">asks for details</div>@endif
                            @else
                            <span class="text-muted small">—</span>
                            @endif
                        </td>
                        <td class="align-middle">
                            @if ($post->is_live)
                                <span class="badge text-bg-success">Published</span>
                                <div class="text-muted" style="font-size:.75rem">{{ $post->published_at?->format('d M Y') }}</div>
                            @elseif ($post->is_published)
                                <span class="badge text-bg-info">Scheduled</span>
                                <div class="text-muted" style="font-size:.75rem">{{ $post->published_at?->format('d M Y H:i') }}</div>
                            @else
                                <span class="badge text-bg-light border">Draft</span>
                            @endif
                        </td>
                        <td class="align-middle small text-muted">{{ $post->updated_at?->format('d M Y') }}</td>
                        <td class="align-middle text-end text-nowrap">
                            @if ($post->is_live)
                            <a href="{{ $post->url }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="View on site"><i class="bi bi-box-arrow-up-right"></i></a>
                            @endif
                            <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil"></i></a>
                            <form method="POST" action="{{ route('admin.posts.toggle', $post) }}" class="d-inline">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-sm {{ $post->is_published ? 'btn-outline-warning' : 'btn-outline-success' }}"
                                        title="{{ $post->is_published ? 'Unpublish (hide from the site)' : 'Publish' }}">
                                    <i class="bi {{ $post->is_published ? 'bi-eye-slash' : 'bi-eye' }}"></i>
                                    {{ $post->is_published ? 'Unpublish' : 'Publish' }}
                                </button>
                            </form>
                            <form method="POST" action="{{ route('admin.posts.destroy', $post) }}" class="d-inline"
                                  onsubmit="return confirm('Delete “{{ addslashes($post->title) }}” permanently? Its cover image and PDF are deleted too. This cannot be undone.');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>

@endsection
