@extends('admin.layouts.app')

@section('title', 'Article Categories')
@section('page-title', 'Article Categories')

@section('content')
<p class="text-muted small mb-3">
    Topics for articles and guides. A category gets its own page (/resources/topics/<em>url</em>) and appears on the site once a published article uses it.
    <a href="{{ route('resources.topics') }}" target="_blank">See all published items</a>
</p>

@foreach ($categories->push(new \App\Models\PostCategory(['sort_order' => 0])) as $category)
@php
    $bag = $errors->getBag('category'.$category->id);
    $val = fn ($field) => $bag->any() ? old($field) : $category->$field; // typed values go back only to the row that failed
@endphp
<div class="card shadow-sm mb-3">
    <div class="card-body">
        <form method="POST" action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" id="category-{{ $category->id ?? 'new' }}">
            @csrf @if ($category->exists) @method('PUT') @endif
            @if (! $category->exists)<h2 class="h6 fw-semibold mb-3">New category</h2>@endif
            @if ($bag->any())<div class="alert alert-danger small py-2">{{ implode(' ', $bag->all()) }}</div>@endif
            <div class="row g-3">
                <div class="col-md-4"><label class="form-label small fw-semibold">Name *<input name="name" value="{{ $val('name') }}" required maxlength="100" class="form-control mt-1" placeholder="e.g. Equipment advice"></label></div>
                <div class="col-md-4"><label class="form-label small fw-semibold">URL<input name="slug" value="{{ $val('slug') }}" maxlength="120" class="form-control mt-1" placeholder="created from the name"></label></div>
                <div class="col-md-2"><label class="form-label small fw-semibold">Sort order<input type="number" name="sort_order" value="{{ $val('sort_order') }}" min="0" max="9999" class="form-control mt-1"></label></div>
                <div class="col-md-2 small text-muted d-flex align-items-center">@if ($category->exists){{ $category->posts_count }} {{ Str::plural('item', $category->posts_count) }}@endif</div>
                <div class="col-md-5"><label class="form-label small fw-semibold w-100">Meta title (SEO)<input name="meta_title" value="{{ $val('meta_title') }}" maxlength="255" class="form-control mt-1" placeholder="If empty: “Name | Irish Laundry Systems”"></label></div>
                <div class="col-md-7"><label class="form-label small fw-semibold w-100">Meta description (SEO)<input name="meta_description" value="{{ $val('meta_description') }}" maxlength="500" class="form-control mt-1" placeholder="140–160 characters"></label></div>
            </div>
        </form>
        <div class="d-flex gap-2 mt-2">
            <button type="submit" form="category-{{ $category->id ?? 'new' }}" class="btn btn-sm btn-warning fw-semibold">{{ $category->exists ? 'Save' : 'Add category' }}</button>
            @if ($category->exists)
            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Delete this category? Its articles are kept, without a category.');">
                @csrf @method('DELETE')
                <button class="btn btn-sm btn-outline-danger">Delete</button>
            </form>
            @endif
        </div>
    </div>
</div>
@endforeach
@endsection
