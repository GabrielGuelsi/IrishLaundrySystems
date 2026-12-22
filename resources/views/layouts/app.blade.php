<!DOCTYPE html>
<html lang="{{ $htmlLang ?? 'en' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @php
        // Title and description: config/seo.php, then what the controller passes
        // (seoTitle / seoDescription on products and posts), then the site default.
        $seo = config('seo.pages')['/'.ltrim(request()->path(), '/')] ?? [];
        $seoTitle = $seo['title'] ?? $seoTitle ?? 'Irish Laundry Systems | Commercial Laundry Engineering Ireland';
        $seoDescription = $seo['description'] ?? $seoDescription ?? 'Irish Laundry Systems — specialist commercial laundry engineering since 1987. Service contracts, repairs, equipment and parts across the Republic of Ireland.';
        $ogImage ??= url('/images/pages/home/HOMEHERO1.webp');
    @endphp
    @yield('meta')
    <title>{{ $seoTitle }}</title>
    <meta name="description" content="{{ $seoDescription }}">

    @if ($seo['noindex'] ?? false)
    <meta name="robots" content="noindex, nofollow">
    @endif

    <!-- Canonical + Open Graph / Twitter -->
    <link rel="canonical" href="{{ url()->current() }}">
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Irish Laundry Systems">
    <meta property="og:locale" content="en_IE">
    <meta property="og:title" content="{{ $seoTitle }}">
    <meta property="og:description" content="{{ $seoDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ $ogImage }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $seoTitle }}">
    <meta name="twitter:description" content="{{ $seoDescription }}">
    <meta name="twitter:image" content="{{ $ogImage }}">

    <!-- Structured data (JSON-LD): the business on every page, plus breadcrumbs below the home page -->
    {!! \App\Support\StructuredData::script(\App\Support\StructuredData::business()) !!}
    @if ($breadcrumbs = \App\Support\StructuredData::breadcrumbs(request()->path(), $breadcrumb ?? (request()->routeIs('equipment.product') ? explode(' | ', $seoTitle)[0] : null)))
    {!! \App\Support\StructuredData::script($breadcrumbs) !!}
    @endif

    <!-- Favicons -->
    <link rel="icon" href="/favicon.ico?v=2" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="/favicon-32x32.png?v=2">
    <link rel="icon" type="image/png" sizes="16x16" href="/favicon-16x16.png?v=2">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png?v=2">

    <!-- Google Analytics 4 + Consent Mode v2 -->
    @php $usesMarketing = \App\Models\Setting::usesMarketingCookies(); @endphp
    @if ($usesMarketing)
    @include('components.tracking')
    @elseif (config('services.google_analytics.measurement_id'))
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag(){dataLayer.push(arguments);}
        // Consent Mode v2 — deny storage by default until the visitor accepts (GDPR/EU)
        gtag('consent', 'default', {
            ad_storage: 'denied',
            ad_user_data: 'denied',
            ad_personalization: 'denied',
            analytics_storage: 'denied',
            functionality_storage: 'granted',
            security_storage: 'granted',
            wait_for_update: 500
        });
        // Re-apply a previously granted choice on repeat visits
        try {
            if (['granted', 'all', 'analytics'].indexOf(localStorage.getItem('cookie_consent')) > -1) {
                gtag('consent', 'update', {
                    ad_storage: 'granted',
                    ad_user_data: 'granted',
                    ad_personalization: 'granted',
                    analytics_storage: 'granted'
                });
            }
        } catch (e) {}
    </script>
    @endif
    @if (config('services.google_analytics.measurement_id'))
    <script>
        gtag('js', new Date());
        gtag('config', '{{ config('services.google_analytics.measurement_id') }}');
        // Load the 178 KB gtag library after the page has loaded and the main thread is idle.
        // Commands above are queued in dataLayer and replayed when it arrives, so no hits are lost.
        window.addEventListener('load', function () {
            var inject = function () {
                var s = document.createElement('script');
                s.async = true;
                s.src = 'https://www.googletagmanager.com/gtag/js?id={{ config('services.google_analytics.measurement_id') }}';
                document.head.appendChild(s);
            };
            if ('requestIdleCallback' in window) { requestIdleCallback(inject, { timeout: 3000 }); } else { setTimeout(inject, 1500); }
        });
    </script>
    @endif

    <!-- Preconnect for performance -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Google Fonts: Inter (loaded non-render-blocking) -->
    <link rel="preload" as="style" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;700&display=swap">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;700&display=swap" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;700&display=swap"></noscript>

    <!-- Compiled Tailwind v3 (npm run build:css). Version query busts the long-lived cache on each rebuild. -->
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">

    <!-- GSAP CDN (deferred — only used by the repairs page, guarded there) -->
    <script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/ScrollTrigger.min.js"></script>
    <!-- Alpine.js CDN -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.17.4/dist/cdn.min.js"></script>

    <!-- UTM parameter capture: reads from URL and persists to sessionStorage -->
    <script>
        (function () {
            var utmKeys = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term'];
            var params = new URLSearchParams(window.location.search);
            var stored = {};
            try { stored = JSON.parse(sessionStorage.getItem('ils_utm') || '{}'); } catch (e) {}

            // If UTM params are in the URL this visit, update storage
            var hasUtm = false;
            utmKeys.forEach(function (k) { if (params.get(k)) hasUtm = true; });
            if (hasUtm) {
                utmKeys.forEach(function (k) { if (params.get(k)) stored[k] = params.get(k); });
                try { sessionStorage.setItem('ils_utm', JSON.stringify(stored)); } catch (e) {}
            }

            // Inject hidden fields into every form on the page
            document.addEventListener('DOMContentLoaded', function () {
                var finalUtm = {};
                try { finalUtm = JSON.parse(sessionStorage.getItem('ils_utm') || '{}'); } catch (e) {}

                document.querySelectorAll('form[data-utm]').forEach(function (form) {
                    utmKeys.forEach(function (k) {
                        var el = form.querySelector('input[name="' + k + '"]');
                        if (el) el.value = finalUtm[k] || '';
                    });
                    var pageEl = form.querySelector('input[name="page_source"]');
                    if (pageEl && !form.hasAttribute('data-keep-source')) pageEl.value = window.location.pathname;
                });
            });
        })();
    </script>

</head>
<body class="antialiased">

    @include('components.header')

    <main>
        @yield('content')
    </main>

    @include('components.footer')

    @unless ($hideStickyBar ?? false)
    @include('components.mobile-sticky-bar')
    @endunless

    @include('components.cookie-consent')

    <!-- GA4 event tracking: CTA clicks + form submissions -->
    <script>
        (function () {
            if (typeof gtag !== 'function') return;

            // A form was sent: used below and by the HubSpot forms.
            window.ilsLead = function (type, sector, resource) {
                var data = { event_category: 'form', event_label: type, sector: sector, page_path: window.location.pathname };
                if (resource) data.resource_requested = resource;
                gtag('event', 'generate_lead', data);
                @if ($usesMarketing)
                dataLayer.push({ event: 'ils_lead', lead_type: type, resource_requested: resource || undefined });
                @endif
            };

            // Track primary CTA button clicks (any element with data-ga-cta attribute)
            document.querySelectorAll('[data-ga-cta]').forEach(function (el) {
                el.addEventListener('click', function () {
                    gtag('event', 'cta_click', {
                        event_category: 'engagement',
                        event_label: el.getAttribute('data-ga-cta') || el.innerText.trim(),
                        page_path: window.location.pathname,
                    });
                });
            });

            // Every other CTA: links to the contact / assessment pages or to a form on the same page
            // (#…-form). Buttons with data-ga-cta are already tracked above, so they're skipped here.
            document.addEventListener('click', function (e) {
                var link = e.target.closest && e.target.closest('a[href]');
                if (!link || link.hasAttribute('data-ga-cta')) return;
                var href = link.getAttribute('href');
                var url;
                try { url = new URL(href, window.location.href); } catch (err) { return; }
                var toForm = href.charAt(0) === '#' && /-form$/.test(href);
                var toPage = url.origin === window.location.origin && /^\/(contact|request-assessment)\/?$/.test(url.pathname);
                if (!toForm && !toPage) return;
                gtag('event', 'cta_click', {
                    event_category: 'engagement',
                    event_label: (link.innerText || link.getAttribute('aria-label') || href).replace(/\s+/g, ' ').trim().slice(0, 100),
                    link_url: toForm ? href : url.pathname,
                    page_path: window.location.pathname,
                });
            });

            // Phone and email link clicks (every tel:/mailto: link on the site)
            document.addEventListener('click', function (e) {
                var link = e.target.closest && e.target.closest('a[href^="tel:"], a[href^="mailto:"]');
                if (!link) return;
                var href = link.getAttribute('href');
                var isPhone = href.indexOf('tel:') === 0;
                gtag('event', isPhone ? 'phone_click' : 'email_click', {
                    event_category: 'contact',
                    event_label: href.replace(/^(tel:|mailto:)/, '').split('?')[0],
                    page_path: window.location.pathname,
                });
            });

            // generate_lead: sent once, on the page shown after the server accepted a form
            // (any form posting to the contact route), so failed or blocked attempts don't count.
            @if (session('lead'))
            window.ilsLead(@json(session('lead.request_type')), @json(session('lead.sector')), @json(session('lead.resource')));
            @endif
        })();
    </script>

    <!-- Product card "Request Advice" buttons scroll to the form on the same page; start the
         message with the product the visitor picked (only when the message is still empty). -->
    <script>
        document.addEventListener('click', function (e) {
            var link = e.target.closest && e.target.closest('a[data-product-cta]');
            if (!link) return;
            var card = link.closest('[x-show]') || link.parentElement;
            var title = card && card.querySelector('h3, h4');
            var message = document.getElementById('cta_message');
            if (title && message && !message.value.trim()) {
                message.value = 'I would like advice on: ' + title.innerText.replace(/\s+/g, ' ').trim() + '\n';
            }
        });
    </script>

    <!-- Scroll reveal -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var observer = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.12 });
            document.querySelectorAll('.reveal').forEach(function (el) {
                observer.observe(el);
            });
        });
    </script>

</body>
</html>
