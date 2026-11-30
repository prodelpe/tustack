<aside>
    <nav class="dash__nav">
        <a href="{{ route('dashboard') }}" class="dash__link" @if(request()->routeIs('dashboard')) aria-current="page" @endif>My alerts</a>
        <a href="{{ route('dashboard.companies') }}" class="dash__link" @if(request()->routeIs('dashboard.companies')) aria-current="page" @endif>My companies</a>
    </nav>
</aside>
