@extends('layouts.app')

@section('title', __('seo.tendencies_title'))
@section('description', __('seo.tendencies_description'))

@section('content')

<main class="shell">

    @if(!$meilisearchAvailable)
        <div class="flex min-h-[60vh] items-center justify-center py-10">
            <div class="notice">
                <p class="notice__title">{{ __('tendencies.unavailable') }}</p>
                <p class="notice__detail">{{ __('home.search_unavailable_detail') }}</p>
            </div>
        </div>
    @else
        <div class="viewbar mt-2 border-t-0">
            <x-view-switcher current="trends" />
            <x-filters-trigger />

            <div class="viewbar__tools">
                <div id="clear-filters"></div>
            </div>
        </div>

        <div class="results">
            <x-search-sidebar :showConsultancyFilter="false" :showProvinces="false" />

            <div class="min-w-0">
                <h1 class="page-title">{{ __('tendencies.title') }}</h1>
                <p class="page-subtitle">{{ __('tendencies.subtitle') }}</p>

                <div class="frame mt-6 p-4 sm:p-6">
                    <div class="relative h-[320px] sm:h-[400px] lg:h-[460px]">
                        <canvas id="trends-chart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    @endif

</main>

@push('scripts')
<script>
    window.__MEILISEARCH_HOST__    = @json($meilisearchHost);
    window.__MEILISEARCH_KEY__     = @json($meilisearchKey);
    window.__TENDENCY_DATA_URL__   = @json(route('tendency-data'));
    window.__HOME_URL__            = @json(route('home'));
    window.__MAP_URL__             = @json(route('map'));
    window.__I18N__ = {
        facetSearch:  @json(__('sidebar.search_placeholder')),
        showMore:     @json(__('sidebar.show_more')),
        showLess:     @json(__('sidebar.show_less')),
        clearFilters: @json(__('sidebar.clear_filters')),
    };
</script>
@vite('resources/js/trends.js')
@endpush

@endsection
