@extends('layouts.app')

@section('content')

<!-- HERO -->
<section class="bg-navy py-16 lg:py-20">
    <div class="max-w-screen-2xl mx-auto px-6 sm:px-10 lg:px-20">
        <div class="max-w-2xl">
            <h1 class="font-heading font-bold text-white text-2xl sm:text-4xl lg:text-5xl leading-tight mb-6">Privacy Policy</h1>
            <p class="font-body text-white/80 text-base leading-relaxed">How Irish Laundry Systems collects, uses and protects your personal data.</p>
        </div>
    </div>
</section>

<!-- CONTENT -->
<section class="py-20 lg:py-28 bg-bg">
    <div class="max-w-4xl mx-auto px-6 sm:px-10 lg:px-20">
        <div class="bg-white border border-border rounded-2xl p-8 lg:p-12 space-y-8 font-body text-gray-700 leading-relaxed">

            <div>
                <h2 class="font-heading font-bold text-navy text-xl mb-3">Who We Are</h2>
                <p>Irish Laundry Systems (ILS) is a commercial laundry engineering company operating across the Republic of Ireland. This privacy policy explains how we handle personal data submitted through our website.</p>
            </div>

            <div>
                <h2 class="font-heading font-bold text-navy text-xl mb-3">What Data We Collect</h2>
                <p class="mb-3">When you submit a contact or assessment request, we collect the information you provide, which may include:</p>
                <ul class="list-disc pl-6 space-y-1 text-sm">
                    <li>Name, email address and phone number</li>
                    <li>Company or organisation name</li>
                    <li>Site location(s) and sector information</li>
                    <li>Equipment details and service requirements</li>
                    <li>Any additional notes you choose to include</li>
                </ul>
                <p class="mt-3">When you request a guide or sign up to our newsletter, we collect your email address and, for guides, your name, your company if you give it, and which guide you asked for. We also record the campaign link that brought you to the site, if there was one.</p>
            </div>

            <div>
                <h2 class="font-heading font-bold text-navy text-xl mb-3">How We Use Your Data</h2>
                <p class="mb-3">We use the information you provide solely to:</p>
                <ul class="list-disc pl-6 space-y-1 text-sm">
                    <li>Respond to your enquiry or assessment request</li>
                    <li>Propose appropriate service options for your operation</li>
                    <li>Manage ongoing service contract and support arrangements</li>
                    <li>Send occasional service updates, if you have opted in to marketing communications</li>
                </ul>
            </div>

            <div>
                <h2 class="font-heading font-bold text-navy text-xl mb-3">Legal Basis for Processing</h2>
                <p>We process your data on the basis of your consent (given at the time of form submission) and/or our legitimate interest in responding to business enquiries. Where you have opted in to marketing communications, that consent forms the basis for those communications.</p>
            </div>

            <div>
                <h2 class="font-heading font-bold text-navy text-xl mb-3">Data Retention</h2>
                <p>We retain contact and enquiry data for as long as is necessary to fulfil the purpose for which it was collected, or as required by law. If no business relationship follows from an initial enquiry, we will not retain your data indefinitely.</p>
            </div>

            <div>
                <h2 class="font-heading font-bold text-navy text-xl mb-3">Your Rights</h2>
                <p class="mb-3">Under GDPR, you have the right to:</p>
                <ul class="list-disc pl-6 space-y-1 text-sm">
                    <li>Access the personal data we hold about you</li>
                    <li>Request correction of inaccurate data</li>
                    <li>Request deletion of your data</li>
                    <li>Withdraw consent at any time (where consent is the basis for processing)</li>
                    <li>Lodge a complaint with the Data Protection Commission (dataprotection.ie)</li>
                </ul>
            </div>

            <div id="cookies" class="scroll-mt-28">
                <h2 class="font-heading font-bold text-navy text-xl mb-3">Cookies</h2>
                <ul class="list-disc pl-6 space-y-1 text-sm">
                    <li><strong>Necessary:</strong> keep the site and its forms working and remember your cookie choice. They are always on.</li>
                    <li><strong>Analytics:</strong> Google Analytics, to measure how the site is used. Its cookies are only set if you accept them.</li>
                    @if (\App\Models\Setting::usesMarketingCookies())
                    <li><strong>Marketing:</strong> {{ implode(' and ', array_filter([\App\Models\Setting::hubspotTracking() ? 'HubSpot' : null, \App\Models\Setting::value('gtm_container_id') ? 'tools managed with Google Tag Manager' : null])) }}, to understand which campaigns and pages lead to an enquiry. Only used if you accept them.</li>
                    @endif
                </ul>
                @if (\App\Models\Setting::usesMarketingCookies())
                <p class="mt-3">You can change your choice at any time: <button type="button" data-cookie-settings class="text-steel underline hover:text-navy transition-colors">open the cookie settings</button>.</p>
                @endif
                @if (\App\Models\Setting::value('hubspot_newsletter_form') || \App\Models\Setting::value('hubspot_download_form') || \App\Models\Setting::hubspotTracking())
                <p class="mt-3">Some of our forms are provided by HubSpot, which processes the details you enter on our behalf.</p>
                @endif
            </div>

            <div>
                <h2 class="font-heading font-bold text-navy text-xl mb-3">Contact</h2>
                <p>To exercise any of your rights or to ask questions about this policy, please contact us at <a href="mailto:contact@irishlaundrysystems.com" class="text-steel underline hover:text-navy transition-colors">contact@irishlaundrysystems.com</a>.</p>
            </div>

            <p class="text-xs text-gray-400 pt-4 border-t border-border">Last updated: January 2027</p>
        </div>
    </div>
</section>

@endsection
