@extends('layouts.dashboard')
@section('title', 'Mes demandes — StudyBuddy ESB')

@section('content')
  <div class="flex justify-between items-center mb-6">
    <div>
      <h1 style="font-family: var(--font-display); font-size: 1.75rem; font-weight: 800;">Mes demandes</h1>
      <p class="text-sm text-muted mt-1">{{ $demandes->count() }} demande(s) envoyée(s)</p>
    </div>
    <a href="{{ route('tuteurs.index') }}" class="btn btn-primary btn-sm">Nouvelle demande</a>
  </div>

  @if($demandes->isEmpty())
    <div class="empty-state">
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" x2="16" y1="2" y2="6"/><line x1="8" x2="8" y1="2" y2="6"/><line x1="3" x2="21" y1="10" y2="10"/></svg>
      <p>Aucune demande pour le moment.</p>
      <a href="{{ route('tuteurs.index') }}" class="btn btn-primary btn-sm mt-4">Trouver un tuteur</a>
    </div>
  @else
    <div class="card">
      <div class="card-body">
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Tuteur</th>
                <th>Matière</th>
                <th>Date</th>
                <th>Statut</th>
                <th>Actions</th>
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
                    <div class="flex gap-2">
                      <a href="{{ route('demande.show', $demande->id) }}" class="btn btn-ghost btn-sm">Voir</a>
                      @if($demande->statut === 'en_attente')
                        <a href="{{ route('demande.edit', $demande->id) }}" class="btn btn-secondary btn-sm">Modifier</a>
                      @endif
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  @endif
@endsection
