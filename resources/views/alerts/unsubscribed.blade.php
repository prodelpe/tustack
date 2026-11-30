@extends('layouts.app')

@section('content')
<main class="shell">
    <div class="plain-page">
        <h1 class="page-title">{{ __('dashboard.unsubscribed_title') }}</h1>
        <p class="page-subtitle">{{ __('dashboard.unsubscribed_detail') }}</p>
        <a href="{{ route('home') }}" class="btn btn--primary mt-6">{{ __('dashboard.back_to_search') }}</a>
    </div>
</main>
@endsection
