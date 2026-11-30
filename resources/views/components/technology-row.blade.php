@props(['item', 'max'])

@php
    $technology = $item['technology'];
    $share      = $max > 0 ? max(3, (int) round(100 * $item['offers'] / $max)) : 0;
@endphp

<div class="stack-row">
    <div class="stack-row__name">{{ $technology->name }}</div>

    <div class="stack-row__track">
        <div class="stack-row__bar" style="width: {{ $share }}%"></div>
    </div>

    <div class="stack-row__count">
        <b>{{ $item['offers'] }}</b> {{ $item['offers'] === 1 ? __('company.offer') : __('company.offers') }}
        @if($item['last_offer_at'])
            <span class="hidden sm:inline">/ {{ $item['last_offer_at']->translatedFormat('M Y') }}</span>
        @endif
    </div>
</div>
