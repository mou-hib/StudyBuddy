@extends('layouts.dashboard')
@section('title', 'Administration — StudyBuddy ESB')

@section('content')
  <div class="mb-6">
    <h1 style="font-family: var(--font-display); font-size: 1.75rem; font-weight: 800;">Administration</h1>
    <p class="text-sm text-muted mt-1">Vue d'ensemble de la plateforme StudyBuddy ESB.</p>
  </div>

  <!-- Stats -->
  <div class="grid grid-4 mb-6">
    <div class="card"><div class="card-body"><div class="stat"><div class="stat-label">Utilisateurs</div><div class="stat-value">{{ $stats['utilisateurs'] }}</div></div></div></div>
    <div class="card"><div class="card-body"><div class="stat"><div class="stat-label">Tuteurs actifs</div><div class="stat-value" style="color: var(--primary);">{{ $stats['tuteurs_actifs'] }}</div></div></div></div>
    <div class="card"><div class="card-body"><div class="stat"><div class="stat-label">Sessions ce mois</div><div class="stat-value" style="color: #047857;">{{ $stats['sessions_mois'] }}</div></div></div></div>
    <div class="card"><div class="card-body"><div class="stat"><div class="stat-label">Matières actives</div><div class="stat-value" style="color: #1d4ed8;">{{ $stats['matieres'] }}</div></div></div></div>
  </div>

  <!-- Pending tutor candidatures -->
  <div class="card mb-6">
    <div class="card-body">
      <h3 class="font-bold mb-4">Candidatures tuteurs en attente
        @if($candidatures->count() > 0)
          <span class="badge" style="margin-left: 0.5rem;">{{ $candidatures->count() }}</span>
        @endif
      </h3>

      @if($candidatures->isEmpty())
        <p class="text-sm text-muted">Aucune candidature en attente.</p>
      @else
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Étudiant</th>
                <th>Email</th>
                <th>Matières</th>
                <th>Date</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach($candidatures as $profil)
                <tr>
                  <td>
                    <div class="flex items-center gap-2">
                      <div class="avatar" style="width: 28px; height: 28px; font-size: 0.65rem;">{{ $profil->utilisateur->initiales }}</div>
                      <span class="font-semibold text-sm">{{ $profil->utilisateur->nom_complet }}</span>
                    </div>
                  </td>
                  <td class="text-sm text-muted">{{ $profil->utilisateur->email }}</td>
                  <td>
                    @foreach($profil->matieres as $matiere)
                      <span class="tag" style="margin-right: 0.25rem; margin-bottom: 0.25rem;">{{ $matiere->nom }}</span>
                    @endforeach
                  </td>
                  <td class="text-sm text-muted">{{ $profil->created_at->format('d M Y') }}</td>
                  <td>
                    <div class="flex gap-2">
                      <form method="POST" action="{{ route('admin.tuteur.valider', $profil->id) }}">
                        @csrf
                        <button type="submit" class="btn btn-primary btn-sm">Valider</button>
                      </form>
                      <form method="POST" action="{{ route('admin.tuteur.refuser', $profil->id) }}">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm">Refuser</button>
                      </form>
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </div>
  </div>

  <!-- Recent users -->
  <div class="card">
    <div class="card-body">
      <div class="flex justify-between items-center mb-4">
        <h3 class="font-bold">Utilisateurs récents</h3>
        <a href="{{ route('admin.utilisateurs') }}" class="btn btn-secondary btn-sm">Voir tous</a>
      </div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr><th>Nom</th><th>Email</th><th>Rôle</th><th>Inscrit le</th></tr>
          </thead>
          <tbody>
            @foreach($utilisateurs_recents as $user)
              <tr>
                <td class="text-sm font-semibold">{{ $user->nom_complet }}</td>
                <td class="text-sm text-muted">{{ $user->email }}</td>
                <td>
                  @if($user->role === 'tuteur')
                    <span class="tag" style="background: #dbeafe; color: #1d4ed8;">Tuteur</span>
                  @elseif($user->role === 'admin')
                    <span class="tag" style="background: var(--red-50); color: var(--red-700);">Admin</span>
                  @else
                    <span class="tag tag-neutral">Tutoré</span>
                  @endif
                </td>
                <td class="text-sm text-muted">{{ $user->created_at->format('d M Y') }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
@endsection
