@props(['type'])

@php
    $label = match($type) {
        'consultancy' => __('company.type_consultancy'),
        'recruitment' => __('company.type_recruitment'),
        default       => '',
    };
@endphp

@if($label)
    <span {{ $attributes->merge(['class' => 'type-badge']) }}>{{ $label }}</span>
@endif
