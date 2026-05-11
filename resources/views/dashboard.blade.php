@extends('layouts.dashboard')
@section('title', 'Tableau de bord — StudyBuddy ESB')

@section('content')
  <div class="mb-6">
    <h1 style="font-family: var(--font-display); font-size: 1.75rem; font-weight: 800;">
      Bonjour, {{ explode(' ', $user->nom_complet)[0] }}
    </h1>
    <p class="text-sm text-muted mt-1">Voici un résumé de votre activité sur StudyBuddy.</p>
  </div>

  <!-- Stats -->
  <div class="grid grid-4 mb-6">
    <div class="card">
      <div class="card-body">
        <div class="stat">
          <div class="stat-label">Demandes envoyées</div>
          <div class="stat-value" style="color: var(--primary);">{{ $stats['envoyees'] }}</div>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-body">
        <div class="stat">
          <div class="stat-label">Sessions confirmées</div>
          <div class="stat-value" style="color: #047857;">{{ $stats['confirmees'] }}</div>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-body">
        <div class="stat">
          <div class="stat-label">Sessions effectuées</div>
          <div class="stat-value">{{ $stats['effectuees'] }}</div>
        </div>
      </div>
    </div>
    <div class="card">
      <div class="card-body">
        <div class="stat">
          <div class="stat-label">En attente</div>
          <div class="stat-value" style="color: #b45309;">{{ $stats['en_attente'] }}</div>
        </div>
      </div>
    </div>
  </div>

  <!-- Recent demands -->
  <div class="card mb-6">
    <div class="card-body">
      <div class="flex justify-between items-center mb-4">
        <h3 class="font-bold">Mes demandes récentes</h3>
        <a href="{{ route('tuteurs.index') }}" class="btn btn-primary btn-sm">
          <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14"/><path d="M12 5v14"/></svg>
          Nouvelle demande
        </a>
      </div>

      @if($demandes->isEmpty())
        <p class="text-sm text-muted">Aucune demande pour le moment. <a href="{{ route('tuteurs.index') }}" style="color: var(--primary);">Trouver un tuteur</a></p>
      @else
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Tuteur</th>
                <th>Matière</th>
                <th>Date</th>
                <th>Statut</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @foreach($demandes as $demande)
                <tr>
                  <td>
                    <div class="flex items-center gap-2">
                      <div class="avatar" style="width: 28px; height: 28px; font-size: 0.65rem;">{{ $demande->tuteur->utilisateur->initiales }}</div>
                      <span class="font-semibold text-sm">{{ $demande->tuteur->utilisateur->nom_complet }}</span>
                    </div>
                  </td>
                  <td><span class="tag">{{ $demande->matiere }}</span></td>
                  <td class="text-sm text-muted">{{ $demande->created_at->format('d M Y') }}</td>
                  <td>
                    @if($demande->statut === 'acceptée')
                      <span class="tag-success" style="padding: 0.2rem 0.6rem; border-radius: var(--radius-full); font-size: 0.7rem;">Acceptée</span>
                    @elseif($demande->statut === 'en_attente')
                      <span class="tag-warning" style="padding: 0.2rem 0.6rem; border-radius: var(--radius-full); font-size: 0.7rem;">En attente</span>
                    @else
                      <span class="tag-neutral" style="padding: 0.2rem 0.6rem; border-radius: var(--radius-full); font-size: 0.7rem;">Refusée</span>
                    @endif
                  </td>
                  <td>
                    <a href="{{ route('demande.show', $demande->id) }}" class="btn btn-ghost btn-sm">Détails</a>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </div>
  </div>

  <!-- Upcoming session -->
  @if($prochaine)
    <div class="card">
      <div class="card-body">
        <h3 class="font-bold mb-4">Prochaine session</h3>
        <div class="flex gap-4 items-center" style="padding: 1rem; background: var(--gray-50); border-radius: var(--radius);">
          <div class="avatar-lg">{{ $prochaine->demande->tuteur->utilisateur->initiales }}</div>
          <div style="flex: 1;">
            <div class="font-bold text-sm">{{ $prochaine->demande->matiere }} avec {{ $prochaine->demande->tuteur->utilisateur->nom_complet }}</div>
            <div class="text-xs text-muted mt-1">{{ $prochaine->creneau->format('l d F — H\hi') }}</div>
            @if($prochaine->lieu_ou_lien)
              <div class="text-xs text-muted">{{ $prochaine->lieu_ou_lien }}</div>
            @endif
          </div>
          <span class="tag-success" style="padding: 0.3rem 0.8rem; border-radius: var(--radius-full); font-size: 0.75rem;">Confirmée</span>
        </div>
      </div>
    </div>
  @endif
@endsection
