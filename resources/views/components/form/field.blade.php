{{--
    One field of an <x-form>: <x-form.field name="email" />

    The usual fields (name, company, phone, email, location, sector) know their label, placeholder and
    whether they are required; pass any of those to change it.

    type      text, email, tel or textarea; with options it is a select
    label     text, or <x-slot:label> when it needs HTML
    options   value => label, and empty is the text of its first, blank option
--}}
@aware(['look' => 'soft', 'ids' => null])
@props(['name', 'label' => null, 'placeholder' => null, 'required' => null, 'type' => null, 'options' => null, 'empty' => null, 'rows' => 4])
@php
    $usual = [
        'name' => ['Name', 'Your name'],
        'company' => ['Organisation', 'Organisation name'],
        'phone' => ['Phone', '+353 (0)...', 'tel'],
        'email' => ['Email', 'you@company.ie', 'email'],
        'location' => ['Site location', 'e.g. Dublin, Cork...'],
        'sector' => ['Sector', null],
    ][$name] ?? null;
    if ($name === 'sector') {
        $empty ??= 'Select sector';
        $options ??= ['healthcare' => 'Healthcare', 'hospitality' => 'Hospitality', 'care' => 'Care Facilities', 'commercial' => 'Commercial & Industrial'];
    }
    $label ??= $usual[0] ?? null;
    $placeholder ??= $usual[1] ?? null;
    $type ??= $usual[2] ?? 'text';
    $required ??= $usual !== null;
    $id = $ids ? $ids.'_'.$name : null;
    $value = old($name);

    // [label, asterisk, every field, text and textarea, select, textarea]
    [$labelClass, $starClass, $class, $textClass, $selectClass, $areaClass] = [
        'soft' => [
            'block font-body text-sm font-light text-gray-700 mb-1.5', 'text-red-400',
            'w-full bg-[#f7f7f5] border-0 rounded-lg px-4 py-3 text-sm font-body text-gray-800 focus:outline-none focus:ring-2 focus:ring-navy/20 transition-all',
            'placeholder-gray-400', 'cursor-pointer', 'resize-none leading-relaxed',
        ],
        'outline' => [
            'block font-body text-sm font-light text-gray-700 mb-1.5', 'text-red-400',
            'w-full bg-white border border-gray-200 rounded-lg px-4 py-3 font-body text-sm text-navy focus:outline-none focus:border-[#148af4] transition-all',
            'placeholder-gray-400', 'cursor-pointer', 'resize-none leading-relaxed',
        ],
        'steel' => [
            'block text-sm font-body font-light text-navy mb-1.5', 'text-red-500',
            'w-full px-3.5 py-2.5 border border-border rounded-lg font-body text-sm text-navy focus:outline-none focus:ring-2 focus:ring-steel/30 focus:border-steel transition-colors',
            'placeholder-gray-400', 'bg-white', 'resize-none',
        ],
        'bold' => [
            'block text-xs font-body font-bold text-navy mb-1.5', 'text-red-500',
            'w-full border border-border rounded-lg px-4 py-2.5 text-sm font-body text-gray-800 focus:outline-none focus:ring-2 focus:ring-steel focus:border-transparent',
            'placeholder-gray-400', 'cursor-pointer', 'resize-none leading-relaxed',
        ],
        // On a navy section.
        'navy' => [
            'block font-body font-bold text-sm text-white mb-1.5', 'text-white/70',
            'w-full bg-white border border-[#aac1d7] rounded-md px-3 py-2.5 text-base font-body text-navy focus:outline-none focus-visible:outline focus-visible:outline-[3px] focus-visible:outline-offset-[3px] focus-visible:outline-white',
            '', 'cursor-pointer', 'resize-y min-h-[110px] leading-relaxed',
        ],
        // No labels: the placeholder names the field.
        'compact' => [
            null, null,
            'w-full px-4 py-2.5 rounded-lg border border-gray-300 focus:border-[#148af4] focus:ring-1 focus:ring-[#148af4] outline-none font-body text-sm text-navy',
            'placeholder-gray-400', 'bg-white', 'resize-none',
        ],
    ][$look];
    $input = $attributes->merge(['id' => $id, 'name' => $name, 'required' => (bool) $required]);
@endphp
@if ($labelClass)
<div>
    <label @if ($id) for="{{ $id }}" @endif class="{{ $labelClass }}">{{ $label }}@if ($required) <span class="{{ $starClass }}">*</span>@endif</label>
@endif
    @if ($options)
    <select {{ $input->class([$class, $selectClass]) }}>
        <option value="" @if ($look === 'steel') disabled @selected(! $value) @endif>{{ $empty }}</option>
        @foreach ($options as $key => $text)
        <option value="{{ $key }}" @selected($value === (string) $key)>{{ $text }}</option>
        @endforeach
    </select>
    @elseif ($type === 'textarea')
    <textarea {{ $input->class([$class, $textClass, $areaClass]) }} rows="{{ $rows }}" placeholder="{{ $placeholder }}">{{ $value }}</textarea>
    @else
    <input type="{{ $type }}" value="{{ $value }}" placeholder="{{ $placeholder }}" {{ $input->class([$class, $textClass]) }}>
    @endif
@if ($labelClass)
</div>
@endif
