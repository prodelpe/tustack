@props([
    'label',
    'active',
    'enableRoute',
    'disableRoute',
    'openBlank' => false,
])

<div class="channel {{ $active ? 'channel--on' : '' }}">
    <div>
        <p class="channel__label">{{ $label }}</p>
        <p class="channel__state">{{ $slot }}</p>
    </div>

    <form method="POST" action="{{ $active ? $disableRoute : $enableRoute }}" @if(! $active && $openBlank) target="_blank" @endif>
        @csrf
        <button type="submit" class="btn">{{ $active ? __('dashboard.disable') : __('dashboard.enable') }}</button>
    </form>
</div>
