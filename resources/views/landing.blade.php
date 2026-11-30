@extends('layouts.app')

@php
    $location = $province?->name ?? __('landing.country');
    $replacements = [
        'technology' => $technology->name,
        'location'   => $location,
        'count'      => $stats['companies'],
        'offers'     => $stats['offers'],
    ];
@endphp

@section('title', __('landing.meta_title', $replacements))
@section('description', __('landing.meta_description', $replacements))

@push('schema')
<x-json-ld :data="$schema" />
@endpush

@section('content')
<main class="shell">

    <x-breadcrumbs :trail="$breadcrumbs" />

    <header class="company-head">
        <div>
            <h1 class="page-title">{{ $heading }}</h1>

            <p class="company-about__text mt-4 text-muted">
                {{ __('landing.intro', $replacements) }}
                @if($stats['avg_salary'])
                    {{ __('landing.intro_salary', ['salary' => number_format($stats['avg_salary'], 0, ',', '.')]) }}
                @endif
            </p>

            <a href="{{ $searchUrl }}" class="btn btn--primary mt-6">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                    <path stroke-linecap="square" d="M20 20l-5-5m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                {{ __('landing.search_cta') }}
            </a>
        </div>
    </header>

    <section class="section mt-0">
        <h2 class="section__title">{{ __('landing.companies_heading') }}<span>{{ $stats['companies'] }}</span></h2>

        <div class="section__body">
            @foreach($companies as $company)
                <div class="border-b border-rule">
                <a href="{{ route('companies.show', $company) }}" class="hit-card">
                    <div>
                        <h3 class="hit-card__name"><span class="hit-card__name-text">{{ $company->display_name }}</span></h3>
                        @if($company->city || $company->province)
                            <p class="hit-card__location">{{ collect([$company->city, $company->province?->name])->filter()->unique()->join(', ') }}</p>
                        @endif
                    </div>
                    <p class="hit-card__offers{{ $company->active_job_offers_count ? '' : ' hit-card__offers--none' }}">
                        <b>{{ $company->active_job_offers_count }}</b>
                        <span>{{ $company->active_job_offers_count === 1 ? __('home.offer_caption') : __('home.offers_caption') }}</span>
                    </p>
                </a>
                </div>
            @endforeach

            @if($stats['companies'] > $companies->count())
                <p class="section__hint mt-4">{{ __('landing.truncated', ['shown' => $companies->count(), 'total' => $stats['companies']]) }}</p>
            @endif
        </div>
    </section>

    @if($otherProvinces->isNotEmpty())
        <section class="section">
            <h2 class="section__title">{{ __('landing.other_provinces', ['technology' => $technology->name]) }}</h2>

            <div class="section__body browse__list">
                @foreach($otherProvinces as $other)
                    <a
                        href="{{ route('landing.technology-province', ['technology' => $technology, 'province' => $other]) }}"
                        class="browse__link"
                    >{{ $other->name }}<b>{{ $other->companies_count }}</b></a>
                @endforeach
            </div>
        </section>
    @endif

    @if($otherTechnologies->isNotEmpty())
        <section class="section">
            <h2 class="section__title">{{ __('landing.other_technologies', ['location' => $location]) }}</h2>

            <div class="section__body browse__list">
                @foreach($otherTechnologies as $other)
                    <a
                        href="{{ route('landing.technology-province', ['technology' => $other, 'province' => $province]) }}"
                        class="browse__link"
                    >{{ $other->name }}<b>{{ $other->companies_count }}</b></a>
                @endforeach
            </div>
        </section>
    @endif

</main>
@endsection
