<footer class="site-footer">
    <div class="shell site-footer__bar">
        <nav class="site-footer__links">
            @foreach(App\Support\LegalDocument::DOCUMENTS as $document)
                <a href="{{ route('legal.' . $document) }}">{{ __('legal.' . $document . '_heading') }}</a>
            @endforeach
        </nav>

        <div x-data="themeToggle" class="theme-switcher" role="group" aria-label="{{ __('nav.theme') }}">
            @foreach(['system', 'light', 'dark'] as $option)
                <button type="button" @click="setTheme('{{ $option }}')" :aria-pressed="theme === '{{ $option }}'">{{ __('nav.theme_' . $option) }}</button>
            @endforeach
        </div>

        <span>© {{ now()->year }} TuStack by <a href="https://prodelpe.com" target="_blank" rel="noopener">prodelpe.com</a></span>
    </div>
</footer>
