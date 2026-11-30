<footer class="site-footer">
    <div class="shell site-footer__bar">
        <nav class="site-footer__links">
            @foreach(App\Support\LegalDocument::DOCUMENTS as $document)
                <a href="{{ route('legal.' . $document) }}">{{ __('legal.' . $document . '_heading') }}</a>
            @endforeach
        </nav>

        <span>© {{ now()->year }} TuStack by <a href="https://prodelpe.com" target="_blank" rel="noopener">prodelpe.com</a></span>
    </div>
</footer>
