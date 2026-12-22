{{--
    A HubSpot form inside a page: <x-hubspot-form :form="$post->hubspotForm()" :resource="$post->title" />

    Loads when it comes near the screen. Fills the hidden fields of the form, if it has them: the resource
    (field name in Admin → Integrations) and utm_*. After the send it reports the lead to GA4 / GTM and
    shows the slot, e.g. the download button.
--}}
@props(['form', 'resource' => null, 'lead' => 'hubspot_form'])
@php $boxId = 'hs-form-'.\Illuminate\Support\Str::random(8); @endphp
<div data-hubspot-form="{{ json_encode([
        'kind' => $form->kind, 'region' => $form->region, 'portal' => $form->portal, 'form' => $form->form, 'script' => $form->scriptUrl(),
        'resource' => $resource, 'resourceField' => \App\Models\Setting::value('hubspot_resource_field', 'resource_requested'), 'lead' => $lead,
    ]) }}">
    <div id="{{ $boxId }}" data-hs-target class="min-h-[120px]"></div>
    <noscript><p class="font-body text-sm text-gray-500">This form needs JavaScript. You can also email <a href="mailto:contact@irishlaundrysystems.com" class="underline">contact@irishlaundrysystems.com</a>.</p></noscript>
    <p data-hs-error hidden class="font-body text-sm text-gray-500">The form could not be loaded. Please email <a href="mailto:contact@irishlaundrysystems.com" class="underline">contact@irishlaundrysystems.com</a> or call +353 1 491 0402.</p>
    <div data-hs-done hidden>{{ $slot }}</div>
</div>
@once
<script>
document.addEventListener('DOMContentLoaded', function () {
    var utm = {}, scripts = {};
    try { utm = JSON.parse(sessionStorage.getItem('ils_utm') || '{}'); } catch (e) {}

    function load(src) {
        return scripts[src] = scripts[src] || new Promise(function (ok, fail) {
            var s = document.createElement('script');
            s.src = src; s.onload = ok; s.onerror = fail;
            document.head.appendChild(s);
        });
    }

    function start(box) {
        var c = JSON.parse(box.dataset.hubspotForm), target = box.querySelector('[data-hs-target]'), sent = false;
        var values = Object.assign({}, utm);
        if (c.resource) values[c.resourceField] = c.resource;

        function done() {
            if (sent) return;
            sent = true;
            box.querySelector('[data-hs-done]').hidden = false;
            if (window.ilsLead) window.ilsLead(c.lead, null, c.resource);
        }

        if (c.kind === 'new') {
            var frame = document.createElement('div');
            frame.className = 'hs-form-frame';
            frame.dataset.region = c.region; frame.dataset.formId = c.form; frame.dataset.portalId = c.portal;
            window.addEventListener('hs-form-event:on-ready', function (e) {
                if (e.detail.formId !== c.form) return;
                var form = window.HubSpotFormsV4.getFormFromEvent(e);
                Promise.resolve(form.getFormFieldValues()).then(function (fields) {
                    fields.forEach(function (f) {
                        var value = values[f.name.split('/').pop()];
                        if (value) form.setFieldValue(f.name, value);
                    });
                });
            });
            window.addEventListener('hs-form-event:on-submission:success', function (e) { if (e.detail.formId === c.form) done(); });
            target.appendChild(frame);
        }

        load(c.script).then(function () {
            if (c.kind !== 'v2') return;
            window.hbspt.forms.create({
                region: c.region, portalId: c.portal, formId: c.form, target: '#' + target.id,
                onFormReady: function (form) {
                    form = form.jquery ? form[0] : form;
                    Object.keys(values).forEach(function (name) {
                        var field = form.querySelector('[name="' + name + '"]');
                        if (!field) return;
                        field.value = values[name];
                        field.dispatchEvent(new Event('input', { bubbles: true }));
                        field.dispatchEvent(new Event('change', { bubbles: true }));
                    });
                },
                onFormSubmitted: done
            });
        }).catch(function () { box.querySelector('[data-hs-error]').hidden = false; });
    }

    var watcher = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
            if (entry.isIntersecting) { watcher.unobserve(entry.target); start(entry.target); }
        });
    }, { rootMargin: '600px' });
    document.querySelectorAll('[data-hubspot-form]').forEach(function (box) { watcher.observe(box); });
});
</script>
@endonce
