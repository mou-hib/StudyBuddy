@extends('layouts.app')
@section('title', $profil->utilisateur->nom_complet . ' — StudyBuddy ESB')

@section('content')
  <div class="page-header" style="padding: 4rem 0;">
    <div class="container">
      <a href="{{ route('tuteurs.index') }}" class="flex items-center gap-2 text-sm mb-6" style="color: rgba(255,255,255,0.5);">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
        Retour à l'annuaire
      </a>
      <div class="flex gap-6 items-start">
        <div class="avatar-xl" style="background: rgba(255,255,255,0.1); color: white; font-size: 1.6rem; border: 2px solid rgba(255,255,255,0.15);">
          {{ $profil->utilisateur->initiales }}
        </div>
        <div>
          <div class="flex items-center gap-3 flex-wrap">
            <h1 style="font-family: var(--font-display); font-size: 1.75rem; font-weight: 800;">{{ $profil->utilisateur->nom_complet }}</h1>
            <span class="tag-success" style="padding: 0.25rem 0.7rem; font-size: 0.7rem; border-radius: var(--radius-full);">Tuteur vérifié</span>
          </div>
          <p style="color: rgba(255,255,255,0.55); margin-top: 0.25rem;">Tuteur ESB</p>
          <div class="flex gap-6 mt-4">
            <div class="stat">
              <div class="stat-value" style="color: white; font-size: 1.5rem;">{{ number_format($profil->note_moyenne, 1) }}</div>
              <div class="stat-label" style="color: rgba(255,255,255,0.4); font-size: 0.7rem;">Note moyenne</div>
            </div>
            <div class="stat">
              <div class="stat-value" style="color: white; font-size: 1.5rem;">{{ $profil->nb_sessions }}</div>
              <div class="stat-label" style="color: rgba(255,255,255,0.4); font-size: 0.7rem;">Sessions</div>
            </div>
            <div class="stat">
              <div class="stat-value" style="color: white; font-size: 1.5rem;">{{ $profil->matieres->count() }}</div>
              <div class="stat-label" style="color: rgba(255,255,255,0.4); font-size: 0.7rem;">Matières</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="container section-sm">
    <div class="grid" style="grid-template-columns: 2fr 1fr; gap: 2rem;">
      <!-- Left column -->
      <div class="flex flex-col gap-6">
        @if($profil->description)
          <div class="card">
            <div class="card-body">
              <h3 class="font-bold mb-2">À propos</h3>
              <p class="text-sm text-muted" style="line-height: 1.8;">{{ $profil->description }}</p>
            </div>
          </div>
        @endif

        <div class="card">
          <div class="card-body">
            <h3 class="font-bold mb-4">Évaluations récentes</h3>
            @if($evaluations->isEmpty())
              <p class="text-sm text-muted">Aucune évaluation pour le moment.</p>
            @else
              <div class="flex flex-col gap-4">
                @foreach($evaluations as $eval)
                  <div style="padding-bottom: 1rem; border-bottom: 1px solid var(--gray-100);">
                    <div class="flex items-center gap-3 mb-2">
                      <div class="avatar" style="width: 32px; height: 32px; font-size: 0.7rem;">{{ $eval->auteur->initiales }}</div>
                      <div>
                        <span class="text-sm font-semibold">{{ $eval->auteur->nom_complet }}</span>
                        <span class="text-xs text-muted" style="margin-left: 0.5rem;">{{ $eval->created_at->diffForHumans() }}</span>
                      </div>
                      <div class="flex items-center gap-1" style="margin-left: auto;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="#f59e0b" stroke="#f59e0b" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        <span class="text-xs font-bold">{{ $eval->note }}/5</span>
                      </div>
                    </div>
                    @if($eval->commentaire)
                      <p class="text-sm text-muted">{{ $eval->commentaire }}</p>
                    @endif
                  </div>
                @endforeach
              </div>
            @endif
          </div>
        </div>
      </div>

      <!-- Right sidebar -->
      <div class="flex flex-col gap-4">
        <div class="card">
          <div class="card-body">
            <h4 class="font-bold text-sm mb-3">Matières enseignées</h4>
            <div class="flex flex-col gap-2">
              @foreach($profil->matieres as $matiere)
                <span class="tag" style="width: fit-content;">{{ $matiere->nom }}</span>
              @endforeach
            </div>
          </div>
        </div>

        <div class="card">
          <div class="card-body">
            <h4 class="font-bold text-sm mb-2">Disponibilité</h4>
            <div class="status"><span class="status-dot green"></span>Disponible</div>
          </div>
        </div>

        @auth
          @if(auth()->user()->role === 'tutoré')
            <a href="{{ route('demande.create', ['tuteur_id' => $profil->id]) }}" class="btn btn-primary btn-block btn-lg">
              Demander une session
            </a>
          @endif
        @else
          <a href="{{ route('login') }}" class="btn btn-primary btn-block btn-lg">
            Connexion pour demander
          </a>
        @endauth
      </div>
    </div>
  </div>
@endsection
