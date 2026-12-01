@extends('layouts.app')

@section('title', __('seo.map_title'))
@section('description', __('seo.map_description'))

@section('content')
<main class="shell">
    @if(!$meilisearchAvailable)
        <div class="flex min-h-[60vh] items-center justify-center py-10">
            <div class="notice">
                <p class="notice__title">{{ __('home.search_unavailable') }}</p>
                <p class="notice__detail">{{ __('home.search_unavailable_detail') }}</p>
            </div>
        </div>
    @else
        <div class="viewbar mt-2 border-t-0">
            <x-view-switcher current="map" />
            <x-filters-trigger />

            {{-- Outside the sidebar on purpose: inside it, the count would be
                 hidden in the filter panel on small screens. --}}
            <div class="viewbar__tools">
                <span id="stats" class="viewbar__stats"></span>
                <div id="clear-filters"></div>
            </div>
        </div>

        <div class="results">
            <x-search-sidebar />

            <div class="min-w-0">
                <div id="map" class="frame h-[60vh] min-h-[380px] w-full lg:h-[calc(100vh-14rem)]"></div>
            </div>
        </div>
    @endif
</main>

@push('scripts')
<script>
    window.__MEILISEARCH_HOST__ = @json($meilisearchHost);
    window.__MEILISEARCH_KEY__  = @json($meilisearchKey);
    window.__HOME_URL__         = @json(route('home'));
    window.__TENDENCIES_URL__   = @json(route('tendencies'));
    window.__COMPANY_URL__      = @json(route('companies.show', ['company' => '__SLUG__']));
    window.__I18N__ = {
        facetSearch:    @json(__('sidebar.search_placeholder')),
        showMore:       @json(__('sidebar.show_more')),
        showLess:       @json(__('sidebar.show_less')),
        clearFilters:   @json(__('sidebar.clear_filters')),
        companiesOnMap: @json(__('sidebar.companies_on_map')),
    };
</script>
@vite('resources/js/map.js')
@endpush
@endsection
