@extends('layouts.dashboard')
@section('title', 'Utilisateurs — StudyBuddy ESB')

@section('content')
  <div class="flex justify-between items-center mb-6">
    <div>
      <h1 style="font-family: var(--font-display); font-size: 1.75rem; font-weight: 800;">Utilisateurs</h1>
      <p class="text-sm text-muted mt-1">{{ $utilisateurs->count() }} utilisateur(s) enregistré(s)</p>
    </div>
  </div>

  <div class="card">
    <div class="card-body">
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Nom</th>
              <th>Email</th>
              <th>Rôle</th>
              <th>Inscrit le</th>
              <th>Statut</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($utilisateurs as $user)
              <tr>
                <td>
                  <div class="flex items-center gap-2">
                    <div class="avatar" style="width: 28px; height: 28px; font-size: 0.65rem;">{{ $user->initiales }}</div>
                    <span class="font-semibold text-sm">{{ $user->nom_complet }}</span>
                  </div>
                </td>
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
                <td>
                  @if($user->suspended_at)
                    <span class="status"><span class="status-dot red"></span>Suspendu</span>
                  @elseif($user->role === 'tuteur' && $user->profilTuteur)
                    @if($user->profilTuteur->statut === 'validé')
                      <span class="status"><span class="status-dot green"></span>Validé</span>
                    @elseif($user->profilTuteur->statut === 'en_attente')
                      <span class="status"><span class="status-dot yellow"></span>En attente</span>
                    @else
                      <span class="status"><span class="status-dot red"></span>Refusé</span>
                    @endif
                  @else
                    <span class="status"><span class="status-dot green"></span>Actif</span>
                  @endif
                </td>
                <td>
                  @if($user->id !== auth()->id() && $user->role !== 'admin')
                    <div class="flex gap-2">
                      <form method="POST" action="{{ route('admin.utilisateur.suspendre', $user->id) }}">
                        @csrf
                        <button type="submit" class="btn btn-secondary btn-sm" title="{{ $user->suspended_at ? 'Lever la suspension' : 'Suspendre' }}">
                          {{ $user->suspended_at ? 'Réactiver' : 'Suspendre' }}
                        </button>
                      </form>
                      <form method="POST" action="{{ route('admin.utilisateur.supprimer', $user->id) }}" onsubmit="return confirm('Supprimer cet utilisateur ? Cette action est irréversible.')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm" style="background: var(--red-600); color: white;">Supprimer</button>
                      </form>
                    </div>
                  @else
                    <span class="text-muted text-xs">—</span>
                  @endif
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
@endsection
