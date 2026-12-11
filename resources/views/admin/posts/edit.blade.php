@extends('admin.layouts.app')

@section('title', 'Edit: '.$post->title)
@section('page-title', 'Edit: '.$post->title)

@section('page-actions')
<div class="d-flex gap-2">
    @if ($post->is_live)
    <a href="{{ $post->url }}" target="_blank" class="btn btn-outline-primary btn-sm">
        <i class="bi bi-box-arrow-up-right me-1"></i> View on site
    </a>
    @endif
    <a href="{{ route('admin.posts.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back to list
    </a>
</div>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.posts.update', $post) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.posts._form')
</form>

<div class="card border-danger-subtle shadow-sm mt-2" style="max-width:680px">
    <div class="card-body d-flex justify-content-between align-items-center gap-3">
        <div class="small text-muted">Delete this {{ strtolower(\App\Models\Post::TYPES[$post->type] ?? 'post') }} permanently, with its cover image and PDF. To only hide it, untick “Published” instead.</div>
        <form method="POST" action="{{ route('admin.posts.destroy', $post) }}"
              onsubmit="return confirm('Delete “{{ addslashes($post->title) }}” permanently? This cannot be undone.');">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-outline-danger btn-sm text-nowrap"><i class="bi bi-trash me-1"></i> Delete</button>
        </form>
    </div>
</div>
@endsection
