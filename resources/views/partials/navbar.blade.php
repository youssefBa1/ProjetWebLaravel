<header class="border-b border-stone-200 bg-white">
    <nav class="mx-auto flex max-w-5xl items-center justify-between px-6 py-4">
        <a href="{{ route('page.home') }}" class="text-xl font-semibold tracking-tight">
            {{ config('app.name') }}
        </a>

        <a href="{{ route('page.home') }}"
           class="{{ request()->routeIs('page.home') ? 'font-semibold text-amber-700' : 'text-stone-600' }}">
            Accueil
        </a>
    </nav>
</header>
