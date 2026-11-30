@props(['trail' => []])

@if(count($trail) > 1)
    <nav aria-label="{{ __('nav.breadcrumb') }}" class="breadcrumbs">
        <ol>
            @foreach($trail as $index => $crumb)
                <li>
                    @if($index > 0)
                        <span aria-hidden="true">/</span>
                    @endif

                    @if($loop->last)
                        <span aria-current="page">{{ $crumb['label'] }}</span>
                    @else
                        <a href="{{ $crumb['url'] }}">{{ $crumb['label'] }}</a>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
@endif
