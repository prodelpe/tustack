<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    @include('partials.theme')
    <title>TuStack — Coming soon</title>
    <link rel="preload" href="/fonts/overpass-latin.woff2" as="font" type="font/woff2" crossorigin>
    @vite(['resources/css/app.css'])
</head>
<body class="antialiased">
    <div class="auth">
        <span class="site-logo">Tu<span>Stack</span></span>

        <div class="auth__card">
            <h1 class="notice__title">We'll be right back</h1>
            <p class="notice__detail">TuStack is temporarily unavailable. We're working on it and will be back soon.</p>
        </div>

        <p class="prose-note mt-6">
            © {{ now()->year }} TuStack by <a href="https://prodelpe.com" target="_blank" rel="noopener" class="link">prodelpe.com</a>
        </p>
    </div>
</body>
</html>
