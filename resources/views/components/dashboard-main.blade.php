@props(['title'])

<main class="shell dash">
    <x-dashboard-aside />

    <div class="min-w-0">
        <h1 class="page-title mb-6">{{ $title }}</h1>
        {{ $slot }}
    </div>
</main>
