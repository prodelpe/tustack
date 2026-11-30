@props(['offer'])

@php
    $isRecent = $offer->published_at && $offer->published_at->diffInDays(now()) <= 60;
@endphp

<article class="offer-row">
    <div class="min-w-0">
        <h3 class="offer-row__title">{{ $offer->title }}</h3>
        <div class="offer-row__meta">
            @if($offer->published_at)
                <span>{{ $offer->published_at->translatedFormat('d M Y') }}</span>
            @endif
            <span>{{ ucfirst($offer->source->value) }}</span>
            @if($offer->salary_min || $offer->salary_max)
                <span class="offer-row__salary">
                    {{ $offer->salary_min ? round($offer->salary_min / 1000) . 'k' : '' }}
                    {{ $offer->salary_min && $offer->salary_max ? '–' : '' }}
                    {{ $offer->salary_max ? round($offer->salary_max / 1000) . 'k' : '' }} €
                </span>
            @endif
        </div>
        @if($offer->description)
            <p class="offer-row__text line-clamp-2">{{ html_entity_decode(strip_tags($offer->description), ENT_QUOTES | ENT_HTML5) }}</p>
        @endif
    </div>
    @if($isRecent)
        <x-outline-button :href="$offer->url" target="_blank" rel="noopener noreferrer" :title="__('company.apply_on', ['source' => ucfirst($offer->source->value)])" :aria-label="__('company.apply_on', ['source' => ucfirst($offer->source->value)])" class="shrink-0 p-2">
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                <path stroke-linecap="square" d="M10 6H5v13h13v-5M14 4h6v6M20 4l-9 9"/>
            </svg>
        </x-outline-button>
    @endif
</article>
