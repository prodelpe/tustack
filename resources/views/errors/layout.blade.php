<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex">
    @include('partials.theme')
    <title>@yield('code') · TuStack</title>
    <link rel="preload" href="/fonts/overpass-latin.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="icon" href="/favicon.ico" sizes="32x32">
    <link rel="icon" href="/favicon.svg" type="image/svg+xml">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-full flex-col antialiased">
    @hasSection('standalone')
        <header class="site-header">
            <div class="shell site-header__bar">
                <a href="{{ url('/') }}" class="site-logo">Tu<span>Stack</span></a>
            </div>
        </header>
    @else
        <x-app-header />
    @endif

    <main class="shell error-page">
        <p class="error-page__code">@yield('code')</p>
        <h1 class="page-title">{{ __('errors.' . trim($__env->yieldContent('code')) . '_title') }}</h1>
        <p class="page-subtitle">{{ __('errors.' . trim($__env->yieldContent('code')) . '_detail') }}</p>
        <a href="{{ url('/') }}" class="btn btn--primary mt-8">{{ __('errors.back_home') }}</a>
    </main>

    @hasSection('standalone')
        <footer class="site-footer mt-0">
            <div class="shell site-footer__bar">
                <span>© {{ now()->year }} TuStack by <a href="https://prodelpe.com" target="_blank" rel="noopener">prodelpe.com</a></span>
            </div>
        </footer>
    @else
        <x-app-footer />
    @endif
</body>
</html>
