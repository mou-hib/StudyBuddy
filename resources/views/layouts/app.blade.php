<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'StudyBuddy ESB')</title>
  <link rel="stylesheet" href="{{ asset('styles.css') }}">
  <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body>

  <header class="site-header">
    <div class="container header-inner">
      <a href="{{ route('home') }}" class="logo" style="display: flex; align-items: center; gap: 0.5rem;">
        <img src="{{ asset('images/logo.png') }}" alt="StudyBuddy ESB" style="height: 40px; width: auto; object-fit: contain;">
        <span style="font-weight: 800;">Study<span style="color: var(--primary)">Buddy</span></span>
      </a>
      <button class="nav-toggle" onclick="document.querySelector('.nav').classList.toggle('open')">
        <span></span><span></span><span></span>
      </button>
      @include('partials.nav')
    </div>
  </header>

  <main>
    @if(session('success'))
      <div class="container" style="padding-top: 1rem;">
        <x-alerte type="success" :message="session('success')" />
      </div>
    @endif
    @if(session('error'))
      <div class="container" style="padding-top: 1rem;">
        <x-alerte type="error" :message="session('error')" />
      </div>
    @endif

    @yield('content')
  </main>

  @unless(View::hasSection('no-footer'))
  <footer class="site-footer">
    <div class="container footer-inner">
      <div class="footer-grid">
        <div class="footer-brand">
          <div style="display: flex; align-items: center; gap: 0.75rem; margin-bottom: 0.75rem;">
            <img src="{{ asset('images/logo.png') }}" alt="StudyBuddy ESB" style="height: 36px; width: auto; filter: brightness(0) invert(1);">
            <span class="logo" style="color: white; font-size: 1.1rem; font-weight: 800;">Study<span style="color: var(--red-400)">Buddy</span></span>
          </div>
          <p>Plateforme de tutorat entre pairs dédiée aux étudiants de l'ESB — Esprit School of Business.</p>
        </div>
        <div>
          <h4>Plateforme</h4>
          <div class="footer-links">
            <a href="{{ route('tuteurs.index') }}">Trouver un tuteur</a>
            <a href="{{ route('register') }}">Devenir tuteur</a>
            <a href="{{ route('login') }}">Connexion</a>
          </div>
        </div>
        <div>
          <h4>Contact</h4>
          <div class="footer-links">
            <a href="mailto:support@studybuddy.esb.tn">support@studybuddy.esb.tn</a>
          </div>
        </div>
        <div>
          <h4>Académique</h4>
          <div class="footer-links">
            <a>Utilisation pédagogique uniquement</a>
          </div>
        </div>
      </div>
      <div class="footer-bottom" style="display: flex; align-items: center; justify-content: space-between; flex-wrap: wrap; gap: 0.75rem;">
        <span>&copy; 2026 StudyBuddy ESB. Tous droits réservés.</span>
        <div style="display: flex; align-items: center; gap: 0.75rem;">
          <img src="{{ asset('images/logo_esb.svg') }}" alt="ESB" style="height: 28px; width: auto; filter: brightness(0) invert(1);">
          <span style="font-size: 0.75rem; opacity: 0.8;">Esprit School of Business — Honoris United Universities</span>
        </div>
        <span>Projet Tuteuré — 2 LBC-BIS</span>
      </div>
    </div>
  </footer>
  @endunless

  <script>lucide.createIcons();</script>
  @stack('scripts')
</body>
</html>
