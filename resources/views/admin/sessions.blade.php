@extends('layouts.dashboard')
@section('title', 'Sessions — Administration StudyBuddy ESB')

@section('content')
  <div class="flex justify-between items-center mb-6">
    <div>
      <h1 style="font-family: var(--font-display); font-size: 1.75rem; font-weight: 800;">Historique des sessions</h1>
      <p class="text-sm text-muted mt-1">{{ $sessions->total() }} session(s) au total</p>
    </div>
  </div>

  <div class="card">
    <div class="card-body">
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Tutoré</th>
              <th>Tuteur</th>
              <th>Matière</th>
              <th>Créneau</th>
              <th>Lieu / Lien</th>
              <th>Statut</th>
            </tr>
          </thead>
          <tbody>
            @forelse($sessions as $session)
              <tr>
                <td class="text-sm">{{ $session->demande->tutore->nom_complet ?? '—' }}</td>
                <td class="text-sm">{{ $session->demande->tuteur->utilisateur->nom_complet ?? '—' }}</td>
                <td class="text-sm">{{ $session->demande->matiere }}</td>
                <td class="text-sm text-muted">{{ $session->creneau ? \Carbon\Carbon::parse($session->creneau)->format('d/m/Y H:i') : '—' }}</td>
                <td class="text-sm text-muted">{{ $session->lieu_ou_lien ?? '—' }}</td>
                <td>
                  @if($session->statut === 'planifiée')
                    <span class="status"><span class="status-dot yellow"></span>Planifiée</span>
                  @elseif($session->statut === 'effectuée')
                    <span class="status"><span class="status-dot green"></span>Effectuée</span>
                  @else
                    <span class="status"><span class="status-dot red"></span>Annulée</span>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="text-center text-muted" style="padding: 2rem;">Aucune session enregistrée.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      @if($sessions->hasPages())
        <div style="display: flex; justify-content: center; margin-top: 1.5rem;">
          {{ $sessions->links() }}
        </div>
      @endif
    </div>
  </div>
@endsection
