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
        <a href="{{ route('media.movie.index') }}" class="{{ request()->routeIs('media.movie.index') || (request()->routeIs('media.show') && request('type') === 'movie') ? 'font-semibold text-amber-700' : 'text-stone-600' }}">Films</a>
        <a href="{{ route('media.tv.index') }}" class="{{ request()->routeIs('media.tv.index') || (request()->routeIs('media.show') && request('type') === 'tv_show') ? 'font-semibold text-amber-700' : 'text-stone-600' }}">Séries</a>
        <a href="{{ route('media.album.index') }}" class="{{ request()->routeIs('media.album.index') || (request()->routeIs('media.show') && request('type') === 'album') ? 'font-semibold text-amber-700' : 'text-stone-600' }}">Albums</a>
        <a href="{{ route('media.search') }}" class="{{ request()->routeIs('media.search') ? 'font-semibold text-amber-700' : 'text-stone-600' }}">Recherche</a>
        <a href="{{ route('shop.index') }}" class="{{ request()->routeIs('shop.*') ? 'font-semibold text-amber-700' : 'text-stone-600' }}">Boutique</a>
        @auth
            <a href="{{ route('cart.show') }}" class="{{ request()->routeIs('cart.*') ? 'font-semibold text-amber-700' : 'text-stone-600' }}">Panier</a>
            <a href="{{ route('profile.show') }}" class="{{ request()->routeIs('profile.show') ? 'font-semibold text-amber-700' : 'text-stone-600' }}">Mon profil</a>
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
