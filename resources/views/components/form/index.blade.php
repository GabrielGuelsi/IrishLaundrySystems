{{--
    An enquiry form sent to ContactController@submit.

    action          where it is sent, if not to ContactController
    source          page_source saved with the enquiry
    requestType, urgency, location   sent as hidden fields when the form does not ask for them
    look, ids       read by <x-form.field> and <x-form.consent> inside: visual style, and prefix for field ids

    data-utm: the layout script fills the utm_* fields from the visitor's campaign link and replaces page_source
    with the page address, unless the form has data-keep-source.
--}}
@props(['source', 'action' => null, 'requestType' => null, 'urgency' => null, 'location' => null, 'look' => 'soft', 'ids' => null])
<form action="{{ $action ?? route('contact.submit') }}" method="POST" data-utm {{ $attributes }}>
    @csrf
    @foreach (array_filter(['request_type' => $requestType, 'urgency' => $urgency, 'location' => $location, 'page_source' => $source]) as $name => $value)
    <input type="hidden" name="{{ $name }}" value="{{ $value }}">
    @endforeach
    @foreach (['source', 'medium', 'campaign', 'content', 'term'] as $utm)
    <input type="hidden" name="utm_{{ $utm }}">
    @endforeach
    {{ $slot }}
</form>
