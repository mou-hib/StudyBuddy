@extends('layouts.dashboard')
@section('title', 'Mes sessions — StudyBuddy ESB')

@section('content')
  <div class="flex justify-between items-center mb-6">
    <div>
      <h1 style="font-family: var(--font-display); font-size: 1.75rem; font-weight: 800;">Mes sessions</h1>
      <p class="text-sm text-muted mt-1">{{ $sessions->count() }} session(s) planifiée(s)</p>
    </div>
    <a href="{{ route('sessions.create') }}" class="btn btn-primary btn-sm">Nouvelle session</a>
  </div>

  @if($sessions->isEmpty())
    <div class="alert alert-info">
      Aucune session pour le moment. Acceptez des demandes pour pouvoir planifier des sessions.
    </div>
  @else
    <div class="card">
      <div class="card-body">
        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Tutoré</th>
                <th>Matière</th>
                <th>Créneau</th>
                <th>Lieu / Lien</th>
                <th>Statut</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach($sessions as $session)
                <tr>
                  <td class="font-semibold text-sm">{{ $session->demande->tutore->nom_complet }}</td>
                  <td><span class="tag">{{ $session->demande->matiere }}</span></td>
                  <td class="text-sm text-muted">{{ $session->creneau->format('d M Y à H:i') }}</td>
                  <td class="text-sm text-muted">{{ $session->lieu_ou_lien ?? '—' }}</td>
                  <td>
                    @if($session->statut === 'planifiée')
                      <span class="tag-warning" style="padding: 0.2rem 0.6rem; border-radius: var(--radius-full); font-size: 0.7rem;">Planifiée</span>
                    @elseif($session->statut === 'effectuée')
                      <span class="tag-success" style="padding: 0.2rem 0.6rem; border-radius: var(--radius-full); font-size: 0.7rem;">Effectuée</span>
                    @else
                      <span class="tag-neutral" style="padding: 0.2rem 0.6rem; border-radius: var(--radius-full); font-size: 0.7rem;">Annulée</span>
                    @endif
                  </td>
                  <td>
                    <div class="flex gap-2">
                      <a href="{{ route('sessions.show', $session->id) }}" class="btn btn-ghost btn-sm">Voir</a>
                      <a href="{{ route('sessions.edit', $session->id) }}" class="btn btn-secondary btn-sm">Modifier</a>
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
