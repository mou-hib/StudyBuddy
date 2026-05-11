@extends('layouts.dashboard')
@section('title', 'Espace Tuteur — StudyBuddy ESB')

@section('content')
  <div class="mb-6">
    <h1 style="font-family: var(--font-display); font-size: 1.75rem; font-weight: 800;">Espace Tuteur</h1>
    <p class="text-sm text-muted mt-1">Gérez vos demandes et suivez vos sessions.</p>
  </div>

  @if(!$profil)
    <div class="alert alert-info mb-6">
      <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4"/><path d="M12 8h.01"/></svg>
      Vous n'avez pas encore soumis votre candidature tuteur.
      <a href="{{ route('tutor.candidature') }}" style="font-weight: 700; color: #1d4ed8; margin-left: 0.5rem;">Soumettre ma candidature →</a>
    </div>
  @else
    <!-- Stats -->
    <div class="grid grid-4 mb-6">
      <div class="card"><div class="card-body"><div class="stat"><div class="stat-label">Note moyenne</div><div class="stat-value" style="color: #f59e0b;">{{ $stats['note_moyenne'] }}</div></div></div></div>
      <div class="card"><div class="card-body"><div class="stat"><div class="stat-label">Sessions effectuées</div><div class="stat-value">{{ $stats['nb_sessions'] }}</div></div></div></div>
      <div class="card"><div class="card-body"><div class="stat"><div class="stat-label">Demandes en attente</div><div class="stat-value" style="color: #b45309;">{{ $stats['en_attente'] }}</div></div></div></div>
      <div class="card"><div class="card-body"><div class="stat"><div class="stat-label">Statut candidature</div><div class="stat-value" style="font-size: 1rem; padding-top: 0.3rem;">
        @if($profil->statut === 'validé')
          <span class="tag-success" style="padding: 0.3rem 0.8rem; border-radius: var(--radius-full);">Validé</span>
        @elseif($profil->statut === 'en_attente')
          <span class="tag-warning" style="padding: 0.3rem 0.8rem; border-radius: var(--radius-full);">En attente</span>
        @else
          <span class="tag-neutral" style="padding: 0.3rem 0.8rem; border-radius: var(--radius-full);">Refusé</span>
        @endif
      </div></div></div></div>
    </div>

    <!-- Pending requests -->
    @if($demandesEnAttente->isNotEmpty())
      <div class="card mb-6">
        <div class="card-body">
          <h3 class="font-bold mb-4">Demandes en attente</h3>
          <div class="flex flex-col gap-4">
            @foreach($demandesEnAttente as $demande)
              <div style="padding: 1.25rem; background: var(--gray-50); border-radius: var(--radius); border: 1px solid var(--border);">
                <div class="flex justify-between items-start mb-3">
                  <div class="flex items-center gap-3">
                    <div class="avatar">{{ $demande->tutore->initiales }}</div>
                    <div>
                      <div class="font-bold text-sm">{{ $demande->tutore->nom_complet }}</div>
                      <div class="text-xs text-muted">{{ $demande->created_at->format('d M Y') }}</div>
                    </div>
                  </div>
                  <span class="tag-warning" style="padding: 0.2rem 0.6rem; border-radius: var(--radius-full); font-size: 0.7rem;">En attente</span>
                </div>
                <div class="mb-3">
                  <span class="tag mb-2">{{ $demande->matiere }}</span>
                  <p class="text-sm text-muted mt-2">{{ $demande->objectifs }}</p>
                  @if($demande->creneaux_preferes)
                    <p class="text-xs text-muted mt-1">Créneaux souhaités : {{ $demande->creneaux_preferes }}</p>
                  @endif
                </div>
                <div class="flex gap-2">
                  <form method="POST" action="{{ route('tutor.demande.accept', $demande->id) }}">
                    @csrf
                    <button type="submit" class="btn btn-primary btn-sm">Accepter</button>
                  </form>
                  <form method="POST" action="{{ route('tutor.demande.refuse', $demande->id) }}">
                    @csrf
                    <button type="submit" class="btn btn-secondary btn-sm">Refuser</button>
                  </form>
                </div>
              </div>
            @endforeach
          </div>
        </div>
      </div>
    @endif

    <!-- Evaluations -->
    @if(!empty($evaluations) && count($evaluations) > 0)
      <div class="card">
        <div class="card-body">
          <h3 class="font-bold mb-4">Dernières évaluations</h3>
          <div class="table-wrap">
            <table>
              <thead><tr><th>Étudiant</th><th>Matière</th><th>Note</th><th>Commentaire</th></tr></thead>
              <tbody>
                @foreach($evaluations as $eval)
                  <tr>
                    <td class="text-sm font-semibold">{{ $eval->auteur->nom_complet }}</td>
                    <td><span class="tag">{{ $eval->session->demande->matiere }}</span></td>
                    <td>
                      <span class="flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="#f59e0b" stroke="#f59e0b" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                        {{ $eval->note }}/5
                      </span>
                    </td>
                    <td class="text-sm text-muted">{{ $eval->commentaire ?? '—' }}</td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    @endif
  @endif
@endsection
