@props(['current' => 'list'])

@php
    $views = [
        'list'   => ['id' => 'list-link',   'url' => route('home'),       'label' => __('nav.view_list')],
        'map'    => ['id' => 'map-link',    'url' => route('map'),        'label' => __('nav.view_map')],
        'trends' => ['id' => 'trends-link', 'url' => route('tendencies'), 'label' => __('nav.view_trends')],
    ];
@endphp

{{--
    Three ways of looking at the same search, not general navigation — which is
    why it sits next to the results. The ids are the ones the search scripts
    rewrite on every render so each link carries the active filters.
--}}
<nav class="views">
    @foreach($views as $key => $view)
        @if($key === $current)
            <span aria-current="page" class="views__item">{{ $view['label'] }}</span>
        @else
            <a id="{{ $view['id'] }}" href="{{ $view['url'] }}" class="views__item">{{ $view['label'] }}</a>
        @endif
    @endforeach
</nav>
