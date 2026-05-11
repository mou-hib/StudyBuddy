@extends('layouts.dashboard')
@section('title', 'Mes évaluations — StudyBuddy ESB')

@section('content')
  <div class="flex justify-between items-center mb-6">
    <div>
      <h1 style="font-family: var(--font-display); font-size: 1.75rem; font-weight: 800;">Mes évaluations</h1>
      <p class="text-sm text-muted mt-1">{{ $evaluations->count() }} évaluation(s) soumise(s)</p>
    </div>
    <a href="{{ route('evaluations.create') }}" class="btn btn-primary btn-sm">Nouvelle évaluation</a>
  </div>

  @if($evaluations->isEmpty())
    <div class="alert alert-info">
      Aucune évaluation pour le moment. Vos évaluations apparaîtront ici après vos sessions.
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
                <th>Note</th>
                <th>Commentaire</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach($evaluations as $evaluation)
                <tr>
                  <td class="font-semibold text-sm">{{ $evaluation->session->demande->tuteur->utilisateur->nom_complet }}</td>
                  <td><span class="tag">{{ $evaluation->session->demande->matiere }}</span></td>
                  <td>
                    <span class="flex items-center gap-1">
                      <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="#f59e0b" stroke="#f59e0b" stroke-width="2"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>
                      <strong>{{ $evaluation->note }}/5</strong>
                    </span>
                  </td>
                  <td class="text-sm text-muted">{{ $evaluation->commentaire ? \Illuminate\Support\Str::limit($evaluation->commentaire, 60) : '—' }}</td>
                  <td>
                    <div class="flex gap-2">
                      <a href="{{ route('evaluations.show', $evaluation->id) }}" class="btn btn-ghost btn-sm">Voir</a>
                      <a href="{{ route('evaluations.edit', $evaluation->id) }}" class="btn btn-secondary btn-sm">Modifier</a>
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
