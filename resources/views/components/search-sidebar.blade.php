@props(['slot' => '', 'showProvinces' => true, 'showConsultancyFilter' => true])

{{--
    One sidebar for every screen size: below lg it slides in as a panel, from lg
    up it is a plain column. The filter widgets mount into #filter-technologies
    and #filter-provinces, so the element must stay in the DOM at all times —
    that is why it moves with a transform instead of being shown and hidden.
--}}
<div x-data="filterPanel">

    <button type="button" @click="toggle()" class="btn btn--block mb-5 lg:hidden">
        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
            <path stroke-linecap="square" d="M3 5h18M6 12h12M10 19h4"/>
        </svg>
        {{ __('sidebar.filters') }}
        <span x-show="count > 0" x-cloak x-text="'(' + count + ')'"></span>
    </button>

    <div
        x-show="open"
        x-cloak
        x-transition.opacity
        @click="close()"
        class="fixed inset-0 z-30 bg-black/60 lg:hidden"
        aria-hidden="true"
    ></div>

    <aside
        :class="open ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        class="panel fixed inset-y-0 left-0 z-40 w-[86%] max-w-xs overflow-y-auto border-r-2 border-ink transition-transform duration-200 lg:static lg:z-auto lg:w-auto lg:max-w-none lg:overflow-visible lg:border-0 lg:p-0"
    >
        <div class="panel__head lg:hidden">
            <p>{{ __('sidebar.filters') }}</p>
            <button type="button" @click="close()" aria-label="{{ __('sidebar.close_filters') }}">
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="square" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{ $slot }}

        @if($showConsultancyFilter)
        <div class="filters__group">
            <label class="filters__check">
                <input type="checkbox" id="exclude-consultancies">
                {{ __('sidebar.exclude_consultancies') }}
            </label>
            <label class="filters__check">
                <input type="checkbox" id="exclude-recruitment">
                {{ __('sidebar.exclude_recruitment') }}
            </label>
        </div>
        @endif

        <div class="filters__group">
            <p class="filters__title">{{ __('sidebar.technologies') }}</p>
            <div id="filter-technologies" class="lg:min-h-[400px]"></div>
        </div>

        @if($showProvinces)
        <div class="filters__group">
            <p class="filters__title">{{ __('sidebar.province') }}</p>
            <div id="filter-provinces" class="lg:min-h-[400px]"></div>
        </div>
        @endif

        <button type="button" @click="close()" class="btn btn--primary btn--block lg:hidden">{{ __('sidebar.show_results') }}</button>
    </aside>
</div>
