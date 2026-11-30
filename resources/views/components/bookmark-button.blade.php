@props(['company', 'isSaved' => false])

<div
    x-data="{
        saved: {{ $isSaved ? 'true' : 'false' }},
        async toggle() {
            const res = await fetch('{{ route('companies.save', $company) }}', {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json',
                },
            })
            const data = await res.json()
            this.saved = data.saved
        }
    }"
>
    <button type="button" @click="toggle" :aria-pressed="saved" class="btn">
        <svg class="h-4 w-4" :fill="saved ? 'currentColor' : 'none'" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
            <path stroke-linejoin="miter" d="M6 3h12v18l-6-3.5L6 21V3z"/>
        </svg>
        <span x-text="saved ? '{{ __('company.remove_bookmark') }}' : '{{ __('company.save_bookmark') }}'">{{ $isSaved ? __('company.remove_bookmark') : __('company.save_bookmark') }}</span>
    </button>
</div>
