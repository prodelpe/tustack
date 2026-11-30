@props(['href' => null])

@if($href)
<a href="{{ $href }}" {{ $attributes->merge(['class' => 'inline-flex items-center rounded-[4px] border-2 border-ink bg-paper text-ink transition hover:bg-ink hover:text-paper']) }}>
    {{ $slot }}
</a>
@else
<button {{ $attributes->merge(['class' => 'inline-flex items-center rounded-[4px] border-2 border-ink bg-paper text-ink transition hover:bg-ink hover:text-paper']) }}>
    {{ $slot }}
</button>
@endif
