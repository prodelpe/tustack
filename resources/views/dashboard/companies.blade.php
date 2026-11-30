@extends('layouts.app')

@section('content')
<x-dashboard-main :title="__('dashboard.my_companies')">
    <div class="border-t-2 border-ink">
    @forelse($companies as $company)
        <div class="border-b border-rule">
            <a href="{{ route('companies.show', $company) }}" class="hit-card">
                <div>
                    <p class="hit-card__name"><span class="hit-card__name-text">{{ $company->display_name }}</span></p>
                    @if($company->city || $company->province)
                        <p class="hit-card__location">{{ collect([$company->city, $company->province?->name])->filter()->unique()->implode(', ') }}</p>
                    @endif
                    @if($company->jobOffers->isNotEmpty())
                        <div class="hit-card__techs">
                            @foreach($company->jobOffers->flatMap->technologies->unique('id')->sortBy('name')->take(5) as $tech)
                                <x-tech-badge>{{ $tech->name }}</x-tech-badge>
                            @endforeach
                        </div>
                    @endif
                </div>
            </a>
        </div>
    @empty
        <div class="empty mt-6">
            <p>{{ __('dashboard.no_companies') }}</p>
            <a href="{{ route('home') }}" class="btn btn--primary mt-4">{{ __('dashboard.explore_companies') }}</a>
        </div>
    @endforelse
    </div>
</x-dashboard-main>
@endsection
