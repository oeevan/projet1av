  <header
    class="navbar wishflix-shell__navbar"
    aria-label="Navigation principale"
  >
    <div class="navbar-start">
      <a class="wishflix-shell__brand" href="{{ route('home') }}">WishFlix</a>
      <span class="wishflix-shell__tagline">Gaming catalog</span>
    </div>

    <nav
      class="navbar-center wishflix-shell__menu"
      aria-label="Liens principaux"
    >
      <a @class(['wishflix-shell__link', 'wishflix-shell__link--active' => request()->routeIs('home')]) href="{{ route('home') }}">
        Accueil
      </a>
      <a @class(['wishflix-shell__link', 'wishflix-shell__link--active' => request()->routeIs('wishlist')]) href="{{ route('wishlist') }}">
        Wishlist
        @auth
          <span class="badge badge-secondary badge-sm">{{ Auth::user()->wishlist()->count() }}</span>
        @endauth
      </a>
      @can('admin')
      <a @class(['wishflix-shell__link', 'wishflix-shell__link--active' => request()->routeIs('categories.*')]) href="{{ route('categories.index') }}">
        Catégories
      </a>
      <a @class(['wishflix-shell__link', 'wishflix-shell__link--active' => request()->routeIs('platforms.*')]) href="{{ route('platforms.index') }}">
        Plateformes
      </a>
      @endcan
    </nav>

    <div class="navbar-end wishflix-shell__user">
      @can('create', App\Models\Game::class)
        <a href="{{ route('games.create') }}" class="btn btn-sm btn-primary btn-outline">Nouveau jeu</a>
      @endcan

      @guest
        <span class="wishflix-shell__user-label">Invité</span>
        <a class="btn btn-primary btn-sm" href="{{ route('login') }}">Se connecter</a>
      @endguest

      @auth
        <span class="wishflix-shell__user-label">{{ Auth::user()->name }}</span>
        {{-- Déconnexion = un POST protégé par le jeton CSRF, jamais un lien --}}
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="btn btn-ghost btn-sm">Déconnexion</button>
        </form>
      @endauth
    </div>
  </header>
