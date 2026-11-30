<div {{ $attributes->merge(['class' => 'locale-switcher']) }}>
    @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
        <a
            href="{{ LaravelLocalization::getLocalizedURL($localeCode) }}"
            hreflang="{{ $localeCode }}"
            @if(app()->getLocale() === $localeCode) aria-current="true" @endif
        >{{ strtoupper($localeCode) }}</a>
    @endforeach
</div>
