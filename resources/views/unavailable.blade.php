<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    @include('partials.theme')
    <title>TuStack — {{ __('errors.503_title') }}</title>
    <link rel="preload" href="/fonts/overpass-latin.woff2" as="font" type="font/woff2" crossorigin>
    @vite(['resources/css/app.css'])
</head>
<body class="antialiased">
    <div class="auth">
        <span class="site-logo">Tu<span>Stack</span></span>

        <div class="auth__card">
            <h1 class="notice__title">{{ __('errors.503_title') }}</h1>
            <p class="notice__detail">{{ __('errors.503_detail') }}</p>
        </div>

        <p class="prose-note mt-6">
            © {{ now()->year }} TuStack by <a href="https://prodelpe.com" target="_blank" rel="noopener" class="link">prodelpe.com</a>
        </p>
    </div>
</body>
</html>
