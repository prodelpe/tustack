<button
    type="button"
    x-data="{ count: 0 }"
    @search-updated.window="count = ($event.detail.technologies ?? []).length + ($event.detail.provinces ?? []).length + ($event.detail.query ? 1 : 0)"
    @click="$dispatch('toggle-filters')"
    class="btn viewbar__filters"
>
    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
        <path stroke-linecap="square" d="M3 5h18M6 12h12M10 19h4"/>
    </svg>
    {{ __('sidebar.filters') }}
    <span x-show="count > 0" x-cloak x-text="'(' + count + ')'"></span>
</button>
