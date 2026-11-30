@extends('layouts.app')

@section('content')
<x-dashboard-main title="My alerts">
    <div class="channels">
        <x-alert-channel
            label="Email"
            :active="$alertsEnabled"
            :enable-route="route('alerts.enable')"
            :disable-route="route('alerts.disable')"
        >{{ $alertsEnabled ? 'Enabled' : 'Disabled' }}</x-alert-channel>

        <x-alert-channel
            label="Telegram"
            :active="$telegramConnected"
            :enable-route="route('telegram.connect')"
            :disable-route="route('telegram.disconnect')"
            :open-blank="true"
        >{{ $telegramConnected ? 'Connected' : 'Not connected' }}</x-alert-channel>
    </div>

    <div class="border-t-2 border-ink">
    @forelse($savedSearches as $search)
        <div class="list-row">
            <div>
                <p class="list-row__title">{{ $search->describe() }}</p>
                <p class="list-row__note">{{ $search->last_notified_at ? 'Last notified ' . $search->last_notified_at->diffForHumans() : 'No notifications sent yet' }}</p>
            </div>
            <div class="list-row__actions">
                <a href="{{ url('/') . ($search->filters['technologies'] || $search->filters['provinces'] || $search->filters['query'] ? '?' . http_build_query(array_filter([
                    'technologies' => implode(',', $search->filters['technologies'] ?? []) ?: null,
                    'provinces'    => implode(',', $search->filters['provinces'] ?? []) ?: null,
                    'q'            => $search->filters['query'] ?: null,
                ])) : '') }}" class="link">View results</a>
                <form method="POST" action="{{ route('saved-searches.destroy', $search) }}" class="flex items-center">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-button">Remove</button>
                </form>
            </div>
        </div>
    @empty
        <div class="empty mt-6">
            <p>You have no alerts yet.</p>
            <a href="{{ route('home') }}" class="btn btn--primary mt-4">Explore companies</a>
        </div>
    @endforelse
    </div>
</x-dashboard-main>
@endsection
