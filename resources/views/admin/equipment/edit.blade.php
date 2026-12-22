@extends('admin.layouts.app')

@section('title', 'Edit: '.$equipment->name)
@section('page-title', 'Edit: '.$equipment->name)

@section('page-actions')
<div class="d-flex gap-2">
    @if ($equipment->exists && $equipment->is_active)
    <a href="{{ route('equipment.product', [$equipment->category, $equipment->slug]) }}" target="_blank" class="btn btn-outline-primary btn-sm">
        <i class="bi bi-box-arrow-up-right me-1"></i> View on site
    </a>
    @endif
    <a href="{{ route('admin.equipment.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i> Back to list
    </a>
</div>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.equipment.update', $equipment) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.equipment._form')
</form>
@endsection
