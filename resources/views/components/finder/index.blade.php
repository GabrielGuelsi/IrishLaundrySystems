{{--
    The filterable product list on the equipment category pages: filters on the left, cards on the right.

    category    equipment category, for the link of each card
    cards       see <x-finder.card> for what a card shows. A card also holds the values the filters look at:
                a text or a list, under the filter's key. "extra" => true hides it until "Show additional models".
    filters     key => ['title' => …, 'options' => value => label, or a list]. Without options they are read from
                the cards. An option no card has is left out.
                'more' puts the filter under "More filters"; 'when' is an Alpine condition to show it;
                'counts' => false leaves out the number of cards.
    groups      card groups in page order, when the cards are shown under headings ("group" of each card)
    form        anchor of the enquiry form on the page
    noun        what the total counts: "model", "range"…
    fullRange   shows the "View full product range" link

    The slot goes below the cards.
--}}
@props(['category', 'cards', 'filters', 'title', 'form', 'noun', 'empty', 'groups' => null, 'fullRange' => false, 'image' => 'h-48 lg:h-56', 'advice' => 'Request Advice', 'details' => true])
@php
    $has = fn ($card, $key, $value) => in_array((string) $value, array_map('strval', (array) ($card[$key] ?? [])), true);
    foreach ($filters as $key => &$filter) {
        $options = $filter['options'] ?? array_values(array_unique(array_merge(...array_map(fn ($c) => (array) $c[$key], $cards))));
        $options = array_is_list($options) ? array_combine($options, $options) : $options;
        $filter['options'] = [];
        foreach ($options as $value => $label) {
            $count = count(array_filter($cards, fn ($c) => empty($c['extra']) && $has($c, $key, $value)));
            if ($count || ($filter['counts'] ?? true) === false) {
                $filter['options'][] = [$value, $label, $count];
            }
        }
    }
    unset($filter);
    $more = array_filter($filters, fn ($f) => ! empty($f['more']));
    $extra = (bool) array_filter($cards, fn ($c) => ! empty($c['extra']));
    $total = count(array_filter($cards, fn ($c) => empty($c['extra'])));
    $facets = array_map(fn ($c) => array_intersect_key($c, $filters + ['group' => 1, 'extra' => 1]), $cards);
@endphp
@once
<script>
    function productFinder(keys, cards) {
        return {
            cards: cards,
            picked: Object.fromEntries(keys.map(k => [k, []])),
            extra: false,
            moreOpen: false,
            // Within a filter any ticked value is enough; every filter in use must match.
            matches(card) {
                return (this.extra || !card.extra) && keys.every(k => !this.picked[k].length || [].concat(card[k]).some(v => this.picked[k].includes(v)));
            },
            groupShown(group) { return this.cards.some(c => c.group === group && this.matches(c)); },
            get count() { return this.cards.filter(c => this.matches(c)).length; },
            clearAll() { keys.forEach(k => this.picked[k] = []); this.extra = false; },
        };
    }
</script>
@endonce
<div x-data="productFinder({{ \Illuminate\Support\Js::from(array_keys($filters)) }}, {{ \Illuminate\Support\Js::from($facets) }})"
     class="grid grid-cols-1 lg:grid-cols-[260px_1fr] gap-8 lg:gap-10 items-start">

    <aside class="lg:sticky lg:top-28 self-start border border-gray-200 rounded-xl p-5">
        <div class="flex items-center justify-between">
            <span class="font-heading font-bold text-navy text-xs uppercase tracking-[0.16em]">{{ $title }}</span>
            <button type="button" @click="clearAll()" class="font-body text-xs text-[#148af4] hover:underline">Reset all</button>
        </div>

        @foreach (array_diff_key($filters, $more) as $key => $filter)
        <div class="mt-4 pt-4 border-t border-gray-100" @isset($filter['when']) x-show="{{ $filter['when'] }}" @endisset>
            <p class="font-heading font-bold text-navy text-sm mb-3">{{ $filter['title'] }}</p>
            <x-finder.options :key-name="$key" :filter="$filter" />
        </div>
        @endforeach

        @if ($more)
        <div class="mt-4 pt-4 border-t border-gray-100">
            <button type="button" @click="moreOpen = !moreOpen" class="w-full flex items-center justify-between font-heading font-bold text-navy text-sm">
                <span>More filters</span>
                <svg class="w-4 h-4 transition-transform duration-200" :class="moreOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="m19.5 8.25-7.5 7.5-7.5-7.5"/></svg>
            </button>
            <div x-show="moreOpen" class="mt-3" style="display:none">
                @foreach ($more as $key => $filter)
                <p class="font-body font-semibold text-gray-400 text-xs uppercase tracking-wide mb-2.5">{{ $filter['title'] }}</p>
                <x-finder.options :key-name="$key" :filter="$filter" />
                @endforeach
            </div>
        </div>
        @endif

        @if ($extra)
        <div class="mt-4 pt-4 border-t border-gray-100">
            <label class="flex items-start gap-2.5 cursor-pointer group">
                <input type="checkbox" x-model="extra" class="mt-0.5 w-4 h-4 rounded border-gray-300 accent-[#148af4] cursor-pointer">
                <span class="font-body text-sm text-gray-600 group-hover:text-navy transition-colors">Show additional models (check availability)</span>
            </label>
        </div>
        @endif

        <div class="mt-4 pt-4 border-t border-gray-100 flex items-center justify-between">
            <span class="font-body text-sm text-navy font-bold" aria-live="polite"><span x-text="count">{{ $total }}</span> <span x-text="count === 1 ? '{{ $noun }}' : '{{ $noun }}s'">{{ $noun }}s</span></span>
            <button type="button" @click="clearAll()" class="font-body text-xs text-[#148af4] hover:underline">Clear filters</button>
        </div>
    </aside>

    <div>
        @foreach ($groups ?? [null] as $group)
        @php $shown = array_filter($cards, fn ($c) => $group === null || $c['group'] === $group); @endphp
        @if ($group !== null)
        <div x-show="groupShown({{ \Illuminate\Support\Js::from($group) }})" class="mb-12 last:mb-0" @if (array_filter(array_column($shown, 'extra'))) style="display:none" @endif>
            <h3 class="font-heading font-bold text-navy text-lg mb-6 pb-2 border-b border-gray-200">{{ $group }}</h3>
        @endif
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-x-6 gap-y-10">
                @foreach ($shown as $i => $card)
                <x-finder.card x-show="matches(cards[{{ $i }}])" :$card :$category :$form :$image :$advice :$details :heading="$group === null ? 'h3' : 'h4'" />
                @endforeach
            </div>
        @if ($group !== null)
        </div>
        @endif
        @endforeach

        <div x-show="count === 0" class="text-center py-16" style="display:none">
            <p class="font-body text-gray-500 text-base">{{ $empty }} <button type="button" @click="clearAll()" class="text-[#148af4] font-bold hover:underline">Clear filters</button> or <a href="{{ $form }}" class="text-[#148af4] font-bold hover:underline">talk to our team</a>.</p>
        </div>

        @if ($fullRange)
        <div class="text-center mt-12">
            <a href="{{ route('equipment') }}" class="inline-flex items-center gap-2 font-body font-bold text-[#148af4] hover:underline">
                View full product range
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3"/></svg>
            </a>
        </div>
        @endif

        {{ $slot }}
    </div>
</div>
