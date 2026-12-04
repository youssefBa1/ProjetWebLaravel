<header class="border-b border-stone-200 bg-white">
    <nav class="mx-auto flex max-w-5xl items-center justify-between px-6 py-4">
        <a href="{{ route('page.home') }}" class="text-xl font-semibold tracking-tight">
            {{ config('app.name') }}
        </a>

        <div class="flex items-center gap-5">
        <a href="{{ route('page.home') }}"
           class="{{ request()->routeIs('page.home') ? 'font-semibold text-amber-700' : 'text-stone-600' }}">
            Accueil
        </a>
        @auth
            <a href="{{ route('account.edit') }}" class="text-stone-600">Mon compte</a>
            @can('admin.access')
                <a href="{{ route('admin.dashboard') }}" class="text-stone-600">Administration</a>
            @endcan
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-stone-600">Déconnexion</button>
            </form>
        @else
            <a href="{{ route('login') }}" class="text-stone-600">Connexion</a>
            <a href="{{ route('register') }}" class="text-stone-600">Créer un compte</a>
        @endauth
        </div>
    </nav>
</header>
