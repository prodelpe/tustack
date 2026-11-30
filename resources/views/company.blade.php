@extends('layouts.app')

@section('title', $seoTitle)
@section('description', $seoDescription)

@push('schema')
<x-json-ld :data="$schema" />
@endpush

@section('content')

<main class="shell">

    <x-breadcrumbs :trail="$breadcrumbs" />

    <header class="company-head">
        <div>
            <h1 class="company-head__name">
                {{ $company->display_name }}
                @if($company->sector === 'it_consulting')
                    <x-company-type-badge type="consultancy" />
                @elseif($company->sector === 'recruitment')
                    <x-company-type-badge type="recruitment" />
                @endif
            </h1>

            <div class="company-head__meta">
                @if($company->city || $company->province)
                    <span>{{ collect([$company->city, $company->province?->name])->filter()->unique()->implode(', ') }}</span>
                @endif
                @if($company->sector && $sectorLabel = config("sectors.{$company->sector}." . app()->getLocale()) ?? config("sectors.{$company->sector}.es"))
                    <span>{{ $sectorLabel }}</span>
                @endif
                @if($company->employees)
                    <span>{{ __('company.employees', ['count' => $company->employees]) }}</span>
                @endif
                @if($company->website)
                    <a href="{{ $company->website }}" target="_blank" rel="noopener noreferrer" class="link">{{ parse_url($company->website, PHP_URL_HOST) }}</a>
                @endif
            </div>
        </div>

        <p class="company-head__figures">
            <b>{{ $activeOffers }}</b>
            <span>
                {{ $activeOffers === 1 ? __('home.offer_caption') : __('home.offers_caption') }}<br>
                {{ $jobOffers->total() }} {{ __('home.offers_historic') }}
            </span>
        </p>
    </header>

    @php
        $description = $company->description
            ? ($company->description[app()->getLocale()]
                ?? $company->description['es']
                ?? $company->description['en']
                ?? collect($company->description)->filter()->first())
            : null;
    @endphp

    <div class="company-about">
        @if($description)
            <p class="company-about__text">{{ $description }}</p>
        @endif

        @auth
            <x-bookmark-button :company="$company" :is-saved="$isSaved" />
        @endauth
    </div>

    @php
        $visible = $stack->take(8);
        $folded  = $stack->skip(8);
        $busiest = $stack->max('offers') ?? 0;
    @endphp

    <section class="section">
        <h2 class="section__title">{{ $company->sector === 'recruitment' ? __('company.tech_stack_recruiter') : __('company.tech_stack') }}</h2>

        @if($stack->isNotEmpty())
            <p class="section__hint">{{ __('company.stack_hint') }}</p>

            <div class="section__body">
                @foreach($visible as $item)
                    <x-technology-row :item="$item" :max="$busiest" />
                @endforeach

                @if($folded->isNotEmpty())
                    <details class="stack-more">
                        <summary>{{ __('company.more_technologies', ['count' => $folded->count()]) }}</summary>
                        @foreach($folded as $item)
                            <x-technology-row :item="$item" :max="$busiest" />
                        @endforeach
                    </details>
                @endif
            </div>
        @else
            <p class="section__hint">{{ __('company.no_stack') }}</p>
        @endif

        @if($salary)
            <x-salary-badge :salary="$salary" />
        @endif
    </section>

    <section class="section">
        <h2 class="section__title">{{ __('company.job_offers') }}<span>{{ $jobOffers->total() }}</span></h2>

        <div class="section__body">
            @forelse($jobOffers as $offer)
                <x-job-offer-row :offer="$offer" />
            @empty
                <p class="section__hint">{{ __('company.no_positions') }}</p>
            @endforelse

            {{ $jobOffers->links('partials.pager') }}
        </div>
    </section>

    @if($similarCompanies->isNotEmpty())
        <section class="section">
            <h2 class="section__title">{{ __('company.similar_companies') }}</h2>

            <div class="section__body mini-cards">
                @foreach($similarCompanies as $similar)
                    <a href="{{ route('companies.show', $similar) }}" class="mini-card">
                        <p class="mini-card__name">
                            <span class="mini-card__name-text">{{ $similar->display_name }}</span>
                            @if($similar->sector === 'it_consulting')
                                <x-company-type-badge type="consultancy" />
                            @elseif($similar->sector === 'recruitment')
                                <x-company-type-badge type="recruitment" />
                            @endif
                        </p>
                        @if($similar->city || $similar->province)
                            <p class="mini-card__place">{{ collect([$similar->city, $similar->province?->name])->filter()->unique()->implode(', ') }}</p>
                        @endif
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    @if(! empty($landings))
        <section class="section">
            <h2 class="section__title">{{ __('landing.company_landings') }}</h2>

            <div class="section__body browse__list">
                @foreach($landings as $landing)
                    <a href="{{ $landing['url'] }}" class="browse__link">{{ $landing['label'] }}</a>
                @endforeach
            </div>
        </section>
    @endif

</main>

@endsection
