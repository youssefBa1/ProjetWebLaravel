<header class="sticky top-0 z-40 border-b border-white/10 bg-[#0d0d0d]/90 backdrop-blur-xl">
    <nav class="cp-shell flex min-h-20 items-center justify-between gap-6">
        <a href="{{ route('page.home') }}" class="shrink-0 text-xl font-black tracking-[-.06em] text-white">CULT<span class="text-[#d7a84f]">PEAK</span></a>
        <div class="hidden items-center gap-6 lg:flex">
            <a href="{{ route('page.home') }}" class="text-sm font-medium {{ request()->routeIs('page.home') ? 'text-[#edc36c]' : 'text-[#a6a19a] hover:text-white' }}">Accueil</a>
            <a href="{{ route('media.movie.index') }}" class="text-sm font-medium {{ request()->routeIs('media.movie.index') ? 'text-[#edc36c]' : 'text-[#a6a19a] hover:text-white' }}">Films</a>
            <a href="{{ route('media.tv.index') }}" class="text-sm font-medium {{ request()->routeIs('media.tv.index') ? 'text-[#edc36c]' : 'text-[#a6a19a] hover:text-white' }}">Séries</a>
            <a href="{{ route('media.album.index') }}" class="text-sm font-medium {{ request()->routeIs('media.album.index') ? 'text-[#edc36c]' : 'text-[#a6a19a] hover:text-white' }}">Albums</a>
            <a href="{{ route('media.search') }}" class="text-sm font-medium {{ request()->routeIs('media.search') ? 'text-[#edc36c]' : 'text-[#a6a19a] hover:text-white' }}">Recherche</a>
            <a href="{{ route('shop.index') }}" class="text-sm font-medium {{ request()->routeIs('shop.*') ? 'text-[#edc36c]' : 'text-[#a6a19a] hover:text-white' }}">Boutique</a>
            @auth
                <a href="{{ route('cart.show') }}" class="text-sm {{ request()->routeIs('cart.*') ? 'text-[#edc36c]' : 'text-[#a6a19a] hover:text-white' }}">Panier</a>
                <a href="{{ route('profile.show') }}" class="text-sm {{ request()->routeIs('profile.show') ? 'text-[#edc36c]' : 'text-[#a6a19a] hover:text-white' }}">Profil</a>
                @can('admin.access') <a href="{{ route('admin.dashboard') }}" class="text-sm text-[#a6a19a] hover:text-white">Admin</a> @endcan
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="text-sm text-[#a6a19a] hover:text-white">Déconnexion</button></form>
            @else
                <a href="{{ route('login') }}" class="text-sm text-[#a6a19a] hover:text-white">Connexion</a>
                <a href="{{ route('register') }}" class="cp-button px-4 py-2 text-sm">Créer un compte</a>
            @endauth
        </div>
        <button type="button" class="rounded-lg border border-white/10 px-3 py-2 text-sm text-white lg:hidden" data-menu-toggle aria-expanded="false">Menu</button>
    </nav>
    <div class="hidden border-t border-white/10 bg-[#111] lg:hidden" data-mobile-menu>
        <div class="cp-shell grid gap-4 py-5"><a href="{{ route('page.home') }}" class="text-[#a6a19a]">Accueil</a><a href="{{ route('media.movie.index') }}" class="text-[#a6a19a]">Films</a><a href="{{ route('media.tv.index') }}" class="text-[#a6a19a]">Séries</a><a href="{{ route('media.album.index') }}" class="text-[#a6a19a]">Albums</a><a href="{{ route('media.search') }}" class="text-[#a6a19a]">Recherche</a><a href="{{ route('shop.index') }}" class="text-[#a6a19a]">Boutique</a>@auth<a href="{{ route('cart.show') }}" class="text-[#a6a19a]">Panier</a><a href="{{ route('profile.show') }}" class="text-[#a6a19a]">Profil</a>@else<a href="{{ route('login') }}" class="text-[#a6a19a]">Connexion</a>@endauth</div>
    </div>
</header>
