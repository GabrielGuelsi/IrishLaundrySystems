@extends('admin.layouts.app')

@section('title', 'Downloads & Newsletter')
@section('page-title', 'Downloads & Newsletter')

@section('page-actions')
<a href="{{ route('admin.leads.export', array_filter(['type' => $type])) }}" class="btn btn-warning btn-sm fw-semibold"><i class="bi bi-download me-1"></i> Export CSV</a>
@endsection

@section('content')
<p class="text-muted small mb-3">
    People who asked for a guide or signed up to the newsletter with the website's own forms. Forms embedded from HubSpot are saved in HubSpot, not here.
</p>

<ul class="nav nav-tabs mb-0">
    <li class="nav-item"><a class="nav-link {{ $type === null ? 'active' : '' }}" href="{{ route('admin.leads.index') }}">All</a></li>
    @foreach (\App\Models\Lead::TYPES as $val => $label)
    <li class="nav-item"><a class="nav-link {{ $type === $val ? 'active' : '' }}" href="{{ route('admin.leads.index', ['type' => $val]) }}">{{ $label }}</a></li>
    @endforeach
</ul>

<div class="card shadow-sm border-top-0 rounded-top-0">
    @if ($leads->isEmpty())
    <div class="card-body text-center py-5 text-muted">Nothing here yet.</div>
    @else
    <div class="table-responsive">
        <table class="table table-hover mb-0 small align-middle">
            <thead class="table-light"><tr><th>Date</th><th>Type</th><th>Contact</th><th>Resource requested</th><th>Marketing</th><th>Campaign</th><th></th></tr></thead>
            <tbody>
                @foreach ($leads as $lead)
                <tr>
                    <td class="text-muted text-nowrap">{{ $lead->created_at->format('d M Y H:i') }}</td>
                    <td><span class="badge {{ $lead->type === 'download' ? 'text-bg-primary' : 'text-bg-secondary' }}">{{ \App\Models\Lead::TYPES[$lead->type] ?? $lead->type }}</span></td>
                    <td>
                        @if ($lead->name)<div class="fw-semibold">{{ $lead->name }}@if ($lead->company) <span class="text-muted fw-normal">· {{ $lead->company }}</span>@endif</div>@endif
                        <a href="mailto:{{ $lead->email }}">{{ $lead->email }}</a>
                    </td>
                    <td>{{ $lead->resource_title ?? '—' }}</td>
                    <td>@if ($lead->marketing_consent)<span class="badge text-bg-success" title="{{ $lead->consent_text }}">Agreed</span>@else<span class="text-muted">No</span>@endif</td>
                    <td class="text-muted">{{ implode(' / ', array_filter([$lead->utm_source, $lead->utm_medium, $lead->utm_campaign])) ?: '—' }}</td>
                    <td class="text-end">
                        <form method="POST" action="{{ route('admin.leads.destroy', $lead) }}" onsubmit="return confirm('Delete this record permanently?');">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger" title="Delete"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @if ($leads->hasPages())
    <div class="card-footer d-flex justify-content-between small">
        <span>@if ($leads->previousPageUrl())<a href="{{ $leads->previousPageUrl() }}">Newer</a>@endif</span>
        <span class="text-muted">Page {{ $leads->currentPage() }} of {{ $leads->lastPage() }}</span>
        <span>@if ($leads->nextPageUrl())<a href="{{ $leads->nextPageUrl() }}">Older</a>@endif</span>
    </div>
    @endif
    @endif
</div>
@endsection
