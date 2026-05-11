@extends('layouts.dashboard')
@section('title', 'Détails de la session — StudyBuddy ESB')

@section('content')
  <div class="mb-6">
    <a href="{{ route('sessions.index') }}" class="flex items-center gap-2 text-sm text-muted mb-4">
      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
      Retour aux sessions
    </a>
    <h1 style="font-family: var(--font-display); font-size: 1.5rem; font-weight: 800;">Détails de la session</h1>
  </div>

  <div class="grid" style="grid-template-columns: 2fr 1fr; gap: 1.5rem; max-width: 900px;">
    <div class="flex flex-col gap-4">
      <div class="card">
        <div class="card-body">
          <h3 class="font-bold mb-4">Informations</h3>
          <div class="flex flex-col gap-3">
            <div>
              <div class="text-xs text-muted font-semibold" style="text-transform: uppercase;">Tutoré</div>
              <div class="flex items-center gap-2 mt-1">
                <div class="avatar" style="width: 28px; height: 28px; font-size: 0.65rem;">{{ $session->demande->tutore->initiales }}</div>
                <span class="font-semibold text-sm">{{ $session->demande->tutore->nom_complet }}</span>
              </div>
            </div>
            <div>
              <div class="text-xs text-muted font-semibold" style="text-transform: uppercase;">Matière</div>
              <div class="mt-1"><span class="tag">{{ $session->demande->matiere }}</span></div>
            </div>
            <div>
              <div class="text-xs text-muted font-semibold" style="text-transform: uppercase;">Date et heure</div>
              <p class="text-sm font-semibold mt-1">{{ $session->creneau->format('d M Y à H:i') }}</p>
            </div>
            @if($session->lieu_ou_lien)
              <div>
                <div class="text-xs text-muted font-semibold" style="text-transform: uppercase;">Lieu / Lien</div>
                <p class="text-sm mt-1">{{ $session->lieu_ou_lien }}</p>
              </div>
            @endif
            <div>
              <div class="text-xs text-muted font-semibold" style="text-transform: uppercase;">Objectifs</div>
              <p class="text-sm mt-1" style="line-height: 1.7;">{{ $session->demande->objectifs }}</p>
            </div>
          </div>
        </div>
      </div>

      @if($session->evaluation)
        <div class="card">
          <div class="card-body">
            <h3 class="font-bold mb-3">Évaluation reçue</h3>
            <div class="flex items-center gap-2 mb-2">
              <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="#f59e0b" stroke="#f59e0b" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
              <span class="font-bold">{{ $session->evaluation->note }}/5</span>
            </div>
            @if($session->evaluation->commentaire)
              <p class="text-sm text-muted">{{ $session->evaluation->commentaire }}</p>
            @endif
          </div>
        </div>
      @endif
    </div>

    <div class="flex flex-col gap-4">
      <div class="card">
        <div class="card-body">
          <h4 class="font-bold text-sm mb-3">Statut</h4>
          @if($session->statut === 'planifiée')
            <div class="tag-warning" style="padding: 0.5rem 1rem; border-radius: var(--radius); display: block; text-align: center; font-weight: 600;">Planifiée</div>
          @elseif($session->statut === 'effectuée')
            <div class="tag-success" style="padding: 0.5rem 1rem; border-radius: var(--radius); display: block; text-align: center; font-weight: 600;">Effectuée</div>
          @else
            <div class="tag-neutral" style="padding: 0.5rem 1rem; border-radius: var(--radius); display: block; text-align: center; font-weight: 600;">Annulée</div>
          @endif
        </div>
      </div>
      <a href="{{ route('sessions.edit', $session->id) }}" class="btn btn-primary btn-block btn-sm">
        Modifier la session
      </a>
    </div>
  </div>
@endsection
