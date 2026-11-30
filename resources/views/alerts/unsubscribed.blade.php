@extends('layouts.app')

@section('content')
<main class="shell">
    <div class="plain-page">
        <h1 class="page-title">You've been unsubscribed</h1>
        <p class="page-subtitle">You won't receive any more search alerts. You can re-enable them from your profile at any time.</p>
        <a href="{{ route('home') }}" class="btn btn--primary mt-6">Back to search</a>
    </div>
</main>
@endsection
