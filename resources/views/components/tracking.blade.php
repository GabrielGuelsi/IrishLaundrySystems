{{--
    HubSpot tracking code and Google Tag Manager (IDs in Admin → Integrations). Neither loads before the
    visitor accepts: HubSpot needs "marketing"; GTM loads with either choice and follows Consent Mode.
    Choices are saved as cookie_consent: all, analytics, marketing or denied. "granted" is the older
    Accept button, which only mentioned analytics, so those visitors are asked again about marketing.
--}}
@php
    $gtm = \App\Models\Setting::value('gtm_container_id');
    $hubspot = \App\Models\Setting::hubspotTracking();
@endphp
<script>
    window.dataLayer = window.dataLayer || [];
    window.gtag = window.gtag || function () { dataLayer.push(arguments); };
    window.ilsConsent = {
        read: function () {
            var v = null;
            try { v = localStorage.getItem('cookie_consent'); } catch (e) {}
            return { value: v, analytics: ['all', 'analytics', 'granted'].indexOf(v) > -1, marketing: ['all', 'marketing'].indexOf(v) > -1 };
        },
        apply: function () {
            var c = this.read(), ads = c.marketing ? 'granted' : 'denied';
            gtag('consent', 'update', { analytics_storage: c.analytics ? 'granted' : 'denied', ad_storage: ads, ad_user_data: ads, ad_personalization: ads });
            @if ($gtm)
            if (c.analytics || c.marketing) this.load('gtm', 'https://www.googletagmanager.com/gtm.js?id={{ $gtm }}', function () { dataLayer.push({ 'gtm.start': Date.now(), event: 'gtm.js' }); });
            @endif
            @if ($hubspot)
            if (c.marketing) this.load('hs-script-loader', @json(\App\Support\HubSpotForm::trackingUrl($hubspot, \App\Models\Setting::value('hubspot_region', 'eu1'))), function () {
                window.disableHubSpotCookieBanner = true; // this site's own banner asks
                (window._hsp = window._hsp || []).push(['setHubSpotConsent', { analytics: true, advertisement: true, functionality: true }]);
            });
            @endif
        },
        load: function (id, src, before) {
            if (document.getElementById(id)) return;
            before();
            var s = document.createElement('script');
            s.id = id; s.async = true; s.src = src;
            document.head.appendChild(s);
        },
        save: function (value) {
            var before = this.read();
            try { localStorage.setItem('cookie_consent', value); } catch (e) {}
            var now = this.read();
            if ((before.marketing && !now.marketing) || (before.analytics && !now.analytics)) {
                // Consent withdrawn: remove what those tools stored and reload without them.
                document.cookie.split(';').forEach(function (c) {
                    var name = c.split('=')[0].trim();
                    var marketing = /^(__hstc|hubspotutk|__hssc|__hssrc|messagesUtk|_gcl_.*|_fbp)$/.test(name), analytics = /^_ga/.test(name);
                    if (!(marketing && !now.marketing) && !(analytics && !now.analytics)) return;
                    var parts = location.hostname.split('.');
                    document.cookie = name + '=; path=/; max-age=0';
                    for (var i = 0; i < parts.length - 1; i++) document.cookie = name + '=; path=/; max-age=0; domain=.' + parts.slice(i).join('.');
                });
                location.reload();
                return;
            }
            this.apply();
        }
    };
    gtag('consent', 'default', { ad_storage: 'denied', ad_user_data: 'denied', ad_personalization: 'denied', analytics_storage: 'denied', functionality_storage: 'granted', security_storage: 'granted' });
    window.ilsConsent.apply();
</script>
