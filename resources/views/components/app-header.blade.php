<header class="site-header">
    <div x-data="navMenu" class="shell">

        <div class="site-header__bar">
            <x-application-logo />

            {{ $slot }}

            <nav class="site-nav">
                <x-locale-switcher />

                @auth
                    <a href="{{ route('dashboard') }}" class="site-nav__link">{{ Auth::user()->name }}</a>
                    <form method="POST" action="{{ route('logout') }}" class="flex items-center">
                        @csrf
                        <button type="submit" class="btn">{{ __('nav.logout') }}</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="site-nav__link">{{ __('nav.login') }}</a>
                    <a href="{{ route('register') }}" class="btn btn--primary">{{ __('nav.register') }}</a>
                @endauth
            </nav>

            <button
                type="button"
                @click="toggle()"
                :aria-expanded="open"
                aria-label="{{ __('nav.menu') }}"
                class="site-header__menu"
            >
                <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="square" d="M4 7h16M4 12h16M4 17h16"/>
                </svg>
            </button>
        </div>

        {{-- Slides in from the right, mirroring the filters panel on the left so
             navigation and filtering never come from the same edge. The links are
             duplicated rather than moved because they carry no state, unlike the
             search facets, which must exist exactly once on the page. --}}
        <template x-teleport="body">
        <div class="sm:hidden">
        <div
            x-show="open"
            x-cloak
            x-transition.opacity
            @click="close()"
            class="fixed inset-0 z-40 bg-black/60"
            aria-hidden="true"
        ></div>

        <div
            :class="open ? 'translate-x-0' : 'translate-x-full'"
            class="panel fixed inset-y-0 right-0 z-50 w-[78%] max-w-xs space-y-3 overflow-y-auto border-l-2 border-ink transition-transform duration-200"
        >
            <div class="panel__head">
                <p>{{ __('nav.menu') }}</p>
                <button type="button" @click="close()" aria-label="{{ __('nav.close_menu') }}">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="square" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            @auth
                <a href="{{ route('dashboard') }}" class="btn btn--block">{{ __('nav.dashboard') }}</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn--block">{{ __('nav.logout') }}</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn--block">{{ __('nav.login') }}</a>
                <a href="{{ route('register') }}" class="btn btn--primary btn--block">{{ __('nav.register') }}</a>
            @endauth

            <x-locale-switcher class="justify-center border-t border-rule pt-5" />
        </div>
        </div>
        </template>
    </div>
</header>
