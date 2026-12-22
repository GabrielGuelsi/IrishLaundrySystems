@if ($errors->any())
<div class="alert alert-danger">
    <i class="bi bi-exclamation-triangle me-1"></i> Please check the highlighted fields.
    <ul class="mb-0 small mt-1">
        @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
    </ul>
</div>
@endif
