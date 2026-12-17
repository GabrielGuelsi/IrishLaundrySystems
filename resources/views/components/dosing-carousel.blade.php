{{--
    The Electrolux dosing carousel (Multisave, DOSAVE, JETSAVE…) on the washer and sector pages.

    products    name, label, body, img, and optionally scene (photo on the left) and logos (clarusvibe, compasspro)
    reveal      fades in on scroll
    The other props are the classes that differ from page to page:
    panel (padding of the right column), tabs (tab bar), row (when copy and unit image sit side by side),
    logos (spacing of the logos), unit (size of the unit image), inset (arrows inside the edge on mobile).
--}}
@props([
    'products',
    'reveal' => true,
    'panel' => 'p-6 sm:p-8 lg:p-10',
    'tabs' => 'flex gap-1 border-b border-gray-100 mb-6 overflow-x-auto',
    'row' => 'sm:flex-row',
    'logos' => 'gap-x-8 gap-y-3',
    'unit' => 'w-full max-w-[220px] sm:max-w-none sm:w-56 lg:w-80 mx-auto',
    'inset' => false,
])
<div
    x-data="{
        active: 0,
        count: {{ count($products) }},
        timer: null,
        next()  { this.active = (this.active + 1) % this.count; this.restart(); },
        prev()  { this.active = (this.active - 1 + this.count) % this.count; this.restart(); },
        go(i)   { this.active = i; this.restart(); },
        restart() { clearInterval(this.timer); this.timer = setInterval(() => this.next(), 5000); },
    }"
    x-init="timer = setInterval(() => next(), 5000)"
    class="relative{{ $reveal ? ' reveal' : '' }}"
>
    {{-- Slides --}}
    <div class="grid [&>*]:[grid-area:1/1]">
        @foreach($products as $i => $p)
        <div
            class="transition-opacity duration-500"
            :class="active === {{ $i }} ? 'opacity-100' : 'opacity-0 pointer-events-none'"
        >
            <div class="grid grid-cols-1 lg:grid-cols-12" style="min-height:340px;">

                {{-- Left: context photo --}}
                <div class="lg:col-span-3 overflow-hidden pt-8 lg:pt-10" style="align-self:start;">
                    <img src="{{ $p['scene'] ?? '/images/shared/Laundry-Double-Banner-965x965-1.webp' }}"
                         alt="Electrolux Professional laundry equipment"
                         class="w-full object-cover object-center" style="height:260px;">
                </div>

                {{-- Right: tabs, description and unit image --}}
                <div class="lg:col-span-9 flex flex-col justify-between {{ $panel }}">

                    <div class="{{ $tabs }}">
                        @foreach($products as $j => $tab)
                        <button @click="go({{ $j }})"
                                :class="active === {{ $j }} ? 'border-b-2 border-navy text-navy font-bold' : 'text-gray-400 hover:text-navy'"
                                class="font-heading text-sm pb-3 pr-6 transition-colors whitespace-nowrap">
                            {{ $tab['name'] }}
                        </button>
                        @endforeach
                    </div>

                    <div class="flex flex-col {{ $row }} gap-6 items-start flex-1">
                        <div class="flex-1">
                            <p class="font-body font-bold text-[#148af4] text-sm mb-2">{{ $p['label'] }}</p>
                            <p class="font-body text-gray-600 text-base leading-relaxed mb-5">{{ $p['body'] }}</p>
                            <div class="flex flex-wrap items-center {{ $logos }}">
                                @if(in_array('clarusvibe', $p['logos'] ?? []))
                                <img src="/images/shared/clarusvibeicon.webp" alt="ClarusVibe" class="h-12 w-auto object-contain opacity-80">
                                @endif
                                @if(in_array('compasspro', $p['logos'] ?? []))
                                <img src="/images/shared/Compass-Pro_1-300x88.webp" alt="CompassPro" class="h-12 w-auto object-contain opacity-80">
                                @endif
                            </div>
                        </div>

                        <div class="flex-shrink-0 {{ $unit }} flex items-center justify-center">
                            <img src="{{ $p['img'] }}" alt="{{ $p['name'] }}"
                                 class="w-full h-auto object-contain">
                        </div>
                    </div>

                </div>

            </div>
        </div>
        @endforeach
    </div>

    {{-- Prev / Next buttons --}}
    <button @click="prev()"
            class="absolute left-0 top-1/2 -translate-y-1/2 {{ $inset ? 'translate-x-1' : '-translate-x-2' }} lg:-translate-x-14 w-10 h-10 rounded-full bg-white border border-navy/15 shadow text-navy hover:bg-navy hover:text-white transition-colors flex items-center justify-center z-10">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/></svg>
    </button>
    <button @click="next()"
            class="absolute right-0 top-1/2 -translate-y-1/2 {{ $inset ? '-translate-x-1' : 'translate-x-2' }} lg:translate-x-14 w-10 h-10 rounded-full bg-white border border-navy/15 shadow text-navy hover:bg-navy hover:text-white transition-colors flex items-center justify-center z-10">
        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
    </button>

    {{-- Dot navigation --}}
    <div class="flex items-center justify-center gap-2 mt-3">
        @foreach($products as $i => $p)
        <button
            @click="go({{ $i }})"
            :class="active === {{ $i }} ? 'bg-[#148af4] w-6' : 'bg-navy/20 hover:bg-navy/40 w-2'"
            class="h-2 rounded-full transition-all duration-300">
        </button>
        @endforeach
    </div>
</div>
