@props(['label'])
<span {{ $attributes->merge(['class' => 'query-field']) }}>
    <span class="query-field__value">{{ $label }}</span>
    <svg class="query-field__chevron" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="4" aria-hidden="true">
        <path stroke-linecap="square" d="M4 8l8 8 8-8"/>
    </svg>
</span>