@props(['status'])

@if($status)
    <div {{ $attributes->merge(['class' => 'status-note']) }}>
        {{ $status }}
    </div>
@endif
