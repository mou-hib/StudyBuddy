<nav class="nav">
  @guest
    <a href="{{ route('home') }}" class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}">Accueil</a>
    <a href="{{ route('tuteurs.index') }}" class="nav-link {{ request()->routeIs('tuteurs.*') ? 'active' : '' }}">Trouver un tuteur</a>
    <a href="{{ route('about') }}" class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}">À propos</a>
    <a href="{{ route('contact') }}" class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}">Contact</a>
    <a href="{{ route('register') }}" class="nav-link">Devenir tuteur</a>
    <a href="{{ route('login') }}" class="btn btn-primary btn-sm" style="margin-left: 0.5rem;">Connexion</a>
  @else
    @php
      $role = auth()->user()->role;
      if ($role === 'admin') {
          $dashRoute = 'admin.dashboard';
      } elseif ($role === 'tuteur') {
          $dashRoute = 'tutor.dashboard';
      } else {
          $dashRoute = 'dashboard';
      }
    @endphp
    <a href="{{ route('tuteurs.index') }}" class="nav-link">Trouver un tuteur</a>
    <a href="{{ route($dashRoute) }}" class="flex items-center gap-2" style="margin-left: 0.5rem;">
      <div class="avatar" style="width: 34px; height: 34px; font-size: 0.75rem;">{{ auth()->user()->initiales }}</div>
      <span class="text-sm font-semibold">{{ auth()->user()->nom_complet }}</span>
    </a>
    <form method="POST" action="{{ route('logout') }}" style="margin-left: 0.5rem;">
      @csrf
      <button type="submit" class="btn btn-secondary btn-sm">Déconnexion</button>
    </form>
  @endguest
</nav>
