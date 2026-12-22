@extends('admin.layouts.app')

@section('title', 'Contact Submissions')
@section('page-title', 'Contact Submissions')

@section('content')

@if ($submissions->isEmpty())
<div class="card">
    <div class="card-body text-center py-5">
        <i class="bi bi-envelope fs-1 text-muted mb-3 d-block"></i>
        <h5 class="text-muted">No submissions yet</h5>
        <p class="text-muted small mb-0">Contact form leads will appear here.</p>
    </div>
</div>
@else
<div class="card shadow-sm">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Date</th>
                        <th>Name</th>
                        <th>Company</th>
                        <th>Request Type</th>
                        <th>Urgency</th>
                        <th>Sector</th>
                        <th class="text-end">View</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($submissions as $sub)
                    <tr>
                        <td class="align-middle small text-muted">
                            {{ $sub->created_at->format('d M Y') }}<br>
                            <span class="text-muted" style="font-size:0.75rem;">{{ $sub->created_at->format('H:i') }}</span>
                        </td>
                        <td class="align-middle">
                            <div class="fw-semibold small">{{ $sub->name }}</div>
                            <div class="text-muted" style="font-size:0.75rem;">{{ $sub->email }}</div>
                        </td>
                        <td class="align-middle small">{{ $sub->company }}</td>
                        <td class="align-middle">
                            <span class="badge text-bg-{{ ['breakdown' => 'danger', 'contract' => 'primary', 'rental' => 'info', 'equipment_quote' => 'warning'][$sub->request_type] ?? 'secondary' }}">{{ \App\Models\ContactSubmission::REQUEST_TYPES[$sub->request_type] ?? $sub->request_type }}</span>
                        </td>
                        <td class="align-middle">
                            <span class="badge text-bg-{{ ['today' => 'danger', '24_48h' => 'warning', 'this_week' => 'info'][$sub->urgency] ?? 'secondary' }}">{{ \App\Models\ContactSubmission::URGENCIES[$sub->urgency] ?? $sub->urgency }}</span>
                        </td>
                        <td class="align-middle small text-muted">{{ \App\Models\ContactSubmission::SECTORS[$sub->sector] ?? $sub->sector }}</td>
                        <td class="align-middle text-end">
                            <a href="{{ route('admin.submissions.show', $sub) }}"
                               class="btn btn-sm btn-outline-primary">
                                <i class="bi bi-eye me-1"></i> View
                            </a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @include('admin.partials.pager', ['list' => $submissions])
</div>
@endif

@endsection
