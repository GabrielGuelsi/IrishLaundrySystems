{{-- Cookie banner while HubSpot or Google Tag Manager is on (Admin → Integrations): analytics and marketing are
     separate choices, and "Cookie Settings" in the footer opens it again. Without them, cookie-consent is used. --}}
@php $button = 'inline-flex items-center justify-center font-heading font-bold text-sm px-6 py-3 rounded-lg transition-colors'; @endphp
<div id="cookie-consent" class="hidden fixed bottom-0 inset-x-0 z-[60] bg-navy text-white shadow-2xl" role="dialog" aria-label="Cookie consent">
    <div class="max-w-screen-2xl mx-auto px-6 sm:px-10 lg:px-20 py-5 flex flex-col lg:flex-row lg:items-center gap-4 lg:gap-8">
        <div class="flex-1">
            <p class="font-body text-sm leading-relaxed text-white/85">
                We use analytics cookies to measure how the site is used, and marketing cookies to understand which campaigns
                and pages lead to an enquiry. You choose. See our <a href="{{ route('privacy') }}#cookies" class="underline hover:text-[#148af4]">Cookie Policy</a>.
            </p>
            <div class="flex flex-wrap gap-x-6 gap-y-2 mt-3 font-body text-sm">
                <label class="inline-flex items-center gap-2 text-white/60"><input type="checkbox" checked disabled class="w-4 h-4"> Necessary</label>
                <label class="inline-flex items-center gap-2 cursor-pointer"><input type="checkbox" data-choice="analytics" class="w-4 h-4 accent-[#148af4]"> Analytics</label>
                <label class="inline-flex items-center gap-2 cursor-pointer"><input type="checkbox" data-choice="marketing" class="w-4 h-4 accent-[#148af4]"> Marketing</label>
            </div>
        </div>
        <div class="flex flex-wrap gap-3 flex-shrink-0">
            <button type="button" data-consent="denied" class="{{ $button }} border border-white/50 hover:border-white hover:bg-white/10 text-white">Decline</button>
            <button type="button" data-consent="chosen" class="{{ $button }} border border-white/50 hover:border-white hover:bg-white/10 text-white">Save Choices</button>
            <button type="button" data-consent="all" class="{{ $button }} bg-[#148af4] hover:bg-blue-600 text-white">Accept All</button>
        </div>
    </div>
</div>
<script>
    (function () {
        var el = document.getElementById('cookie-consent'), consent = window.ilsConsent;
        var analytics = el.querySelector('[data-choice="analytics"]'), marketing = el.querySelector('[data-choice="marketing"]');

        function open() {
            var now = consent.read();
            analytics.checked = now.analytics;
            marketing.checked = now.marketing;
            el.classList.remove('hidden');
        }
        // "granted" was given before marketing cookies existed here, so ask again.
        if (!consent.read().value || consent.read().value === 'granted') open();
        document.addEventListener('click', function (e) { if (e.target.closest('[data-cookie-settings]')) open(); });

        el.querySelectorAll('[data-consent]').forEach(function (button) {
            button.addEventListener('click', function () {
                var value = button.dataset.consent;
                if (value === 'chosen') {
                    value = analytics.checked && marketing.checked ? 'all' : analytics.checked ? 'analytics' : marketing.checked ? 'marketing' : 'denied';
                }
                el.classList.add('hidden');
                consent.save(value);
            });
        });
    })();
</script>
