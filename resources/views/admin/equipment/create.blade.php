@extends('admin.layouts.app')

@section('title', 'Add Equipment')
@section('page-title', 'Add Equipment')

@section('page-actions')
<div class="d-flex gap-2">
    <a href="{{ route('admin.equipment.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back to list
    </a>
</div>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.equipment.store') }}" enctype="multipart/form-data">
    @csrf
    @include('admin.equipment._form')
</form>
@endsection
