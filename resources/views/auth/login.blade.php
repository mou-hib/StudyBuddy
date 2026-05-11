@extends('layouts.app')
@section('title', 'Connexion — StudyBuddy ESB')
@section('no-footer')
@endsection

@section('content')
  <main class="section" style="background: var(--surface-alt);">
    <div class="container" style="max-width: 440px;">
      <div class="text-center mb-6 fade-up">
        <img src="{{ asset('images/logo.png') }}" alt="StudyBuddy ESB" style="height: 80px; width: auto; margin: 0 auto 1.25rem; display: block;">
        <h1 style="font-family: var(--font-display); font-size: 1.75rem; font-weight: 800;">Connexion</h1>
        <p class="text-sm text-muted mt-2">Accédez à votre espace étudiant ESB</p>
      </div>

      <div class="card fade-up delay-1">
        <div class="card-body-lg">
          @if($errors->any())
            <div class="alert alert-error mb-4">
              <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/></svg>
              {{ $errors->first() }}
            </div>
          @endif

          <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="form-group">
              <label class="form-label">Email ESB</label>
              <input type="email" name="email" placeholder="prenom.nom@esb.tn" class="form-input" value="{{ old('email') }}" required>
            </div>
            <div class="form-group">
              <label class="form-label">Mot de passe</label>
              <input type="password" name="password" placeholder="••••••••" class="form-input" required>
            </div>
            <button type="submit" class="btn btn-primary btn-block btn-lg" style="margin-top: 0.5rem;">
              Se connecter
            </button>
          </form>

          <div class="divider"></div>

          <div class="text-center text-sm">
            <span class="text-muted">Vous n'avez pas de compte ?</span>
            <a href="{{ route('register') }}" style="font-weight: 700; color: var(--primary); margin-left: 0.3rem;">Créer un compte</a>
          </div>
        </div>
      </div>

      <p class="text-center text-xs text-muted mt-4">Seuls les emails @esb.tn sont autorisés.</p>
    </div>
  </main>
@endsection
