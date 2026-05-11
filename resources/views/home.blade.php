@extends('layouts.app')
@section('title', 'StudyBuddy ESB — Tutorat entre pairs')

@section('content')
  <!-- Hero -->
  <section class="hero">
    <div class="container hero-content">
      <div class="tag" style="background: rgba(220,38,38,0.15); color: var(--red-300); margin-bottom: 1.5rem; border: 1px solid rgba(220,38,38,0.2);">
        <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
        &nbsp;Plateforme ESB — Esprit School of Business
      </div>
      <h1>Apprenez ensemble,<br>progressez <span class="hero-accent">ensemble.</span></h1>
      <p>StudyBuddy connecte les étudiants de l'ESB pour un tutorat entre pairs. Partagez vos forces académiques, trouvez le support dont vous avez besoin.</p>
      <div class="flex gap-3 flex-wrap">
        <a href="{{ route('tuteurs.index') }}" class="btn btn-primary btn-lg">
          Trouver un tuteur
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
        </a>
        <a href="{{ route('register') }}" class="btn btn-lg" style="background: rgba(255,255,255,0.08); color: white; border: 1px solid rgba(255,255,255,0.15);">
          Devenir tuteur
        </a>
      </div>

      <div class="flex gap-8 mt-8" style="padding-top: 2.5rem; border-top: 1px solid rgba(255,255,255,0.08);">
        <div class="stat">
          <div class="stat-value" style="color: var(--white);">120+</div>
          <div class="stat-label" style="color: rgba(255,255,255,0.4);">Étudiants actifs</div>
        </div>
        <div class="stat">
          <div class="stat-value" style="color: var(--white);">45</div>
          <div class="stat-label" style="color: rgba(255,255,255,0.4);">Tuteurs vérifiés</div>
        </div>
        <div class="stat">
          <div class="stat-value" style="color: var(--white);">8</div>
          <div class="stat-label" style="color: rgba(255,255,255,0.4);">Matières couvertes</div>
        </div>
      </div>
    </div>
  </section>

  <!-- How it Works -->
  <section class="section">
    <div class="container">
      <div class="text-center mb-8">
        <div class="tag mb-4">Comment ça marche</div>
        <h2 class="section-title">Trois étapes simples</h2>
        <p class="section-subtitle" style="margin: 0.75rem auto 0;">Un processus structuré pour un tutorat de qualité entre étudiants ESB.</p>
      </div>
      <div class="grid grid-3">
        <div class="feature-card fade-up delay-1">
          <div class="feature-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
          </div>
          <h3>Trouvez votre tuteur</h3>
          <p>Parcourez l'annuaire des tuteurs validés. Filtrez par matière, disponibilité et note moyenne.</p>
        </div>
        <div class="feature-card fade-up delay-2">
          <div class="feature-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
          </div>
          <h3>Demandez une session</h3>
          <p>Soumettez une demande en précisant vos objectifs et créneaux préférés. Le tuteur confirme.</p>
        </div>
        <div class="feature-card fade-up delay-3">
          <div class="feature-icon">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
          </div>
          <h3>Évaluez et progressez</h3>
          <p>Après chaque session, laissez une évaluation. Le système de notation garantit la qualité.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Subjects -->
  <section class="section-sm" style="background: var(--white);">
    <div class="container">
      <div class="text-center mb-6">
        <h2 class="section-title" style="font-size: 1.75rem;">Matières couvertes</h2>
        <p class="text-sm text-muted mt-2">Toutes les disciplines clés du cursus ESB</p>
      </div>
      <div class="flex justify-center flex-wrap gap-3" style="max-width: 700px; margin: 0 auto;">
        @foreach(['Comptabilité financière','Finance d\'entreprise','Marchés financiers','Économie monétaire','Mathématiques financières','Statistiques','Droit bancaire','Marketing bancaire'] as $m)
          <span class="tag" style="padding: 0.4rem 1rem; font-size: 0.8rem;">{{ $m }}</span>
        @endforeach
      </div>
    </div>
  </section>

  <!-- CTA -->
  <section class="section">
    <div class="container" style="max-width: 800px;">
      <div class="cta-section">
        <h2>Rejoignez la communauté ESB</h2>
        <p>Participez à un système d'entraide académique conçu par et pour les étudiants.</p>
        <a href="{{ route('register') }}" class="btn btn-primary btn-lg" style="position: relative;">
          Commencer maintenant
          <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
        </a>
      </div>
    </div>
  </section>
@endsection
