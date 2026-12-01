@extends('layouts.app')

@section('title', __('seo.home_title'))
@section('description', __('seo.home_description'))

@push('schema')
<x-json-ld :data="$schema" />
@endpush

@section('content')

@if(!$meilisearchAvailable)
<main class="shell flex min-h-[60vh] items-center justify-center py-10">
    <div class="notice">
        <p class="notice__title">{{ __('home.search_unavailable') }}</p>
        <p class="notice__detail">{{ __('home.search_unavailable_detail') }}</p>
    </div>
</main>
@else
<main class="shell">
    <section class="query">
        <h1 class="query__sentence">
            @foreach(preg_split('/(:technology|:province)/', __('home.query_sentence'), -1, PREG_SPLIT_DELIM_CAPTURE) as $part)@if($part === ':technology')<x-query-field id="hero-technology" :label="__('home.query_any_technology')" />@elseif($part === ':province')<x-query-field id="hero-province" :label="__('home.query_any_province')" />@else{{ $part }}@endif@endforeach

        </h1>

        <p class="query__total">
            <b id="total-count">{{ number_format($companiesCount, 0, '', app()->getLocale() === 'en' ? ',' : '.') }}</b>
            <span id="total-caption">{{ __('home.total_caption') }}</span>
        </p>
    </section>

    <div class="viewbar">
        <x-view-switcher current="list" />
        <x-filters-trigger />

        <div id="hero-popular" class="viewbar__popular"></div>

        <div class="viewbar__tools">
            <div id="clear-filters"></div>
            @auth
            <div
                x-data="{
                    filters: { technologies: [], provinces: [], query: '' },
                    savedFilters: window.__SAVED_FILTERS__ || [],
                    get hasFilters() {
                        return this.filters.technologies.length > 0 || this.filters.provinces.length > 0 || !!this.filters.query
                    },
                    get isAlreadySaved() {
                        const current = JSON.stringify(this.filters)
                        return this.savedFilters.some(f => JSON.stringify(f) === current)
                    },
                    async save() {
                        const res = await fetch('{{ route('saved-searches.store') }}', {
                            method: 'POST',
                            headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
                            body: JSON.stringify(this.filters)
                        })
                        if (res.ok) this.savedFilters.push(JSON.parse(JSON.stringify(this.filters)))
                    }
                }"
                @search-updated.window="filters = $event.detail"
            >
                <button x-show="hasFilters && !isAlreadySaved" x-cloak @click="save" class="link">{{ __('home.create_alert') }}</button>
                <span x-show="hasFilters && isAlreadySaved" x-cloak class="font-semibold">{{ __('home.search_saved') }}</span>
            </div>
            @endauth
            <div id="sort-by" class="hidden lg:block"></div>
        </div>
    </div>

    <div class="results">
        <x-search-sidebar>
            <div class="filters__group">
                <div id="searchbox"></div>
            </div>

            <div class="filters__group lg:hidden">
                <p class="filters__title">{{ __('sidebar.sort_by') }}</p>
                <div id="sort-by-panel"></div>
            </div>
        </x-search-sidebar>

        <div class="min-w-0">
            <div id="salary-insights" class="hidden"></div>
            <div id="hits"></div>
            <div id="pagination"></div>
        </div>
    </div>
</main>
@endif

@if($highlights['combinations']->isNotEmpty())
<section class="shell">
    <div class="browse">
        <h2 class="browse__title">{{ __('home.popular_searches') }}</h2>
        <div class="browse__list">
            @foreach($highlights['combinations'] as $combination)
                <a
                    href="{{ route('landing.technology-province', ['technology' => $combination->technology, 'province' => $combination->province]) }}"
                    class="browse__link"
                >{{ $combination->technology_name }} / {{ $combination->province_name }}<b>{{ $combination->companies }}</b></a>
            @endforeach
        </div>

        <h2 class="browse__title">{{ __('home.browse_by_technology') }}</h2>
        <div class="browse__list">
            @foreach($highlights['hubs'] as $hub)
                <a href="{{ route('landing.technology', ['technology' => $hub->slug]) }}" class="browse__link">{{ $hub->name }}</a>
            @endforeach
        </div>
    </div>
</section>
@endif

@if($meilisearchAvailable)
@push('scripts')
<script>
    window.__MEILISEARCH_HOST__    = @json($meilisearchHost);
    window.__MEILISEARCH_KEY__     = @json($meilisearchKey);
    window.__SAVED_FILTERS__       = @json($savedFilters);
    window.__COMPANY_URL__         = @json(route('companies.show', ['company' => '__SLUG__']));
    window.__MAP_URL__             = @json(route('map'));
    window.__TENDENCIES_URL__      = @json(route('tendencies'));
    window.__TRACK_SEARCH_URL__    = @json(route('track-search'));
    window.__SALARY_INSIGHTS_URL__ = @json(route('salary-insights'));
    window.__IS_ADMIN__            = @json(auth()->check() && auth()->user()->is_admin);
    window.__I18N__ = {
        totalCaption:      @json(__('home.total_caption')),
        totalCaptionOne:   @json(__('home.total_caption_one')),
        queryAnyTechnology:@json(__('home.query_any_technology')),
        queryAnyProvince:  @json(__('home.query_any_province')),
        facetSearch:       @json(__('sidebar.search_placeholder')),
        offersCaption:     @json(__('home.offers_caption')),
        offerCaption:      @json(__('home.offer_caption')),
        noCompaniesFound:  @json(__('home.no_companies_found')),
        clearFilters:      @json(__('sidebar.clear_filters')),
        showMore:          @json(__('sidebar.show_more')),
        showLess:          @json(__('sidebar.show_less')),
        searchPlaceholder: @json(__('home.search_placeholder')),
        offersTracked:     @json(__('home.offers_tracked')),
        offer:             @json(__('home.offer')),
        offers:            @json(__('home.offers')),
        moreTechnologies:  @json(__('home.more_technologies')),
        anyTechnology:     @json(__('home.any_technology')),
        anyProvince:       @json(__('home.any_province')),
        severalSelected:   @json(__('home.several_selected')),
        popularTechnologies: @json(__('home.popular_technologies')),
        sortMostOffers:    @json(__('sidebar.more_offers')),
        sortRecentActivity:@json(__('sidebar.recent_activity')),
        sortNameAZ:        @json(__('sidebar.name_az')),
        consultoria:       @json(__('company.type_consultancy')),
        recruitment:       @json(__('company.type_recruitment')),
    };

</script>
@vite('resources/js/search.js')
@endpush
@endif

@endsection
