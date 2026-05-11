@extends('layouts.app')
@section('title', 'À propos — StudyBuddy ESB')

@section('content')
  <div class="page-header">
    <div class="container">
      <h1>À propos de StudyBuddy</h1>
      <p>Plateforme de tutorat entre pairs — Esprit School of Business.</p>
    </div>
  </div>

  <div class="container section-sm" style="max-width: 800px;">
    <div class="grid grid-3 mb-8">
      <div class="feature-card">
        <div class="feature-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
        </div>
        <h3>Notre mission</h3>
        <p>Connecter les étudiants de l'ESB pour un tutorat entre pairs de qualité, gratuit et accessible à tous.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
        </div>
        <h3>Le groupe</h3>
        <p>Projet réalisé par 4 étudiants de 2ème année Licence Bancaire et Informatique (2-LBC-BIS), dans le cadre du module Programmation Web 2.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon">
          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
        </div>
        <h3>Technologies</h3>
        <p>Développé avec Laravel (PHP), MySQL, Blade et du HTML/CSS natif. Architecture MVC stricte, sans framework JavaScript.</p>
      </div>
    </div>

    <div class="card">
      <div class="card-body">
        <h3 class="font-bold mb-4">Comment fonctionne la plateforme ?</h3>
        <div class="flex flex-col gap-3 text-sm">
          <div class="flex items-start gap-3">
            <span class="tag" style="min-width: 24px; text-align: center;">1</span>
            <p>Un étudiant s'inscrit et choisit son rôle : <strong>tutoré</strong> (cherche de l'aide) ou <strong>tuteur</strong> (offre de l'aide).</p>
          </div>
          <div class="flex items-start gap-3">
            <span class="tag" style="min-width: 24px; text-align: center;">2</span>
            <p>Le tuteur soumet une candidature avec ses matières et sa description. L'administration valide la candidature.</p>
          </div>
          <div class="flex items-start gap-3">
            <span class="tag" style="min-width: 24px; text-align: center;">3</span>
            <p>Le tutoré parcourt l'annuaire, choisit un tuteur et envoie une demande de session avec ses objectifs.</p>
          </div>
          <div class="flex items-start gap-3">
            <span class="tag" style="min-width: 24px; text-align: center;">4</span>
            <p>Le tuteur accepte ou refuse la demande, puis planifie la session (créneau et lieu).</p>
          </div>
          <div class="flex items-start gap-3">
            <span class="tag" style="min-width: 24px; text-align: center;">5</span>
            <p>Après la session, le tutoré laisse une évaluation (note et commentaire) pour garantir la qualité.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
