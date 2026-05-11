@extends('layouts.dashboard')
@section('title', 'Détails de la demande — StudyBuddy ESB')

@section('content')
  <div class="mb-6">
    <a href="{{ route('dashboard') }}" class="flex items-center gap-2 text-sm text-muted mb-4">
      <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="m12 19-7-7 7-7"/><path d="M19 12H5"/></svg>
      Retour au tableau de bord
    </a>
    <h1 style="font-family: var(--font-display); font-size: 1.5rem; font-weight: 800;">Détails de la demande</h1>
  </div>

  <div class="grid" style="grid-template-columns: 2fr 1fr; gap: 1.5rem; max-width: 900px;">
    <div class="flex flex-col gap-4">
      <div class="card">
        <div class="card-body">
          <h3 class="font-bold mb-4">Informations de la demande</h3>
          <div class="flex flex-col gap-3">
            <div>
              <div class="text-xs text-muted font-semibold" style="text-transform: uppercase; letter-spacing: 0.05em;">Tuteur</div>
              <div class="flex items-center gap-2 mt-1">
                <div class="avatar" style="width: 32px; height: 32px; font-size: 0.7rem;">{{ $demande->tuteur->utilisateur->initiales }}</div>
                <a href="{{ route('tuteurs.show', $demande->tuteur->id) }}" style="font-weight: 600; color: var(--primary);">
                  {{ $demande->tuteur->utilisateur->nom_complet }}
                </a>
              </div>
            </div>
            <div>
              <div class="text-xs text-muted font-semibold" style="text-transform: uppercase; letter-spacing: 0.05em;">Matière</div>
              <div class="mt-1"><span class="tag">{{ $demande->matiere }}</span></div>
            </div>
            <div>
              <div class="text-xs text-muted font-semibold" style="text-transform: uppercase; letter-spacing: 0.05em;">Objectifs</div>
              <p class="text-sm mt-1" style="line-height: 1.7;">{{ $demande->objectifs }}</p>
            </div>
            @if($demande->creneaux_preferes)
              <div>
                <div class="text-xs text-muted font-semibold" style="text-transform: uppercase; letter-spacing: 0.05em;">Créneaux souhaités</div>
                <p class="text-sm mt-1">{{ $demande->creneaux_preferes }}</p>
              </div>
            @endif
            <div>
              <div class="text-xs text-muted font-semibold" style="text-transform: uppercase; letter-spacing: 0.05em;">Date d'envoi</div>
              <p class="text-sm mt-1">{{ $demande->created_at->format('d M Y à H:i') }}</p>
            </div>
          </div>
        </div>
      </div>

      @if($demande->session)
        <div class="card">
          <div class="card-body">
            <h3 class="font-bold mb-4">Session planifiée</h3>
            <div class="flex flex-col gap-3">
              <div>
                <div class="text-xs text-muted font-semibold" style="text-transform: uppercase; letter-spacing: 0.05em;">Date et heure</div>
                <p class="text-sm mt-1 font-semibold">{{ $demande->session->creneau->format('l d F Y à H\hi') }}</p>
              </div>
              @if($demande->session->lieu_ou_lien)
                <div>
                  <div class="text-xs text-muted font-semibold" style="text-transform: uppercase; letter-spacing: 0.05em;">Lieu / Lien</div>
                  <p class="text-sm mt-1">{{ $demande->session->lieu_ou_lien }}</p>
                </div>
              @endif
            </div>
          </div>
        </div>
      @endif
    </div>

    <!-- Status sidebar -->
    <div>
      <div class="card">
        <div class="card-body">
          <h4 class="font-bold text-sm mb-3">Statut de la demande</h4>
          @if($demande->statut === 'acceptée')
            <div class="tag-success" style="padding: 0.5rem 1rem; border-radius: var(--radius); display: block; text-align: center; font-weight: 600;">Acceptée</div>
          @elseif($demande->statut === 'en_attente')
            <div class="tag-warning" style="padding: 0.5rem 1rem; border-radius: var(--radius); display: block; text-align: center; font-weight: 600;">En attente</div>
          @else
            <div class="tag-neutral" style="padding: 0.5rem 1rem; border-radius: var(--radius); display: block; text-align: center; font-weight: 600;">Refusée</div>
          @endif
        </div>
      </div>
    </div>
  </div>
@endsection
