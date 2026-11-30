@extends('layouts.app')

@section('title', $seoTitle)
@section('description', $seoDescription)

@section('content')
<main class="shell">
    <x-breadcrumbs :trail="$breadcrumbs" />

    <article class="legal-prose mt-8">
        {!! $body !!}
    </article>

    <p class="section section__hint">{{ __('legal.updated_at', ['date' => $updatedAt->isoFormat('LL')]) }}</p>
</main>
@endsection
