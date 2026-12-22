@extends('admin.layouts.app')

@section('title', 'Integrations')
@section('page-title', 'Integrations')

@section('content')
@php $value = fn ($key, $default = '') => old($key, \App\Models\Setting::value($key, $default)); @endphp

@if ($errors->any())
<div class="alert alert-danger small"><ul class="mb-0">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
@endif

<form method="POST" action="{{ route('admin.integrations.update') }}" style="max-width:860px">
    @csrf @method('PUT')

    <div class="card shadow-sm mb-4">
        <div class="card-header fw-semibold">HubSpot tracking code</div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label small fw-semibold" for="portal">Portal ID (Hub ID)</label>
                    <input id="portal" name="hubspot_portal_id" value="{{ $value('hubspot_portal_id') }}" class="form-control" inputmode="numeric" placeholder="e.g. 12345678">
                </div>
                <div class="col-md-6">
                    <label class="form-label small fw-semibold" for="region">Data hosting</label>
                    <select id="region" name="hubspot_region" class="form-select">
                        @foreach (['eu1' => 'European Union (eu1)', 'na1' => 'United States (na1)', 'na2' => 'United States (na2)', 'na3' => 'United States (na3)', 'ca1' => 'Canada (ca1)', 'ap1' => 'Australia (ap1)'] as $region => $label)
                        <option value="{{ $region }}" @selected($value('hubspot_region', 'eu1') === $region)>{{ $label }}</option>
                        @endforeach
                    </select>
                    <div class="form-text small">In the tracking code HubSpot gives you, “js-eu1.hs-scripts.com” means eu1 and “js.hs-scripts.com” means na1.</div>
                </div>
            </div>
            <div class="form-check form-switch mt-3">
                <input type="hidden" name="hubspot_tracking" value="0">
                <input class="form-check-input" type="checkbox" id="tracking" name="hubspot_tracking" value="1" @checked($value('hubspot_tracking') === '1')>
                <label class="form-check-label small fw-semibold" for="tracking">Load the HubSpot tracking code</label>
            </div>
            <div class="form-text small">It only loads for visitors who accept marketing cookies. Switching it on changes the cookie banner to separate Analytics and Marketing choices.</div>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header fw-semibold">HubSpot forms</div>
        <div class="card-body">
            <p class="small text-muted">In HubSpot, open the form, choose Share → Embed code and paste the complete code. Only the form's identifiers are kept. A form for one article is set in the article itself.</p>
            <div class="mb-3">
                <label class="form-label small fw-semibold" for="newsletter">Newsletter form</label>
                <textarea id="newsletter" name="hubspot_newsletter_form" rows="2" class="form-control font-monospace small">{{ $value('hubspot_newsletter_form') }}</textarea>
                <div class="form-text small">Empty: the website's own sign-up form is used, and the emails are listed in Downloads &amp; Newsletter.</div>
            </div>
            <div class="mb-3">
                <label class="form-label small fw-semibold" for="download">Default form for guide downloads</label>
                <textarea id="download" name="hubspot_download_form" rows="2" class="form-control font-monospace small">{{ $value('hubspot_download_form') }}</textarea>
                <div class="form-text small">Used by guides with “Ask for details before the download”. Empty: the website's own form is used.</div>
            </div>
            <div>
                <label class="form-label small fw-semibold" for="field">Hidden field that receives the resource name</label>
                <input id="field" name="hubspot_resource_field" value="{{ $value('hubspot_resource_field') }}" class="form-control" placeholder="resource_requested">
                <div class="form-text small">Add a hidden field with this internal name to the HubSpot form, and each submission shows which guide was requested. Hidden fields named utm_source, utm_medium, utm_campaign, utm_content and utm_term are filled in too.</div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-header fw-semibold">Google</div>
        <div class="card-body">
            <label class="form-label small fw-semibold" for="gtm">Google Tag Manager container ID</label>
            <input id="gtm" name="gtm_container_id" value="{{ $value('gtm_container_id') }}" class="form-control" placeholder="GTM-ABC1234">
            <div class="form-text small">
                Loads after the visitor accepts cookies and follows Google Consent Mode. Form sends arrive in Tag Manager as the event <code>ils_lead</code>, with <code>lead_type</code> and <code>resource_requested</code>.
                Google Analytics 4 is {{ config('services.google_analytics.measurement_id') ? 'already installed on the site: do not add the same GA4 property in Tag Manager, or visits are counted twice.' : 'not set on this server.' }}
            </div>
        </div>
    </div>

    <button class="btn btn-warning fw-bold"><i class="bi bi-save me-1"></i> Save</button>
</form>
@endsection
