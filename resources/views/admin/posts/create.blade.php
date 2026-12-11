@extends('admin.layouts.app')

@section('title', 'New '.(\App\Models\Post::TYPES[$post->type] ?? 'Post'))
@section('page-title', 'New '.(\App\Models\Post::TYPES[$post->type] ?? 'Post'))

@section('page-actions')
<a href="{{ route('admin.posts.index') }}" class="btn btn-outline-secondary btn-sm">
    <i class="bi bi-arrow-left me-1"></i> Back to list
</a>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.posts.store') }}" enctype="multipart/form-data">
    @csrf
    @include('admin.posts._form')
</form>
@endsection
