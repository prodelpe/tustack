@extends('layouts.app')

@section('content')
<x-dashboard-main :title="__('dashboard.my_alerts')">
    <div class="channels">
        <x-alert-channel
            :label="__('dashboard.channel_email')"
            :active="$alertsEnabled"
            :enable-route="route('alerts.enable')"
            :disable-route="route('alerts.disable')"
        >{{ $alertsEnabled ? __('dashboard.enabled') : __('dashboard.disabled') }}</x-alert-channel>

        <x-alert-channel
            :label="__('dashboard.channel_telegram')"
            :active="$telegramConnected"
            :enable-route="route('telegram.connect')"
            :disable-route="route('telegram.disconnect')"
            :open-blank="true"
        >{{ $telegramConnected ? __('dashboard.connected') : __('dashboard.not_connected') }}</x-alert-channel>
    </div>

    <div class="border-t-2 border-ink">
    @forelse($savedSearches as $search)
        <div class="list-row">
            <div>
                <p class="list-row__title">{{ $search->describe() }}</p>
                <p class="list-row__note">{{ $search->last_notified_at ? __('dashboard.last_notified', ['time' => $search->last_notified_at->diffForHumans()]) : __('dashboard.never_notified') }}</p>
            </div>
            <div class="list-row__actions">
                <a href="{{ route('home', array_filter(['tech' => $search->filters['technologies'] ?? [], 'prov' => $search->filters['provinces'] ?? [], 'q' => $search->filters['query'] ?? null])) }}" class="link">{{ __('dashboard.view_results') }}</a>
                <form method="POST" action="{{ route('saved-searches.destroy', $search) }}" class="flex items-center">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-button">{{ __('dashboard.remove') }}</button>
                </form>
            </div>
        </div>
    @empty
        <div class="empty mt-6">
            <p>{{ __('dashboard.no_alerts') }}</p>
            <a href="{{ route('home') }}" class="btn btn--primary mt-4">{{ __('dashboard.explore_companies') }}</a>
        </div>
    @endforelse
    </div>
</x-dashboard-main>
@endsection
